<tr>
    <td>
        {{ $user->name }}<br>
        <small>{{ $user->email }}</small>
    </td>
    @if($showCompanyColumn)
        <td>{{ $user->company?->name ?? '-' }}</td>
    @endif
    <td>{{ $user->role?->display_name ?? '-' }}</td>
    <td><span class="badge badge-{{ $user->is_active ? 'success' : 'secondary' }}">{{ $user->is_active ? 'active' : 'inactive' }}</span></td>
    <td>
        <form method="POST" action="/users/{{ $user->id }}" class="compact-form">
            @csrf
            @method('PUT')
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Name</label>
                    <input name="name" value="{{ old('name', $user->name) }}" class="form-control form-control-sm" required>
                </div>
                <div class="form-group col-md-6">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control form-control-sm" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label>Role</label>
                    <select name="role_id" class="form-control form-control-sm" required>
                        @foreach($roles as $role)
                            <option value="{{ $role->id }}" @selected(old('role_id', $user->role_id) == $role->id)>{{ $role->display_name }}</option>
                        @endforeach
                    </select>
                </div>
                @if($isSuperAdmin)
                    <div class="form-group col-md-6">
                        <label>Company</label>
                        <select name="company_id" class="form-control form-control-sm">
                            <option value="">No company</option>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}" @selected(old('company_id', $user->company_id) == $company->id)>{{ $company->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="company_id" value="{{ auth()->user()->company_id }}">
                @endif
            </div>
            <div class="form-row align-items-end">
                <div class="form-group col-md-7">
                    <label>New Password</label>
                    <input type="password" name="password" class="form-control form-control-sm" minlength="8" placeholder="Leave blank to keep">
                </div>
                <div class="form-group col-md-5">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="active-{{ $user->id }}" @checked($user->is_active) @disabled(auth()->id() === $user->id || (!$isSuperAdmin && $user->hasRole(\App\Models\Role::COMPANY_ADMIN)))>
                        <label class="form-check-label" for="active-{{ $user->id }}">Active</label>
                    </div>
                </div>
            </div>
            <button class="btn btn-sm btn-primary"><i class="fas fa-check mr-1"></i>Save</button>
        </form>
    </td>
</tr>
