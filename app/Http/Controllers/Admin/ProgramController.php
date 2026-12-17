<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Program;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends AdminBaseController
{
    public function index(Request $request): View
    {
        $query = Program::query()->with('category')->orderBy('display_order')->orderBy('id');

        if ($search = trim((string) $request->input('search'))) {
            $query->where('title', 'like', "%{$search}%");
        }
        if ($catId = $request->input('category_id')) {
            $query->where('category_id', $catId);
        }

        return view('admin.programs.index', [
            'programs' => $query->paginate(12)->withQueryString(),
            'categories' => Category::where('type', 'service')->orderBy('display_order')->get(),
            'branchesMap' => Branch::pluck('city', 'id'),
        ]);
    }

    public function create(): View
    {
        return view('admin.programs.form', [
            'program' => new Program(['is_active' => true, 'enquiry_btn_text' => 'Get Free Marketing Proposal']),
            'categories' => Category::where('type', 'service')->orderBy('display_order')->get(),
            'branches' => Branch::orderBy('display_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProgram($request);
        $data['slug'] = $this->uniqueSlug(Program::class, $data['slug'] ?? null, $data['title']);
        $data['featured_image'] = $this->uploadIfPresent($request, 'featured_image', 'programs');
        $data['banner_image'] = $this->uploadIfPresent($request, 'banner_image', 'programs');

        $program = Program::create($data);
        ActivityLogger::log('CREATE', 'Services & Courses', "Created program '{$program->title}'.");

        return redirect()->route('admin.programs.index')->with('admin_success', 'Service / Course created successfully.');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.form', [
            'program' => $program,
            'categories' => Category::where('type', 'service')->orderBy('display_order')->get(),
            'branches' => Branch::orderBy('display_order')->get(),
        ]);
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $data = $this->validateProgram($request);
        $data['slug'] = $this->uniqueSlug(Program::class, $data['slug'] ?? null, $data['title'], $program->id);
        $data['featured_image'] = $this->uploadIfPresent($request, 'featured_image', 'programs', $program->featured_image);
        $data['banner_image'] = $this->uploadIfPresent($request, 'banner_image', 'programs', $program->banner_image);

        $program->update($data);
        ActivityLogger::log('UPDATE', 'Services & Courses', "Updated program '{$program->title}'.");

        return redirect()->route('admin.programs.index')->with('admin_success', 'Service / Course updated successfully.');
    }

    public function toggleStatus(Program $program): RedirectResponse
    {
        return $this->toggleColumn($program, 'is_active', 'Services & Courses', $program->title);
    }

    public function destroy(Program $program): RedirectResponse
    {
        $title = $program->title;
        $program->delete();
        ActivityLogger::log('DELETE', 'Services & Courses', "Deleted program '{$title}'.");

        return back()->with('admin_success', 'Service / Course deleted.');
    }

    private function validateProgram(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:180'],
            'duration' => ['nullable', 'string', 'max:80'],
            'level' => ['nullable', 'string', 'max:80'],
            'eligibility' => ['nullable', 'string', 'max:160'],
            'enquiry_btn_text' => ['nullable', 'string', 'max:80'],
            'short_description' => ['nullable', 'string'],
            'full_description' => ['nullable', 'string'],
            'highlights' => ['nullable', 'string'],
            'learning_outcomes' => ['nullable', 'string'],
            'benefits' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer'],
            'featured_image' => ['nullable', 'image', 'max:4096'],
            'banner_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        $data['branch_ids'] = array_map('intval', $request->input('branches', []));

        $titles = $request->input('module_title', []);
        $hours = $request->input('module_hours', []);
        $descs = $request->input('module_description', []);
        $modules = [];
        foreach ($titles as $i => $t) {
            if (trim((string) $t) !== '') {
                $modules[] = [
                    'title' => trim($t),
                    'hours' => trim((string) ($hours[$i] ?? '')),
                    'description' => trim((string) ($descs[$i] ?? '')),
                ];
            }
        }
        $data['modules'] = $modules;

        return $data;
    }
}
