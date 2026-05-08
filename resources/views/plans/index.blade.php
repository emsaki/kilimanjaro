@extends('layouts.app')
@section('title', 'Subscription Plans - Facility Booking')
@section('page_title', 'Subscription Plans')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card card-primary card-outline">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-tags mr-2"></i>Create Subscription Plan</h3></div>
            <form method="POST" action="/plans">
                @csrf
                <div class="card-body">
                    <div class="form-group"><label>Name</label><input name="name" class="form-control" required></div>
                    <div class="form-group"><label>Price</label><input type="number" step="0.01" min="0" name="price" class="form-control" required></div>
                    <div class="form-group"><label>Billing Cycle</label><input name="billing_cycle" value="monthly" class="form-control" required></div>
                    <div class="form-group"><label>Max Facility Listings</label><input type="number" min="1" name="max_events" class="form-control"></div>
                    <div class="form-group"><label>Max Facility Bookings</label><input type="number" min="1" name="max_bookings" class="form-control"></div>
                    <div class="form-group"><label>Features</label><input name="features" class="form-control" placeholder="Facility calendar, Reports, Notifications"></div>
                </div>
                <div class="card-footer"><button class="btn btn-primary btn-block"><i class="fas fa-save mr-1"></i>Create Plan</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-tags mr-2"></i>Subscription Plans</h3>
                <div class="card-tools"><span class="badge badge-info">{{ $plans->count() }} total</span></div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead><tr><th>Name</th><th>Price</th><th>Limits</th><th>Features</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($plans as $plan)
                            <tr>
                                <td>{{ $plan->name }}</td>
                                <td>{{ number_format($plan->price, 2) }} / {{ $plan->billing_cycle }}</td>
                                <td>{{ $plan->max_events ?? 'Unlimited' }} facility listings, {{ $plan->max_bookings ?? 'Unlimited' }} bookings</td>
                                <td>{{ $plan->features ? implode(', ', $plan->features) : '-' }}</td>
                                <td><span class="badge badge-{{ $plan->is_active ? 'success' : 'secondary' }}">{{ $plan->is_active ? 'active' : 'inactive' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center p-4">No plans yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
