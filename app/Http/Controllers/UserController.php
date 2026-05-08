<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with(['company', 'role'])
            ->when(auth()->user()?->company_id, fn ($query, $companyId) => $query->where('company_id', $companyId))
            ->latest()
            ->get();
        $usersByCompany = auth()->user()?->hasRole(Role::SUPER_ADMIN)
            ? $users->where('role.name', Role::COMPANY_ADMIN)->groupBy(fn (User $user) => $user->company?->name ?? 'No Company')
            : collect();
        $companies = Company::where('is_active', true)->orderBy('name')->get();
        $roles = Role::query()
            ->when(
                auth()->user()?->hasRole(Role::SUPER_ADMIN),
                fn ($query) => $query->where('name', Role::COMPANY_ADMIN),
                fn ($query) => $query->where('name', '!=', Role::SUPER_ADMIN)
            )
            ->orderBy('display_name')
            ->get();

        return view('users.index', compact('users', 'usersByCompany', 'companies', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'role_id' => ['required', 'exists:roles,id'],
        ]);

        $role = Role::findOrFail($data['role_id']);

        if ($request->user()->hasRole(Role::SUPER_ADMIN) && $role->name !== Role::COMPANY_ADMIN) {
            abort(403, 'Super admins can only create company admin users.');
        }

        if ($request->user()->hasRole(Role::SUPER_ADMIN) && empty($data['company_id'])) {
            return back()->withErrors(['company_id' => 'Please select the registered facility company for this admin user.'])->withInput();
        }

        if (!$request->user()->hasRole(Role::SUPER_ADMIN) && $role->name === Role::SUPER_ADMIN) {
            abort(403, 'Only a super admin can create super admin users.');
        }

        if ($request->user()->company_id) {
            $data['company_id'] = $request->user()->company_id;
        }

        $data['is_active'] = true;

        User::create($data);

        return back()->with('success', 'User created');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'company_id' => ['nullable', 'exists:companies,id'],
            'role_id' => ['required', 'exists:roles,id'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        $targetRole = $user->role?->name;
        $newRole = Role::findOrFail($data['role_id']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->user()->company_id && (int) $user->company_id !== (int) $request->user()->company_id) {
            abort(403, 'You can only manage users in your company.');
        }

        if (
            !$request->user()->hasRole(Role::SUPER_ADMIN)
            && ($targetRole === Role::SUPER_ADMIN || $newRole->name === Role::SUPER_ADMIN)
        ) {
            abort(403, 'Only a super admin can manage super admin users.');
        }

        if ($request->user()->hasRole(Role::SUPER_ADMIN) && $newRole->name !== Role::COMPANY_ADMIN) {
            abort(403, 'Super admins can only manage company admin users.');
        }

        if ($request->user()->hasRole(Role::SUPER_ADMIN) && empty($data['company_id'])) {
            return back()->withErrors(['company_id' => 'Please assign this admin user to a registered facility company.'])->withInput();
        }

        if ($targetRole === Role::COMPANY_ADMIN && !$request->user()->hasRole(Role::SUPER_ADMIN)) {
            $data['is_active'] = $user->is_active;
        }

        if ($request->user()->company_id) {
            $data['company_id'] = $request->user()->company_id;
        }

        if (
            $targetRole === Role::COMPANY_ADMIN
            && $user->is_active
            && $request->has('is_active')
            && !$request->boolean('is_active')
            && !$request->user()->hasRole(Role::SUPER_ADMIN)
        ) {
            abort(403, 'Only a super admin can deactivate admin users.');
        }

        if ($request->user()->is($user)) {
            $data['is_active'] = true;
        }

        $user->update($data);

        return back()->with('success', 'User updated');
    }
}
