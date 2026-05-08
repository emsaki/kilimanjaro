@extends('layouts.app')
@section('title', 'Facility Bookings - Facility Booking')
@section('page_title', 'Facility Bookings')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Book Conference Facility</h3></div>
            <form method="POST" action="/bookings">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Facility / Hall</label>
                        <select name="event_id" class="form-control" required>
                            <option value="">Select facility</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}">{{ $event->name }} - {{ $event->starts_at->format('Y-m-d H:i') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group"><label>Institution / Customer Name</label><input name="customer_name" class="form-control" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="customer_email" class="form-control" required></div>
                    <div class="form-group"><label>Phone</label><input name="customer_phone" class="form-control"></div>
                    <div class="form-group"><label>Quantity</label><input type="number" min="1" name="quantity" value="1" class="form-control" required></div>
                    <div class="form-group"><label>Event Purpose / Notes</label><textarea name="notes" class="form-control" placeholder="Meeting, workshop, wedding, send-off, conference..."></textarea></div>
                </div>
                <div class="card-footer"><button class="btn btn-primary">Submit Facility Booking</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Facility Bookings</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-striped mb-0">
                    <thead><tr><th>Reference</th><th>Institution / Customer</th><th>Facility</th><th>Qty</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>{{ $booking->booking_reference }}</td>
                                <td>{{ $booking->customer_name }}<br><small>{{ $booking->customer_email }}</small></td>
                                <td>{{ $booking->event->name }}<br><small>{{ $booking->company->name }}</small></td>
                                <td>{{ $booking->quantity }}</td>
                                <td>{{ number_format($booking->total_amount, 2) }}</td>
                                <td><span class="badge badge-info">{{ $booking->status }}</span></td>
                                <td class="text-right">
                                    @if($booking->status === 'pending')
                                        <form method="POST" action="/bookings/{{ $booking->id }}/approve" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                    @endif
                                    @if($booking->status !== 'cancelled')
                                        <form method="POST" action="/bookings/{{ $booking->id }}/cancel" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-danger">Cancel</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center p-4">No bookings yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
