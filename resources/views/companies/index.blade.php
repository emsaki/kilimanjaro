@extends('layouts.app')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Create Company</h3></div>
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
                <div class="card-footer"><button class="btn btn-primary">Create</button></div>
            </form>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><h3 class="card-title">Companies</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-striped mb-0">
                    <thead><tr><th>Name</th><th>Contact</th><th>Brand</th><th>Usage</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse($companies as $company)
                            <tr>
                                <td>{{ $company->name }}<br><small>{{ $company->slug }}</small></td>
                                <td>{{ $company->email }}<br><small>{{ $company->phone }}</small></td>
                                <td><span class="badge" style="background:{{ $company->primary_color }};">&nbsp;</span> <span class="badge" style="background:{{ $company->secondary_color }};">&nbsp;</span></td>
                                <td>{{ $company->events_count }} events, {{ $company->bookings_count }} bookings</td>
                                <td><span class="badge badge-{{ $company->is_active ? 'success' : 'secondary' }}">{{ $company->is_active ? 'active' : 'inactive' }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center p-4">No companies yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
