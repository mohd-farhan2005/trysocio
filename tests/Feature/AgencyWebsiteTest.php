<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgencyWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'http://localhost']);
        app('url')->forceRootUrl('http://localhost');
    }

    public function test_primary_agency_pages_render_successfully(): void
    {
        $routes = [
            route('home'),
            route('about'),
            route('services.index'),
            route('team'),
            route('training'),
            route('contact'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertStatus(200);
        }

        $this->get(route('home'))
            ->assertStatus(200)
            ->assertSee('images/logo.png', false)
            ->assertSee('images/hero-3d.png', false)
            ->assertSee('images/services-showcase.jpg', false)
            ->assertSee('images/about-strategy.jpg', false)
            ->assertSee('images/academy-studio.jpg', false)
            ->assertSee('data-stack-deck', false)
            ->assertSee('data-stack-card', false)
            ->assertSee('data-scroll-3d', false)
            ->assertSee('data-tilt-3d', false)
            ->assertSee('Power your business Online to new heights', false);
    }

    public function test_all_configured_service_and_location_pages_render(): void
    {
        foreach (array_keys(config('trysocio.services')) as $slug) {
            $this->get(route('services.show', $slug))->assertStatus(200);
        }

        foreach (array_keys(config('trysocio.locations')) as $city) {
            $this->get(route('locations.show', $city))->assertStatus(200);
        }

        $this->get('/services/non-existent-service')->assertStatus(404);
        $this->get('/locations/unknown-city')->assertStatus(404);
    }

    public function test_consultation_inquiry_is_validated_and_persisted(): void
    {
        $this->postJson(route('inquiries.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
        ])->assertStatus(422);

        $response = $this->postJson(route('inquiries.store'), [
            'name' => 'Aarav Menon',
            'email' => 'aarav@example.com',
            'phone' => '+91 9446222280',
            'company' => 'Kochi Retail Co',
            'service' => 'Search Engine Optimization (SEO)',
            'location' => 'Kochi (Cochin)',
            'message' => 'Looking for SEO and Google Ads growth.',
            'source_page' => 'home',
        ]);

        $response->assertStatus(201)->assertJson(['ok' => true]);
        $this->assertDatabaseHas('inquiries', [
            'name' => 'Aarav Menon',
            'email' => 'aarav@example.com',
            'status' => 'new',
        ]);
        $this->assertSame(1, Inquiry::count());
    }
}
