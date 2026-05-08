@extends('layouts.app')
@section('title', 'Company Subscriptions - Facility Booking')
@section('page_title', 'Company Subscriptions')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card card-primary card-outline">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-receipt mr-2"></i>Create Company Subscription</h3></div>
            <form method="POST" action="/subscriptions">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Registered Facility Company</label>
                        <select name="company_id" class="form-control" required>
                            <option value="">Select facility company</option>
                            @foreach($companies as $company)<option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Subscription Plan</label>
                        <select name="plan_id" class="form-control" required>
                            <option value="">Select plan</option>
                            @foreach($plans as $plan)<option value="{{ $plan->id }}">{{ $plan->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="form-group"><label>Status</label><input name="status" value="active" class="form-control" required></div>
                    <div class="form-row">
                        <div class="form-group col-md-6"><label>Start</label><input type="date" name="start_date" class="form-control" required></div>
                        <div class="form-group col-md-6"><label>End</label><input type="date" name="end_date" class="form-control" required></div>
                    </div>
                    <div class="form-group"><label>Amount</label><input type="number" step="0.01" min="0" name="amount" class="form-control"></div>
                </div>
                <div class="card-footer"><button class="btn btn-primary btn-block"><i class="fas fa-save mr-1"></i>Create Subscription</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-building mr-2"></i>Facility Company Subscriptions</h3>
                <div class="card-tools"><span class="badge badge-info">{{ $subscriptions->count() }} total</span></div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead><tr><th>Facility Company</th><th>Plan</th><th>Period</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($subscriptions as $subscription)
                            <tr>
                                <td>{{ $subscription->company->name }}</td>
                                <td>{{ $subscription->plan->name }}</td>
                                <td>{{ $subscription->start_date->format('Y-m-d') }} to {{ $subscription->end_date->format('Y-m-d') }}</td>
                                <td>{{ number_format($subscription->amount, 2) }}</td>
                                <td><span class="badge badge-info">{{ $subscription->status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center p-4">No subscriptions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
