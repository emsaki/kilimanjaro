<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Event;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [Role::SUPER_ADMIN, 'Super Admin', 'Manage subscriptions, registered facility companies, and company admin users'],
            [Role::COMPANY_ADMIN, 'Company Admin', 'Manage facility listings, bookings, approvals, and company users'],
            [Role::END_USER, 'End User', 'Book conference facilities for meetings, workshops, weddings, and events'],
        ];

        foreach ($roles as [$name, $displayName, $description]) {
            Role::updateOrCreate(
                ['name' => $name],
                ['display_name' => $displayName, 'description' => $description]
            );
        }

        $starterPlan = Plan::updateOrCreate(
            ['name' => 'Starter'],
            [
                'price' => 0,
                'billing_cycle' => 'monthly',
                'max_events' => 10,
                'max_bookings' => 500,
                'features' => ['Company branding', 'Facility booking', 'Basic reports'],
                'is_active' => true,
            ]
        );

        $superAdminRole = Role::where('name', Role::SUPER_ADMIN)->firstOrFail();
        $companyAdminRole = Role::where('name', Role::COMPANY_ADMIN)->firstOrFail();

        User::updateOrCreate(
            ['email' => env('SUPER_ADMIN_EMAIL', 'superadmin@kilimanjaro.test')],
            [
                'company_id' => null,
                'role_id' => $superAdminRole->id,
                'name' => env('SUPER_ADMIN_NAME', 'Super Admin'),
                'password' => env('SUPER_ADMIN_PASSWORD', 'password'),
                'is_active' => true,
            ]
        );

        $venueCompanies = [
            [
                'slug' => env('DEMO_COMPANY_SLUG', 'edema'),
                'name' => env('DEMO_COMPANY_NAME', 'Edema'),
                'email' => env('DEMO_COMPANY_EMAIL', 'bookings@edema.test'),
                'phone' => env('DEMO_COMPANY_PHONE', '+255700000001'),
                'rooms' => [
                    ['name' => 'Serengeti Conference Room', 'venue' => 'Edema Main Block', 'capacity' => 120, 'price' => 300000],
                    ['name' => 'Kibo Boardroom', 'venue' => 'Edema Executive Wing', 'capacity' => 45, 'price' => 150000],
                ],
            ],
            [
                'slug' => 'hotel',
                'name' => 'Hotel',
                'email' => 'events@hotel.test',
                'phone' => '+255700000002',
                'rooms' => [
                    ['name' => 'Mawenzi Hall', 'venue' => 'Hotel Banquet Wing', 'capacity' => 220, 'price' => 550000],
                    ['name' => 'Mikumi Meeting Room', 'venue' => 'Hotel Business Centre', 'capacity' => 80, 'price' => 240000],
                ],
            ],
            [
                'slug' => 'destiny-hall',
                'name' => 'Destiny Hall',
                'email' => 'reservations@destinyhall.test',
                'phone' => '+255700000003',
                'rooms' => [
                    ['name' => 'Sekenke Hall', 'venue' => 'Destiny Hall Ground Floor', 'capacity' => 300, 'price' => 650000],
                    ['name' => 'Kibo Mini Hall', 'venue' => 'Destiny Hall Upper Wing', 'capacity' => 90, 'price' => 280000],
                ],
            ],
        ];

        foreach ($venueCompanies as $index => $venueCompany) {
            $company = Company::updateOrCreate(
                ['slug' => $venueCompany['slug']],
                [
                    'name' => $venueCompany['name'],
                    'email' => $venueCompany['email'],
                    'phone' => $venueCompany['phone'],
                    'logo_path' => null,
                    'primary_color' => '#0b7f86',
                    'secondary_color' => '#b8632f',
                    'timezone' => 'Africa/Dar_es_Salaam',
                    'is_active' => true,
                ]
            );

            Subscription::updateOrCreate(
                ['company_id' => $company->id, 'plan_id' => $starterPlan->id],
                [
                    'status' => 'active',
                    'start_date' => now()->toDateString(),
                    'end_date' => now()->addYear()->toDateString(),
                    'amount' => $starterPlan->price,
                ]
            );

            $companyAdmin = User::updateOrCreate(
                ['email' => $index === 0 ? env('COMPANY_ADMIN_EMAIL', 'companyadmin@kilimanjaro.test') : 'admin@' . $venueCompany['slug'] . '.test'],
                [
                    'company_id' => $company->id,
                    'role_id' => $companyAdminRole->id,
                    'name' => $index === 0 ? env('COMPANY_ADMIN_NAME', 'Company Admin') : $venueCompany['name'] . ' Admin',
                    'password' => env('COMPANY_ADMIN_PASSWORD', 'password'),
                    'is_active' => true,
                ]
            );

            foreach ($venueCompany['rooms'] as $roomIndex => $room) {
                Event::updateOrCreate(
                    ['company_id' => $company->id, 'name' => $room['name']],
                    [
                        'description' => $room['name'] . ' is available for meetings, workshops, weddings, send-offs, institutional conferences, and private events.',
                        'venue' => $room['venue'],
                        'starts_at' => now()->addDays(7 + $roomIndex)->setTime(8, 0),
                        'ends_at' => now()->addDays(7 + $roomIndex)->setTime(18, 0),
                        'capacity' => $room['capacity'],
                        'price' => $room['price'],
                        'created_by' => $companyAdmin->id,
                        'status' => 'approved',
                        'is_public' => true,
                    ]
                );
            }
        }
    }
}
