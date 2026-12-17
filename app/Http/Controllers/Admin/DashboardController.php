<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Blog;
use App\Models\Branch;
use App\Models\FacultyMember;
use App\Models\Inquiry;
use App\Models\Placement;
use App\Models\Program;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'enquiries_total' => Inquiry::count(),
                'enquiries_new' => Inquiry::where('status', 'new')->count(),
                'branches_active' => Branch::where('is_active', true)->count(),
                'programs_active' => Program::where('is_active', true)->count(),
                'blogs_published' => Blog::where('is_published', true)->count(),
                'faculty_count' => FacultyMember::where('is_active', true)->count(),
                'testimonials_count' => Testimonial::where('is_active', true)->count(),
                'placements_count' => Placement::where('is_active', true)->count(),
            ],
            'recentEnquiries' => Inquiry::with('assignee')->latest()->take(6)->get(),
            'activeBranches' => Branch::where('is_active', true)->orderBy('display_order')->take(4)->get(),
            'programsOverview' => Program::with('category')->orderBy('display_order')->take(6)->get(),
            'recentLogs' => ActivityLog::latest()->take(8)->get(),
        ]);
    }
}
