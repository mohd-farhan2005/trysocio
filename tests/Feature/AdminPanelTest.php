<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Inquiry;
use App\Models\SeoPage;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'http://localhost']);
        app('url')->forceRootUrl('http://localhost');
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/enquiries')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertStatus(200);
    }

    public function test_admin_can_sign_in_and_visit_all_module_pages(): void
    {
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'admin@trysocio.com')->firstOrFail();

        $this->post('/admin/login', [
            'email' => 'admin@trysocio.com',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => 'admin@trysocio.com',
            'password' => 'Admin@12345',
        ])->assertRedirect('/admin');

        $this->actingAs($admin);

        $pages = [
            '/admin',
            '/admin/enquiries',
            '/admin/branches',
            '/admin/branches/create',
            '/admin/programs',
            '/admin/programs/create',
            '/admin/categories',
            '/admin/categories?type=blog',
            '/admin/categories?type=gallery',
            '/admin/faculty',
            '/admin/faculty/create',
            '/admin/testimonials',
            '/admin/testimonials/create',
            '/admin/placements',
            '/admin/placements/create',
            '/admin/gallery',
            '/admin/gallery/create',
            '/admin/events',
            '/admin/events/create',
            '/admin/blogs',
            '/admin/blogs/create',
            '/admin/media',
            '/admin/menus',
            '/admin/seo',
            '/admin/settings',
            '/admin/users',
            '/admin/users/create',
            '/admin/activity-logs',
        ];

        foreach ($pages as $path) {
            $this->get($path)->assertStatus(200);
        }

        $this->get('/admin/banners')->assertStatus(404);
        $this->get('/admin/homepage')->assertStatus(404);
    }

    public function test_admin_crud_enquiries_cms_and_logging_work_end_to_end(): void
    {
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'admin@trysocio.com')->firstOrFail();
        $this->actingAs($admin);

        // Create branch
        $this->post('/admin/branches', [
            'name' => 'Trysocio Calicut',
            'city' => 'Calicut',
            'phone' => '+91 9446222280',
            'is_active' => '1',
        ])->assertRedirect('/admin/branches');
        $this->assertDatabaseHas('branches', ['city' => 'Calicut']);

        // Create service/program
        $this->post('/admin/programs', [
            'title' => 'Performance Marketing',
            'duration' => 'Monthly',
            'is_active' => '1',
        ])->assertRedirect('/admin/programs');
        $this->assertDatabaseHas('programs', ['title' => 'Performance Marketing']);

        // Enquiry status, note & CSV export
        $inquiry = Inquiry::firstOrFail();
        $this->post("/admin/enquiries/{$inquiry->id}/status", [
            'status' => 'qualified',
            'assigned_to' => $admin->id,
        ])->assertSessionHas('admin_success');
        $this->assertDatabaseHas('inquiries', ['id' => $inquiry->id, 'status' => 'qualified']);

        $this->post("/admin/enquiries/{$inquiry->id}/notes", [
            'note' => 'Called client and sent SEO audit.',
        ])->assertSessionHas('admin_success');
        $this->assertDatabaseHas('inquiry_notes', ['inquiry_id' => $inquiry->id]);

        $this->get('/admin/enquiries/export')->assertStatus(200);

        // Update SEO & Settings
        $seo = SeoPage::where('page_key', 'home')->firstOrFail();
        $this->post('/admin/seo', [
            'page_key' => $seo->page_key,
            'seo_title' => 'Updated Home SEO Title',
            'meta_robots' => 'index, follow',
        ])->assertSessionHas('admin_success');
        $this->assertDatabaseHas('seo_pages', ['page_key' => 'home', 'seo_title' => 'Updated Home SEO Title']);

        $this->post('/admin/settings', [
            'site_name' => 'TRYSOCIO MARKETING',
            'contact_phone' => '+91 9446222280',
        ])->assertSessionHas('admin_success');

        // Create staff user
        $this->post('/admin/users', [
            'name' => 'Manager One',
            'email' => 'manager@trysocio.com',
            'password' => 'Secret@123',
            'role' => 'Manager',
            'is_active' => '1',
        ])->assertRedirect('/admin/users');
        $this->assertTrue(Hash::check('Secret@123', User::where('email', 'manager@trysocio.com')->value('password')));

        // Activity log recorded
        $this->assertGreaterThan(1, ActivityLog::count());

        // Seeded team images render on homepage and /team
        $this->get('/')->assertStatus(200)->assertSee('images/team-1.jpg', false);
        $this->get('/team')->assertStatus(200)->assertSee('images/team-8.jpg', false);
    }
}
