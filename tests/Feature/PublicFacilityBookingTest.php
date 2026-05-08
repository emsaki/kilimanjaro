<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Company;
use App\Models\Event;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicFacilityBookingTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_browse_registered_facility_companies(): void
    {
        $company = $this->createSubscribedCompany();

        $response = $this->get('/facilities');

        $response->assertOk();
        $response->assertSee($company->name);
        $response->assertSee('Read More');
    }

    public function test_customer_can_view_company_page_and_submit_booking(): void
    {
        $company = $this->createSubscribedCompany();
        $facility = Event::create([
            'company_id' => $company->id,
            'created_by' => null,
            'name' => 'Main Conference Hall',
            'description' => 'Large hall for workshops and conferences.',
            'venue' => 'Kilimanjaro Wing',
            'starts_at' => now()->addWeek(),
            'ends_at' => now()->addWeek()->addHours(4),
            'capacity' => 100,
            'price' => 250000,
            'status' => 'approved',
            'is_public' => true,
        ]);

        $this->get('/facilities/' . $company->slug)
            ->assertOk()
            ->assertSee('Main Conference Hall')
            ->assertSee('Request Booking');

        $response = $this->post('/facilities/' . $company->slug . '/bookings', [
            'event_id' => $facility->id,
            'customer_name' => 'Open University',
            'customer_email' => 'events@openuniversity.test',
            'customer_phone' => '+255700000002',
            'quantity' => 20,
            'notes' => 'Workshop booking',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('bookings', [
            'company_id' => $company->id,
            'event_id' => $facility->id,
            'customer_name' => 'Open University',
            'customer_email' => 'events@openuniversity.test',
            'quantity' => 20,
            'status' => 'pending',
        ]);
    }

    private function createSubscribedCompany(): Company
    {
        $company = Company::create([
            'name' => 'Kilimanjaro Conference Center',
            'slug' => 'kilimanjaro-conference-center',
            'email' => 'info@kcc.test',
            'phone' => '+255700000001',
            'logo_path' => null,
            'primary_color' => '#0b7f86',
            'secondary_color' => '#b8632f',
            'timezone' => 'Africa/Dar_es_Salaam',
            'is_active' => true,
        ]);

        $plan = Plan::create([
            'name' => 'Starter',
            'price' => 0,
            'billing_cycle' => 'monthly',
            'max_events' => 10,
            'max_bookings' => 500,
            'features' => ['Facility booking'],
            'is_active' => true,
        ]);

        Subscription::create([
            'company_id' => $company->id,
            'plan_id' => $plan->id,
            'status' => 'active',
            'start_date' => now()->subDay(),
            'end_date' => now()->addYear(),
            'amount' => 0,
        ]);

        return $company;
    }
}
