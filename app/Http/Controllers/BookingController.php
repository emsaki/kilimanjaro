<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Event;
use App\Models\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['company', 'event'])->latest()->get();
        $events = Event::where('status', 'approved')->orderBy('starts_at')->get();

        return view('bookings.index', compact('bookings', 'events'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        $event = Event::findOrFail($data['event_id']);
        $remaining = $event->remainingCapacity();

        if ($remaining !== null && $data['quantity'] > $remaining) {
            return back()->withErrors(['quantity' => 'Requested seats exceed remaining facility capacity.'])->withInput();
        }

        $booking = Booking::create([
            'company_id' => $event->company_id,
            'event_id' => $event->id,
            'user_id' => Auth::id(),
            'booking_reference' => 'BK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'quantity' => $data['quantity'],
            'total_amount' => $event->price * $data['quantity'],
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        Workflow::create([
            'resource_type' => 'booking',
            'resource_id' => $booking->id,
            'status' => 'pending',
            'current_step' => 1,
        ]);

        return back()->with('success', 'Facility booking submitted');
    }

    public function approve($id)
    {
        $booking = Booking::findOrFail($id);
        $workflow = Workflow::where('resource_type', 'booking')->where('resource_id', $id)->first();

        $booking->update(['status' => 'approved']);
        if ($workflow) {
            $workflow->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);
        }

        return back()->with('success', 'Facility booking approved');
    }

    public function cancel($id)
    {
        Booking::findOrFail($id)->update(['status' => 'cancelled']);

        return back()->with('success', 'Facility booking cancelled');
    }
}
