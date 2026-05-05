<?php

namespace Database\Seeders;

use App\Models\Plan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [Role::SUPER_ADMIN, 'Super Admin', 'Manage companies and subscriptions'],
            [Role::COMPANY_ADMIN, 'Company Admin', 'Manage company profile, events, and bookings'],
            [Role::END_USER, 'End User', 'Book events'],
        ];

        foreach ($roles as [$name, $displayName, $description]) {
            Role::updateOrCreate(
                ['name' => $name],
                ['display_name' => $displayName, 'description' => $description]
            );
        }

        Plan::updateOrCreate(
            ['name' => 'Starter'],
            [
                'price' => 0,
                'billing_cycle' => 'monthly',
                'max_events' => 10,
                'max_bookings' => 500,
                'features' => ['Company branding', 'Event booking', 'Basic reports'],
                'is_active' => true,
            ]
        );

        $superAdminRole = Role::where('name', Role::SUPER_ADMIN)->first();

        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@example.com')],
            [
                'role_id' => $superAdminRole?->id,
                'name' => env('ADMIN_NAME', 'System Admin'),
                'password' => env('ADMIN_PASSWORD', 'password'),
                'is_active' => true,
            ]
        );
    }
}
