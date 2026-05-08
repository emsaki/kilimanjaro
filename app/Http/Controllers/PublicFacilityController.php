<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Company;
use App\Models\Event;
use App\Models\Subscription;
use App\Models\Workflow;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PublicFacilityController extends Controller
{
    public function index()
    {
        $companies = Company::withCount([
            'events as public_facilities_count' => fn ($query) => $query
                ->where('status', 'approved')
                ->where('is_public', true),
        ])
            ->where('is_active', true)
            ->whereHas('subscriptions', fn ($query) => $query
                ->where('status', 'active')
                ->whereDate('end_date', '>=', now()))
            ->orderBy('name')
            ->get();

        $totalFacilities = $companies->sum('public_facilities_count');

        return view('public.facilities.index', compact('companies', 'totalFacilities'));
    }

    public function show(Company $company)
    {
        abort_unless($company->is_active, 404);

        $hasActiveSubscription = Subscription::where('company_id', $company->id)
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now())
            ->exists();

        abort_unless($hasActiveSubscription, 404);

        $facilities = Event::withoutTenant()
            ->withSum('approvedBookings as approved_seats_count', 'quantity')
            ->where('company_id', $company->id)
            ->where('status', 'approved')
            ->where('is_public', true)
            ->orderBy('starts_at')
            ->get();

        return view('public.facilities.show', compact('company', 'facilities'));
    }

    public function book(Request $request, Company $company)
    {
        abort_unless($company->is_active, 404);

        $hasActiveSubscription = Subscription::where('company_id', $company->id)
            ->where('status', 'active')
            ->whereDate('end_date', '>=', now())
            ->exists();

        abort_unless($hasActiveSubscription, 404);

        $data = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string'],
        ]);

        $facility = Event::withoutTenant()
            ->where('company_id', $company->id)
            ->where('status', 'approved')
            ->where('is_public', true)
            ->findOrFail($data['event_id']);

        $remaining = $facility->remainingCapacity();

        if ($remaining !== null && $data['quantity'] > $remaining) {
            return back()->withErrors(['quantity' => 'Requested seats exceed remaining facility capacity.'])->withInput();
        }

        $booking = Booking::create([
            'company_id' => $company->id,
            'event_id' => $facility->id,
            'user_id' => null,
            'booking_reference' => 'BK-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'customer_phone' => $data['customer_phone'] ?? null,
            'quantity' => $data['quantity'],
            'total_amount' => $facility->price * $data['quantity'],
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        Workflow::create([
            'resource_type' => 'booking',
            'resource_id' => $booking->id,
            'status' => 'pending',
            'current_step' => 1,
        ]);

        return back()->with('success', 'Your booking request has been submitted. Reference: ' . $booking->booking_reference);
    }
}
