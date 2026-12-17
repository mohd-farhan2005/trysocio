<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Blog;
use App\Models\Branch;
use App\Models\Category;
use App\Models\Event;
use App\Models\FacultyMember;
use App\Models\Inquiry;
use App\Models\NavigationMenu;
use App\Models\Program;
use App\Models\SeoPage;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@trysocio.com'],
            [
                'name' => 'Trysocio Administrator',
                'password' => Hash::make('Admin@12345'),
                'role' => 'Super Admin',
                'phone' => '+91 9446222280',
                'is_active' => true,
            ]
        );

        // Branches from trysocio.com
        $branchIds = [];
        $order = 1;
        foreach (config('trysocio.locations', []) as $slug => $loc) {
            $branch = Branch::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => 'Trysocio ' . $loc['city'],
                    'city' => $loc['city'],
                    'short_description' => $loc['lead'],
                    'full_description' => implode("\n\n", $loc['body'] ?? []),
                    'phone' => $loc['phone'],
                    'whatsapp' => '919446222280',
                    'address' => $loc['address'],
                    'is_active' => true,
                    'is_hq' => $slug === 'cochin',
                    'display_order' => $order++,
                ]
            );
            $branchIds[] = $branch->id;
        }

        // Categories
        $serviceCatIds = [];
        foreach (['Digital Marketing', 'Web & App Engineering', 'Brand & Creative Design'] as $i => $catName) {
            $cat = Category::firstOrCreate(
                ['type' => 'service', 'slug' => Str::slug($catName)],
                ['name' => $catName, 'display_order' => $i + 1, 'is_active' => true]
            );
            $serviceCatIds[$catName] = $cat->id;
        }

        $blogCat = Category::firstOrCreate(
            ['type' => 'blog', 'slug' => 'digital-marketing'],
            ['name' => 'Digital Marketing', 'display_order' => 1, 'is_active' => true]
        );

        Category::firstOrCreate(
            ['type' => 'gallery', 'slug' => 'agency-life'],
            ['name' => 'Agency & Training Studio', 'display_order' => 1, 'is_active' => true]
        );

        // Services / Programs
        $svcOrder = 1;
        foreach (config('trysocio.services', []) as $slug => $srv) {
            Program::firstOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $serviceCatIds[$srv['category']] ?? null,
                    'title' => $srv['short_title'],
                    'duration' => 'Monthly / Custom',
                    'level' => $srv['category'],
                    'enquiry_btn_text' => 'Get Free Marketing Proposal',
                    'short_description' => $srv['summary'],
                    'full_description' => $srv['hero_lead'],
                    'highlights' => implode("\n", $srv['highlights'] ?? []),
                    'modules' => collect($srv['capabilities'] ?? [])->map(fn ($c) => [
                        'title' => $c['name'],
                        'hours' => '',
                        'description' => $c['desc'],
                    ])->values()->all(),
                    'branch_ids' => $branchIds,
                    'is_active' => true,
                    'is_featured' => (bool) ($srv['featured'] ?? false),
                    'display_order' => $svcOrder++,
                ]
            );
        }

        // Faculty / Team Members
        foreach (config('trysocio.team', []) as $i => $member) {
            $faculty = FacultyMember::firstOrCreate(
                ['name' => $member['name']],
                [
                    'branch_id' => $branchIds[0] ?? null,
                    'designation' => $member['role'],
                    'photo' => $member['photo'] ?? null,
                    'display_order' => $i + 1,
                    'is_active' => true,
                ]
            );
            if (! $faculty->photo && ! empty($member['photo'])) {
                $faculty->update(['photo' => $member['photo']]);
            }
        }

        // Testimonials
        foreach (config('trysocio.testimonials', []) as $i => $item) {
            Testimonial::firstOrCreate(
                ['client_name' => $item['author'], 'content' => $item['quote']],
                [
                    'branch_id' => $branchIds[0] ?? null,
                    'role_company' => $item['location'],
                    'rating' => 5,
                    'display_order' => $i + 1,
                    'is_active' => true,
                ]
            );
        }

        // Blogs
        foreach (config('trysocio.blogs', []) as $post) {
            Blog::firstOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'category_id' => $blogCat->id,
                    'title' => $post['title'],
                    'short_description' => $post['excerpt'],
                    'content' => $post['excerpt'],
                    'author_name' => 'Trysocio Team',
                    'reading_time' => '4 min read',
                    'is_published' => true,
                    'is_featured' => true,
                ]
            );
        }

        // SEO Pages
        $seoDefaults = [
            'home' => ['Home', 'Home - Digital Marketing Company in Kochi, Kerala - Trysocio'],
            'about' => ['About Us', 'About - Digital Marketing Company in Kochi, Kerala - Trysocio'],
            'services' => ['Services', 'Digital Marketing & Web Services - Trysocio'],
            'team' => ['Our Team', 'Our Team - Digital Marketing Company in Kochi, Kerala - Trysocio'],
            'training' => ['Digital Marketing Training', 'Digital Marketing Training - Trysocio Digital Academy'],
            'contact' => ['Contact Us', 'Contact Us - Digital Marketing Company in Kochi, Kerala - Trysocio'],
        ];
        foreach ($seoDefaults as $key => [$label, $title]) {
            SeoPage::firstOrCreate(
                ['page_key' => $key],
                [
                    'page_label' => $label,
                    'seo_title' => $title,
                    'meta_robots' => 'index, follow',
                ]
            );
        }

        // Navigation Menus
        $menuItems = [
            ['Home', '/', 1],
            ['About', '/about', 2],
            ['Services', '/services', 3],
            ['Our Team', '/team', 4],
            ['Digital Marketing Training', '/training', 5],
            ['Contact Us', '/contact', 6],
        ];
        foreach ($menuItems as [$label, $url, $ord]) {
            NavigationMenu::firstOrCreate(
                ['title' => $label, 'location' => 'header'],
                ['url' => $url, 'display_order' => $ord, 'target' => '_self', 'is_active' => true]
            );
        }

        // Site Settings
        $settings = [
            'site_name' => 'TRYSOCIO MARKETING',
            'site_tagline' => 'Go Digital, Grow Business',
            'logo' => 'images/logo.png',
            'footer_description' => 'Our experience, knowledge, and conversion-focused approach make us the ideal choice for your digital marketing company.',
            'copyright_text' => 'Copyright © 2026 - TRYSOCIO MARKETING',
            'contact_phone' => '+91 9446222280',
            'alt_phone' => '8050612462',
            'whatsapp_number' => '+91 9446222280',
            'office_address' => '#35, Jawan Cross Road, Ponekkara, Edappally, Kochi, Kerala 682024',
            'social_linkedin' => 'https://www.linkedin.com/company/trysocio/',
            'social_instagram' => 'https://instagram.com/trysocio_marketing',
        ];
        foreach ($settings as $k => $v) {
            SiteSetting::firstOrCreate(['key' => $k], ['value' => $v]);
        }

        // Sample Event & Inquiry if empty
        if (Event::count() === 0) {
            Event::create([
                'branch_id' => $branchIds[0] ?? null,
                'title' => 'Digital Marketing & SEO Strategy Workshop',
                'category' => 'Workshop',
                'event_date' => now()->addDays(14)->toDateString(),
                'event_time' => '10:00 AM',
                'location' => 'Kochi & Kannur',
                'short_description' => 'Hands-on session covering SEO, Google Ads, and Social Media growth.',
                'is_active' => true,
            ]);
        }

        if (Inquiry::count() === 0) {
            Inquiry::create([
                'name' => 'Sample Lead',
                'email' => 'lead@example.com',
                'phone' => '+91 9446222280',
                'service' => 'Search Engine Optimization (SEO)',
                'location' => 'Kochi (Cochin)',
                'branch_id' => $branchIds[0] ?? null,
                'status' => 'new',
                'source_page' => 'home',
            ]);
        }

        if (ActivityLog::count() === 0) {
            ActivityLog::create([
                'user_id' => $admin->id,
                'user_name' => $admin->name,
                'action' => 'SEED',
                'module' => 'System',
                'description' => 'Initialized Trysocio Admin Console with agency records.',
                'ip_address' => '127.0.0.1',
            ]);
        }
    }
}
