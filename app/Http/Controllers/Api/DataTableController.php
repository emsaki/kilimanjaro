<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Company;
use App\Models\Event;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DataTableController extends Controller
{
    public function events(Request $request): JsonResponse
    {
        $query = Event::with('company')->withCount('bookings');

        return $this->respond($request, $query, [
            'id',
            'name',
            'company' => fn (Event $event) => $event->company?->name,
            'venue',
            'starts_at' => fn (Event $event) => $event->starts_at?->format('Y-m-d H:i'),
            'capacity',
            'bookings_count',
            'price',
            'status',
        ], ['name', 'venue', 'status']);
    }

    public function bookings(Request $request): JsonResponse
    {
        $query = Booking::with(['company', 'event']);

        return $this->respond($request, $query, [
            'id',
            'booking_reference',
            'customer_name',
            'customer_email',
            'company' => fn (Booking $booking) => $booking->company?->name,
            'event' => fn (Booking $booking) => $booking->event?->name,
            'quantity',
            'total_amount',
            'status',
            'created_at' => fn (Booking $booking) => $booking->created_at?->format('Y-m-d H:i'),
        ], ['booking_reference', 'customer_name', 'customer_email', 'status']);
    }

    public function companies(Request $request): JsonResponse
    {
        $query = Company::withCount(['events', 'bookings']);

        return $this->respond($request, $query, [
            'id',
            'name',
            'slug',
            'email',
            'phone',
            'events_count',
            'bookings_count',
            'is_active' => fn (Company $company) => $company->is_active ? 'active' : 'inactive',
        ], ['name', 'slug', 'email', 'phone']);
    }

    public function plans(Request $request): JsonResponse
    {
        $query = Plan::query();

        return $this->respond($request, $query, [
            'id',
            'name',
            'price',
            'billing_cycle',
            'max_events',
            'max_bookings',
            'is_active' => fn (Plan $plan) => $plan->is_active ? 'active' : 'inactive',
        ], ['name', 'billing_cycle']);
    }

    public function subscriptions(Request $request): JsonResponse
    {
        $query = Subscription::with(['company', 'plan']);

        return $this->respond($request, $query, [
            'id',
            'company' => fn (Subscription $subscription) => $subscription->company?->name,
            'plan' => fn (Subscription $subscription) => $subscription->plan?->name,
            'status',
            'start_date' => fn (Subscription $subscription) => $subscription->start_date?->format('Y-m-d'),
            'end_date' => fn (Subscription $subscription) => $subscription->end_date?->format('Y-m-d'),
            'amount',
        ], ['status']);
    }

    private function respond(Request $request, Builder $query, array $columns, array $searchable): JsonResponse
    {
        $draw = (int) $request->input('draw', 1);
        $start = max(0, (int) $request->input('start', 0));
        $length = (int) $request->input('length', 10);
        $length = $length === -1 ? 1000 : max(1, min($length, 100));

        $recordsTotal = (clone $query)->count();
        $search = trim((string) $request->input('search.value', ''));

        if ($search !== '') {
            $query->where(function (Builder $inner) use ($searchable, $search) {
                foreach ($searchable as $column) {
                    $inner->orWhere($column, 'like', '%' . $search . '%');
                }
            });
        }

        $recordsFiltered = (clone $query)->count();
        $this->applyOrdering($request, $query, $this->dataTableColumns($columns));

        $data = $query->skip($start)->take($length)->get()->map(function ($row) use ($columns) {
            $mapped = [];

            foreach ($columns as $key => $value) {
                if (is_callable($value)) {
                    $mapped[$key] = $value($row);
                    continue;
                }

                $mapped[$value] = $row->{$value};
            }

            return $mapped;
        });

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    private function applyOrdering(Request $request, Builder $query, array $columns): void
    {
        $index = (int) $request->input('order.0.column', 0);
        $direction = $request->input('order.0.dir') === 'desc' ? 'desc' : 'asc';
        $column = $columns[$index] ?? 'id';

        if (str_contains($column, '_count') || in_array($column, ['company', 'event', 'plan'], true)) {
            $column = 'id';
        }

        $query->orderBy($column, $direction);
    }

    private function dataTableColumns(array $columns): array
    {
        $names = [];

        foreach ($columns as $key => $value) {
            $names[] = is_callable($value) ? $key : $value;
        }

        return $names;
    }
}
