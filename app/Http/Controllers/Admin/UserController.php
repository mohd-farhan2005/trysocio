<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends AdminBaseController
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::with('branch')->orderBy('id')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.form', [
            'user' => new User(['is_active' => true, 'role' => 'Manager']),
            'branches' => Branch::orderBy('display_order')->get(),
            'roles' => ['Super Admin', 'Manager', 'Counselor', 'Editor'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['required', 'string', 'max:50'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active');
        $data['avatar'] = $this->uploadIfPresent($request, 'avatar', 'avatars');

        $user = User::create($data);
        ActivityLogger::log('CREATE', 'Staff & Users', "Created staff user {$user->name} ({$user->role}).");

        return redirect()->route('admin.users.index')->with('admin_success', 'Staff account created.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'branches' => Branch::orderBy('display_order')->get(),
            'roles' => ['Super Admin', 'Manager', 'Counselor', 'Editor'],
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6'],
            'phone' => ['nullable', 'string', 'max:40'],
            'role' => ['required', 'string', 'max:50'],
            'branch_id' => ['nullable', 'exists:branches,id'],
            'avatar' => ['nullable', 'image', 'max:2048'],
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['avatar'] = $this->uploadIfPresent($request, 'avatar', 'avatars', $user->avatar);

        $user->update($data);
        ActivityLogger::log('UPDATE', 'Staff & Users', "Updated staff user {$user->name}.");

        return redirect()->route('admin.users.index')->with('admin_success', 'Staff account updated.');
    }

    public function toggleStatus(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('admin_error', 'You cannot deactivate your own active account.');
        }

        return $this->toggleColumn($user, 'is_active', 'Staff & Users', $user->name);
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('admin_error', 'You cannot delete your own active account.');
        }

        $name = $user->name;
        $user->delete();
        ActivityLogger::log('DELETE', 'Staff & Users', "Deleted staff user {$name}.");

        return back()->with('admin_success', 'Staff user removed.');
    }
}
