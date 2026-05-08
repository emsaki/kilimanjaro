@extends('layouts.public')
@section('title', $company->name . ' - Conference Facilities')

@section('hero')
<section class="hero">
    <div class="hero-inner">
        <h1>{{ $company->name }}</h1>
        <p>View available conference rooms, compare images and capacities, then submit a booking request.</p>
        <div class="hero-actions">
            <a href="#facilities" class="button">View Conference Rooms</a>
            <a href="{{ route('public.facilities.index') }}" class="button secondary">All Companies</a>
        </div>
        <div class="trust-row">
            @if($company->email)
                <span>{{ $company->email }}</span>
            @endif
            @if($company->phone)
                <span>{{ $company->phone }}</span>
            @endif
            <span>{{ $facilities->count() }} conference rooms</span>
        </div>
    </div>
</section>
@endsection

@section('content')
<div class="section-head" id="facilities">
    <div>
        <h2>Available Conference Rooms</h2>
        <p>Select a room at {{ $company->name }}, check its image and capacity, then send your booking request.</p>
    </div>
</div>

<div class="facility-list">
    @forelse($facilities as $facility)
        @php
            $bookedSeats = (int) $facility->approved_seats_count;
            $remaining = $facility->capacity === null ? null : max(0, $facility->capacity - $bookedSeats);
        @endphp
        <article class="panel facility-item">
            <div>
                <div class="facility-media"></div>
                <span class="badge">Available {{ $facility->starts_at->format('M d, Y H:i') }}</span>
                <h2>{{ $facility->name }}</h2>
                <p class="muted">{{ $facility->venue }}</p>
                <p>{{ $facility->description ?: 'A conference room available for meetings, workshops, weddings, send-offs, and institutional events.' }}</p>
                <div class="details-list">
                    <div><span>Room Capacity</span><b>{{ $facility->capacity ?? 'Flexible' }}</b></div>
                    <div><span>Seats Remaining</span><b>{{ $remaining ?? 'Flexible' }}</b></div>
                    <div><span>Price</span><b>{{ number_format($facility->price, 2) }}</b></div>
                </div>
            </div>
            <form method="POST" action="{{ route('public.facilities.book', $company->slug) }}" class="booking-card">
                @csrf
                <input type="hidden" name="event_id" value="{{ $facility->id }}">
                <h3>Request Booking</h3>
                <p class="muted">Your request will be sent to {{ $company->name }} for review and approval.</p>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Institution / Customer Name</label>
                        <input name="customer_name" value="{{ old('customer_name') }}" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="customer_email" value="{{ old('customer_email') }}" required>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Phone</label>
                        <input name="customer_phone" value="{{ old('customer_phone') }}">
                    </div>
                    <div class="form-group">
                        <label>Seats Needed</label>
                        <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" @if($remaining !== null) max="{{ $remaining }}" @endif required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Event Purpose / Notes</label>
                    <textarea name="notes" placeholder="Meeting, workshop, wedding, send-off, conference...">{{ old('notes') }}</textarea>
                </div>
                <button class="button block" type="submit">Submit Booking Request</button>
            </form>
        </article>
    @empty
        <div class="panel">
            <h2>No conference rooms listed yet</h2>
            <p class="muted">{{ $company->name }} has not published conference rooms for booking yet.</p>
        </div>
    @endforelse
</div>
@endsection
