<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\PlacementController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AgencyController;
use App\Http\Controllers\InquiryController;
use Illuminate\Support\Facades\Route;

// Public Website Routes (unchanged frontend design)
Route::controller(AgencyController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/about', 'about')->name('about');
    Route::get('/services', 'services')->name('services.index');
    Route::get('/services/{slug}', 'serviceShow')->name('services.show');
    Route::get('/team', 'team')->name('team');
    Route::get('/training', 'training')->name('training');
    Route::get('/locations/{city}', 'locationShow')->name('locations.show');
    Route::get('/contact', 'contact')->name('contact');
});

Route::post('/contact', [InquiryController::class, 'store'])->name('inquiries.store');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Protected Admin Console
    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Enquiries / Leads CRM
        Route::get('/enquiries/export', [EnquiryController::class, 'exportCsv'])->name('enquiries.export');
        Route::get('/enquiries', [EnquiryController::class, 'index'])->name('enquiries.index');
        Route::get('/enquiries/{enquiry}', [EnquiryController::class, 'show'])->name('enquiries.show');
        Route::post('/enquiries/{enquiry}/status', [EnquiryController::class, 'updateStatus'])->name('enquiries.status');
        Route::post('/enquiries/{enquiry}/notes', [EnquiryController::class, 'addNote'])->name('enquiries.notes');
        Route::delete('/enquiries/{enquiry}', [EnquiryController::class, 'destroy'])->name('enquiries.destroy');

        // Branches / Offices
        Route::post('/branches/{branch}/toggle', [BranchController::class, 'toggleStatus'])->name('branches.toggle');
        Route::resource('/branches', BranchController::class)->except(['show']);

        // Categories (Service, Blog, Gallery)
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Services & Courses (Programs)
        Route::post('/programs/{program}/toggle', [ProgramController::class, 'toggleStatus'])->name('programs.toggle');
        Route::resource('/programs', ProgramController::class)->except(['show']);

        // Faculty / Team Directory
        Route::post('/faculty/{faculty}/toggle', [FacultyController::class, 'toggleStatus'])->name('faculty.toggle');
        Route::resource('/faculty', FacultyController::class)->except(['show']);

        // Testimonials
        Route::post('/testimonials/{testimonial}/toggle', [TestimonialController::class, 'toggleStatus'])->name('testimonials.toggle');
        Route::resource('/testimonials', TestimonialController::class)->except(['show']);

        // Placements / Client Showcase
        Route::post('/placements/bulk-destroy', [PlacementController::class, 'bulkDestroy'])->name('placements.bulk-destroy');
        Route::resource('/placements', PlacementController::class)->only(['index', 'create', 'store', 'destroy']);

        // Gallery
        Route::post('/gallery/bulk-destroy', [GalleryController::class, 'bulkDestroy'])->name('gallery.bulk-destroy');
        Route::resource('/gallery', GalleryController::class)->only(['index', 'create', 'store', 'destroy']);

        // Events & Workshops
        Route::post('/events/{event}/toggle', [EventController::class, 'toggleStatus'])->name('events.toggle');
        Route::resource('/events', EventController::class)->except(['show']);

        // Blogs & Articles
        Route::post('/blogs/bulk-destroy', [BlogController::class, 'bulkDestroy'])->name('blogs.bulk-destroy');
        Route::post('/blogs/{blog}/toggle', [BlogController::class, 'toggleStatus'])->name('blogs.toggle');
        Route::resource('/blogs', BlogController::class)->except(['show']);

        // Central Media Library
        Route::resource('/media', MediaController::class)->only(['index', 'store', 'destroy']);

        // Navigation Menus
        Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');
        Route::post('/menus', [MenuController::class, 'store'])->name('menus.store');
        Route::post('/menus/{menu}/toggle', [MenuController::class, 'toggleStatus'])->name('menus.toggle');
        Route::delete('/menus/{menu}', [MenuController::class, 'destroy'])->name('menus.destroy');

        // SEO & Sitemap
        Route::get('/seo', [SeoController::class, 'index'])->name('seo.index');
        Route::post('/seo', [SeoController::class, 'update'])->name('seo.update');

        // Global Website Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

        // Staff & Users
        Route::post('/users/{user}/toggle', [UserController::class, 'toggleStatus'])->name('users.toggle');
        Route::resource('/users', UserController::class)->except(['show']);

        // Activity Logs
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    });
});
