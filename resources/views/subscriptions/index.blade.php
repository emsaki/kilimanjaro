@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Create Subscription</h3></div>
            <form method="POST" action="/subscriptions">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Company</label>
                        <select name="company_id" class="form-control" required>
                            <option value="">Select company</option>
                            @foreach($companies as $company)<option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Plan</label>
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
                <div class="card-footer"><button class="btn btn-primary">Create</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Subscriptions</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-striped mb-0">
                    <thead><tr><th>Company</th><th>Plan</th><th>Period</th><th>Amount</th><th>Status</th></tr></thead>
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
