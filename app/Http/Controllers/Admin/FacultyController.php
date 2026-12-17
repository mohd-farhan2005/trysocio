<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\FacultyMember;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacultyController extends AdminBaseController
{
    public function index(): View
    {
        return view('admin.faculty.index', [
            'members' => FacultyMember::with('branch')->orderBy('display_order')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.faculty.form', [
            'member' => new FacultyMember(['is_active' => true]),
            'branches' => Branch::orderBy('display_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateMember($request);
        $data['photo'] = $this->uploadIfPresent($request, 'photo', 'faculty');

        $member = FacultyMember::create($data);
        ActivityLogger::log('CREATE', 'Team & Faculty', "Added team member {$member->name}.");

        return redirect()->route('admin.faculty.index')->with('admin_success', 'Team member added.');
    }

    public function edit(FacultyMember $faculty): View
    {
        return view('admin.faculty.form', [
            'member' => $faculty,
            'branches' => Branch::orderBy('display_order')->get(),
        ]);
    }

    public function update(Request $request, FacultyMember $faculty): RedirectResponse
    {
        $data = $this->validateMember($request);
        if ($request->boolean('remove_photo') && ! $request->hasFile('photo')) {
            $data['photo'] = null;
        } else {
            $data['photo'] = $this->uploadIfPresent($request, 'photo', 'faculty', $faculty->photo);
        }

        $faculty->update($data);
        ActivityLogger::log('UPDATE', 'Team & Faculty', "Updated team member {$faculty->name}.");

        return redirect()->route('admin.faculty.index')->with('admin_success', 'Team member updated.');
    }

    public function toggleStatus(FacultyMember $faculty): RedirectResponse
    {
        return $this->toggleColumn($faculty, 'is_active', 'Team & Faculty', $faculty->name);
    }

    public function destroy(FacultyMember $faculty): RedirectResponse
    {
        $name = $faculty->name;
        $faculty->delete();
        ActivityLogger::log('DELETE', 'Team & Faculty', "Removed team member {$name}.");

        return back()->with('admin_success', 'Team member removed.');
    }

    private function validateMember(Request $request): array
    {
        $data = $request->validate([
            'branch_id' => ['nullable', 'exists:branches,id'],
            'name' => ['required', 'string', 'max:140'],
            'designation' => ['required', 'string', 'max:140'],
            'qualification' => ['nullable', 'string', 'max:160'],
            'experience' => ['nullable', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:50'],
            'linkedin_url' => ['nullable', 'url', 'max:255'],
            'bio' => ['nullable', 'string'],
            'display_order' => ['nullable', 'integer'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['display_order'] = (int) ($data['display_order'] ?? 0);

        return $data;
    }
}
