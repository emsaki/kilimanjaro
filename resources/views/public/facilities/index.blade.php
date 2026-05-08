@extends('layouts.public')
@section('title', 'Browse Facility Companies - Kilimanjaro Facilities')

@section('hero')
<section class="hero">
    <div class="hero-inner">
        <h1>Choose a company, then book the right conference room</h1>
        <p>Start with available companies such as Edema, Hotel, and Destiny Hall, then view rooms like Serengeti, Kibo, Mawenzi, Sekenke, and Mikumi with their capacities.</p>
        <div class="hero-actions">
            <a href="#companies" class="button">View Available Companies</a>
            <a href="{{ route('login') }}" class="button secondary">Provider Login</a>
        </div>
        <div class="trust-row">
            <span>Available companies</span>
            <span>Conference room capacities</span>
            <span>Direct booking requests</span>
        </div>
    </div>
</section>
@endsection

@section('content')
<div class="section-head" id="companies">
    <div>
        <h2>Available Companies</h2>
        <p>Read more about each company to view its available conference rooms and capacities.</p>
    </div>
    <div class="stat-row">
        <div class="stat"><b>{{ $companies->count() }}</b><span>companies</span></div>
        <div class="stat"><b>{{ $totalFacilities }}</b><span>conference rooms</span></div>
    </div>
</div>

<div class="grid">
    @forelse($companies as $company)
        <article class="card">
            <div class="card-image"></div>
            <div class="card-body">
                <span class="badge">{{ $company->public_facilities_count }} conference rooms</span>
                <h2>{{ $company->name }}</h2>
                <p class="muted">{{ $company->email ?? 'Contact details available through booking request' }}</p>
                @if($company->phone)
                    <p class="muted">{{ $company->phone }}</p>
                @endif
                <div class="event-types">
                    <span>Meetings</span>
                    <span>Workshops</span>
                    <span>Weddings</span>
                </div>
                <a href="{{ route('public.facilities.show', $company->slug) }}" class="button">Read More</a>
            </div>
        </article>
    @empty
        <div class="panel">
        <h2>No companies available yet</h2>
        <p class="muted">Please check again soon for listed conference room providers.</p>
        </div>
    @endforelse
</div>

<div class="section-head" style="margin-top: 42px;">
    <div>
        <h2>How booking works</h2>
        <p>Simple request flow for institutions, families, and event organizers.</p>
    </div>
</div>
<div class="grid">
    <div class="panel">
        <span class="badge">1</span>
        <h3>Choose a company</h3>
        <p class="muted">Browse available companies such as hotels, halls, and conference centres.</p>
    </div>
    <div class="panel">
        <span class="badge">2</span>
        <h3>Pick a room</h3>
        <p class="muted">Open Read More to compare room images, capacities, and prices.</p>
    </div>
    <div class="panel">
        <span class="badge">3</span>
        <h3>Submit your booking</h3>
        <p class="muted">Send the request to the company for approval or follow-up.</p>
    </div>
</div>
@endsection
