<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_user(): void
    {
        $superRole = Role::create([
            'name' => Role::SUPER_ADMIN,
            'display_name' => 'Super Admin',
            'description' => 'Manage the platform',
        ]);
        $companyAdminRole = Role::create([
            'name' => Role::COMPANY_ADMIN,
            'display_name' => 'Company Admin',
            'description' => 'Manage company operations',
        ]);
        $company = Company::create([
            'name' => 'Demo Facility',
            'slug' => 'demo-facility',
            'email' => 'hello@facility.test',
            'phone' => null,
            'logo_path' => null,
            'primary_color' => '#0d6efd',
            'secondary_color' => '#6c757d',
            'timezone' => 'Africa/Dar_es_Salaam',
            'is_active' => true,
        ]);

        $admin = User::factory()->create(['role_id' => $superRole->id]);

        $response = $this->actingAs($admin)->post('/users', [
            'name' => 'Facility Admin',
            'email' => 'facility-admin@example.com',
            'password' => 'password123',
            'role_id' => $companyAdminRole->id,
            'company_id' => $company->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', [
            'name' => 'Facility Admin',
            'email' => 'facility-admin@example.com',
            'role_id' => $companyAdminRole->id,
            'company_id' => $company->id,
            'is_active' => true,
        ]);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $role = Role::create([
            'name' => Role::SUPER_ADMIN,
            'display_name' => 'Super Admin',
            'description' => 'Manage the platform',
        ]);

        User::factory()->create([
            'role_id' => $role->id,
            'email' => 'inactive@example.com',
            'password' => 'password123',
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => 'inactive@example.com',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_company_admin_cannot_deactivate_company(): void
    {
        $role = Role::create([
            'name' => Role::COMPANY_ADMIN,
            'display_name' => 'Company Admin',
            'description' => 'Manage company operations',
        ]);
        $company = Company::create([
            'name' => 'Acme Events',
            'slug' => 'acme-events',
            'email' => 'hello@acme.test',
            'phone' => null,
            'logo_path' => null,
            'primary_color' => '#0d6efd',
            'secondary_color' => '#6c757d',
            'timezone' => 'Africa/Dar_es_Salaam',
            'is_active' => true,
        ]);
        $admin = User::factory()->create(['role_id' => $role->id, 'company_id' => $company->id]);

        $this->actingAs($admin)->put('/companies/' . $company->id, [
            'name' => 'Acme Events',
            'email' => 'hello@acme.test',
            'phone' => null,
            'logo_path' => null,
            'primary_color' => '#0d6efd',
            'secondary_color' => '#6c757d',
            'timezone' => 'Africa/Dar_es_Salaam',
            'is_active' => '0',
        ])->assertRedirect();

        $this->assertTrue($company->fresh()->is_active);
    }

    public function test_company_admin_cannot_deactivate_admin_user(): void
    {
        $role = Role::create([
            'name' => Role::COMPANY_ADMIN,
            'display_name' => 'Company Admin',
            'description' => 'Manage company operations',
        ]);
        $company = Company::create([
            'name' => 'Beta Events',
            'slug' => 'beta-events',
            'email' => 'hello@beta.test',
            'phone' => null,
            'logo_path' => null,
            'primary_color' => '#0d6efd',
            'secondary_color' => '#6c757d',
            'timezone' => 'Africa/Dar_es_Salaam',
            'is_active' => true,
        ]);
        $admin = User::factory()->create(['role_id' => $role->id, 'company_id' => $company->id]);
        $otherAdmin = User::factory()->create(['role_id' => $role->id, 'company_id' => $company->id]);

        $this->actingAs($admin)->put('/users/' . $otherAdmin->id, [
            'name' => $otherAdmin->name,
            'email' => $otherAdmin->email,
            'password' => null,
            'role_id' => $role->id,
            'company_id' => $company->id,
        ])->assertRedirect();

        $this->assertTrue($otherAdmin->fresh()->is_active);
    }

    public function test_super_admin_can_deactivate_admin_user(): void
    {
        $superRole = Role::create([
            'name' => Role::SUPER_ADMIN,
            'display_name' => 'Super Admin',
            'description' => 'Manage the platform',
        ]);
        $adminRole = Role::create([
            'name' => Role::COMPANY_ADMIN,
            'display_name' => 'Company Admin',
            'description' => 'Manage company operations',
        ]);
        $company = Company::create([
            'name' => 'Gamma Facility',
            'slug' => 'gamma-facility',
            'email' => 'hello@gamma.test',
            'phone' => null,
            'logo_path' => null,
            'primary_color' => '#0d6efd',
            'secondary_color' => '#6c757d',
            'timezone' => 'Africa/Dar_es_Salaam',
            'is_active' => true,
        ]);
        $superAdmin = User::factory()->create(['role_id' => $superRole->id]);
        $admin = User::factory()->create(['role_id' => $adminRole->id, 'company_id' => $company->id]);

        $this->actingAs($superAdmin)->put('/users/' . $admin->id, [
            'name' => $admin->name,
            'email' => $admin->email,
            'password' => null,
            'role_id' => $adminRole->id,
            'company_id' => $company->id,
        ])->assertRedirect();

        $this->assertFalse($admin->fresh()->is_active);
    }

    public function test_super_admin_cannot_access_operational_modules(): void
    {
        $role = Role::create([
            'name' => Role::SUPER_ADMIN,
            'display_name' => 'Super Admin',
            'description' => 'Manage the platform',
        ]);
        $superAdmin = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($superAdmin)->get('/events')->assertForbidden();
        $this->actingAs($superAdmin)->get('/bookings')->assertForbidden();
        $this->actingAs($superAdmin)->get('/plans')->assertOk();
        $this->actingAs($superAdmin)->get('/subscriptions')->assertOk();
    }

    public function test_super_admin_can_view_adminlte_company_and_user_pages(): void
    {
        $role = Role::create([
            'name' => Role::SUPER_ADMIN,
            'display_name' => 'Super Admin',
            'description' => 'Manage the platform',
        ]);
        $superAdmin = User::factory()->create(['role_id' => $role->id]);

        $this->actingAs($superAdmin)->get('/companies')
            ->assertOk()
            ->assertSee('Registered Facility Companies');

        $this->actingAs($superAdmin)->get('/users')
            ->assertOk()
            ->assertSee('Company Admins by Facility Company');
    }
}
