
@extends('layouts.app')
@section('title', 'Facility Listings - Facility Booking')
@section('page_title', 'Facility Listings')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Create Facility Listing</h3></div>
            <form method="POST" action="/events">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label>Facility Company</label>
                        <select name="company_id" class="form-control" required>
                            <option value="">Select company</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>{{ $company->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Facility / Hall Name</label>
                        <input name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Facility Description</label>
                        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Location / Venue</label>
                        <input name="venue" value="{{ old('venue') }}" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Available From</label>
                        <input type="datetime-local" name="starts_at" value="{{ old('starts_at') }}" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Available Until</label>
                        <input type="datetime-local" name="ends_at" value="{{ old('ends_at') }}" class="form-control">
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Capacity</label>
                            <input type="number" name="capacity" value="{{ old('capacity') }}" min="1" class="form-control">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Price</label>
                            <input type="number" step="0.01" name="price" value="{{ old('price', 0) }}" min="0" class="form-control">
                        </div>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" name="is_public" value="1" class="form-check-input" id="is_public" checked>
                        <label class="form-check-label" for="is_public">Public facility listing</label>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary">Submit Facility Listing</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Facility Listings</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Facility</th>
                            <th>Company</th>
                            <th>Availability</th>
                            <th>Status</th>
                            <th>Bookings</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                            <tr>
                                <td>{{ $event->name }}<br><small>{{ $event->venue }}</small></td>
                                <td>{{ $event->company->name }}</td>
                                <td>{{ $event->starts_at->format('Y-m-d H:i') }}</td>
                                <td><span class="badge badge-info">{{ $event->status }}</span></td>
                                <td>{{ $event->bookings->sum('quantity') }}{{ $event->capacity ? ' / '.$event->capacity : '' }}</td>
                                <td class="text-right">
                                    @if($event->status === 'pending_approval')
                                        <form method="POST" action="/events/{{ $event->id }}/approve" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-success">Approve</button>
                                        </form>
                                        <form method="POST" action="/events/{{ $event->id }}/reject" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="btn btn-sm btn-danger">Reject</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center p-4">No events yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
