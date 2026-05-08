@extends('layouts.app')
@section('title', 'Facility Companies - Facility Booking')
@section('page_title', 'Facility Companies')
@section('content')
@php
    $isSuperAdmin = auth()->user()?->hasRole(\App\Models\Role::SUPER_ADMIN);
@endphp
<div class="row">
    <div class="col-lg-4">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-plus-circle mr-2"></i>Register Facility Company</h3>
            </div>
            <form method="POST" action="/companies">
                @csrf
                <div class="card-body">
                    <div class="form-group"><label>Name</label><input name="name" class="form-control" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control"></div>
                    <div class="form-group"><label>Phone</label><input name="phone" class="form-control"></div>
                    <div class="form-group"><label>Logo Path</label><input name="logo_path" class="form-control"></div>
                    <div class="form-row">
                        <div class="form-group col-md-6"><label>Primary</label><input type="color" name="primary_color" value="#0d6efd" class="form-control"></div>
                        <div class="form-group col-md-6"><label>Secondary</label><input type="color" name="secondary_color" value="#6c757d" class="form-control"></div>
                    </div>
                    <div class="form-group"><label>Timezone</label><input name="timezone" value="Africa/Dar_es_Salaam" class="form-control" required></div>
                </div>
                <div class="card-footer"><button class="btn btn-primary btn-block"><i class="fas fa-save mr-1"></i>Register Company</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-building mr-2"></i>Registered Facility Companies</h3>
                <div class="card-tools">
                    <span class="badge badge-info">{{ $companies->count() }} total</span>
                </div>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead><tr><th>Name</th><th>Contact</th><th>Brand</th><th>Usage</th><th>Status</th><th style="width: 360px;">Edit</th></tr></thead>
                    <tbody>
                        @forelse($companies as $company)
                            <tr>
                                <td>{{ $company->name }}<br><small>{{ $company->slug }}</small></td>
                                <td>{{ $company->email }}<br><small>{{ $company->phone }}</small></td>
                                <td><span class="badge" style="background:{{ $company->primary_color }};">&nbsp;</span> <span class="badge" style="background:{{ $company->secondary_color }};">&nbsp;</span></td>
                                <td>{{ $company->events_count }} events, {{ $company->bookings_count }} bookings</td>
                                <td><span class="badge badge-{{ $company->is_active ? 'success' : 'secondary' }}">{{ $company->is_active ? 'active' : 'inactive' }}</span></td>
                                <td>
                                    <form method="POST" action="/companies/{{ $company->id }}" class="compact-form">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-row">
                                            <div class="form-group col-md-6"><label>Name</label><input name="name" value="{{ old('name', $company->name) }}" class="form-control form-control-sm" required></div>
                                            <div class="form-group col-md-6"><label>Email</label><input type="email" name="email" value="{{ old('email', $company->email) }}" class="form-control form-control-sm"></div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6"><label>Phone</label><input name="phone" value="{{ old('phone', $company->phone) }}" class="form-control form-control-sm"></div>
                                            <div class="form-group col-md-6"><label>Logo Path</label><input name="logo_path" value="{{ old('logo_path', $company->logo_path) }}" class="form-control form-control-sm"></div>
                                        </div>
                                        <div class="form-row align-items-end">
                                            <div class="form-group col-md-4"><label>Primary</label><input type="color" name="primary_color" value="{{ old('primary_color', $company->primary_color) }}" class="form-control form-control-sm"></div>
                                            <div class="form-group col-md-4"><label>Secondary</label><input type="color" name="secondary_color" value="{{ old('secondary_color', $company->secondary_color) }}" class="form-control form-control-sm"></div>
                                            <div class="form-group col-md-4">
                                                @if($isSuperAdmin)
                                                    <div class="form-check">
                                                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="company-active-{{ $company->id }}" @checked($company->is_active)>
                                                        <label class="form-check-label" for="company-active-{{ $company->id }}">Active</label>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="form-group"><label>Timezone</label><input name="timezone" value="{{ old('timezone', $company->timezone) }}" class="form-control form-control-sm" required></div>
                                        <button class="btn btn-sm btn-primary"><i class="fas fa-check mr-1"></i>Save</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center p-4">No companies yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
