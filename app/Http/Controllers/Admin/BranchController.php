<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\Program;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BranchController extends AdminBaseController
{
    public function index(Request $request): View
    {
        $query = Branch::query()->orderBy('display_order')->orderBy('id');

        if ($search = trim((string) $request->input('search'))) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('city', 'like', "%{$search}%"));
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active');
        }

        return view('admin.branches.index', [
            'branches' => $query->paginate(12)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('admin.branches.form', [
            'branch' => new Branch(['is_active' => true, 'display_order' => 0]),
            'programs' => Program::orderBy('title')->get(),
            'selectedProgramIds' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateBranch($request);
        $data['slug'] = $this->uniqueSlug(Branch::class, $data['slug'] ?? null, $data['name']);
        $data['banner_image'] = $this->uploadIfPresent($request, 'banner_image', 'branches');
        $data['thumbnail_image'] = $this->uploadIfPresent($request, 'thumbnail_image', 'branches');

        $branch = Branch::create($data);
        $this->syncBranchPrograms($branch->id, $request->input('courses', []));

        ActivityLogger::log('CREATE', 'Branches', "Created branch {$branch->name} ({$branch->city}).");

        return redirect()->route('admin.branches.index')->with('admin_success', 'Branch created successfully.');
    }

    public function edit(Branch $branch): View
    {
        $selectedProgramIds = Program::all()
            ->filter(fn ($p) => in_array($branch->id, $p->branch_ids ?? []))
            ->pluck('id')
            ->all();

        return view('admin.branches.form', [
            'branch' => $branch,
            'programs' => Program::orderBy('title')->get(),
            'selectedProgramIds' => $selectedProgramIds,
        ]);
    }

    public function update(Request $request, Branch $branch): RedirectResponse
    {
        $data = $this->validateBranch($request);
        $data['slug'] = $this->uniqueSlug(Branch::class, $data['slug'] ?? null, $data['name'], $branch->id);
        $data['banner_image'] = $this->uploadIfPresent($request, 'banner_image', 'branches', $branch->banner_image);
        $data['thumbnail_image'] = $this->uploadIfPresent($request, 'thumbnail_image', 'branches', $branch->thumbnail_image);

        $branch->update($data);
        $this->syncBranchPrograms($branch->id, $request->input('courses', []));

        ActivityLogger::log('UPDATE', 'Branches', "Updated branch {$branch->name}.");

        return redirect()->route('admin.branches.index')->with('admin_success', 'Branch updated successfully.');
    }

    public function toggleStatus(Branch $branch): RedirectResponse
    {
        return $this->toggleColumn($branch, 'is_active', 'Branches', $branch->name);
    }

    public function destroy(Branch $branch): RedirectResponse
    {
        $name = $branch->name;
        $branch->delete();
        ActivityLogger::log('DELETE', 'Branches', "Deleted branch {$name}.");

        return back()->with('admin_success', 'Branch deleted.');
    }

    private function validateBranch(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'city' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'string', 'max:160'],
            'short_description' => ['nullable', 'string'],
            'full_description' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:50'],
            'alt_phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:160'],
            'whatsapp' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'map_embed_url' => ['nullable', 'string'],
            'seo_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer'],
            'banner_image' => ['nullable', 'image', 'max:4096'],
            'thumbnail_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['is_hq'] = $request->boolean('is_hq');
        $validated['display_order'] = (int) ($validated['display_order'] ?? 0);

        $titles = $request->input('facilities_title', []);
        $icons = $request->input('facilities_icon', []);
        $descs = $request->input('facilities_description', []);
        $facilities = [];
        foreach ($titles as $i => $t) {
            if (trim((string) $t) !== '') {
                $facilities[] = [
                    'title' => trim($t),
                    'icon' => trim((string) ($icons[$i] ?? '')),
                    'description' => trim((string) ($descs[$i] ?? '')),
                ];
            }
        }
        $validated['facilities'] = $facilities;

        return $validated;
    }

    private function syncBranchPrograms(int $branchId, array $selectedIds): void
    {
        $selectedIds = array_map('intval', $selectedIds);
        foreach (Program::all() as $program) {
            $ids = array_map('intval', $program->branch_ids ?? []);
            if (in_array($branchId, $ids, true) && ! in_array($program->id, $selectedIds, true)) {
                $program->update(['branch_ids' => array_values(array_diff($ids, [$branchId]))]);
            } elseif (! in_array($branchId, $ids, true) && in_array($program->id, $selectedIds, true)) {
                $ids[] = $branchId;
                $program->update(['branch_ids' => array_values(array_unique($ids))]);
            }
        }
    }
}
