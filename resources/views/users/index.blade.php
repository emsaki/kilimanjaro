@extends('layouts.app')
@section('title', 'Admin Users - Facility Booking')
@section('page_title', 'Admin Users')
@section('content')
@php
    $isSuperAdmin = auth()->user()?->hasRole(\App\Models\Role::SUPER_ADMIN);
@endphp
<div class="row">
    <div class="col-lg-4">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-plus mr-2"></i>{{ $isSuperAdmin ? 'Create Company Admin' : 'Create User' }}</h3>
            </div>
            <form method="POST" action="/users">
                @csrf
                <div class="card-body">
                    <div class="form-group"><label>Name</label><input name="name" value="{{ old('name') }}" class="form-control" required></div>
                    <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
                    <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" required minlength="8"></div>
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role_id" class="form-control" required>
                            <option value="">Select role</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" @selected(old('role_id') == $role->id)>{{ $role->display_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if($isSuperAdmin)
                        <div class="form-group">
                            <label>Registered Facility Company</label>
                            <select name="company_id" class="form-control">
                                <option value="">No company</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}" @selected(old('company_id') == $company->id)>{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                </div>
                <div class="card-footer"><button class="btn btn-primary btn-block"><i class="fas fa-save mr-1"></i>Create User</button></div>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-users mr-2"></i>{{ $isSuperAdmin ? 'Company Admins by Facility Company' : 'Users' }}</h3>
                <div class="card-tools">
                    <span class="badge badge-info">{{ $users->count() }} total</span>
                </div>
            </div>
            @if($isSuperAdmin)
                @forelse($usersByCompany as $companyName => $companyUsers)
                    <div class="card-header bg-light border-top">
                        <span class="company-group-title"><i class="fas fa-building mr-2 text-muted"></i>{{ $companyName }}</span>
                        <span class="badge badge-secondary float-right">{{ $companyUsers->count() }} users</span>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-hover table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th style="width: 360px;">Edit</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($companyUsers as $user)
                                    @include('users.partials.user-row', ['user' => $user, 'roles' => $roles, 'companies' => $companies, 'isSuperAdmin' => $isSuperAdmin, 'showCompanyColumn' => false])
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @empty
                    <div class="card-body text-center p-4">No users yet.</div>
                @endforelse
            @else
                <div class="card-body table-responsive p-0">
                    <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Company</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th style="width: 360px;">Edit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            @include('users.partials.user-row', ['user' => $user, 'roles' => $roles, 'companies' => $companies, 'isSuperAdmin' => $isSuperAdmin, 'showCompanyColumn' => true])
                        @empty
                            <tr><td colspan="5" class="text-center p-4">No users yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
