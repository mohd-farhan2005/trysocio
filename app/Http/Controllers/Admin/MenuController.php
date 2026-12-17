<?php

namespace App\Http\Controllers\Admin;

use App\Models\NavigationMenu;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuController extends AdminBaseController
{
    public function index(): View
    {
        return view('admin.menus.index', [
            'menus' => NavigationMenu::with('children')
                ->whereNull('parent_id')
                ->orderBy('location')
                ->orderBy('display_order')
                ->get(),
            'parentOptions' => NavigationMenu::whereNull('parent_id')->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'url' => ['required', 'string', 'max:255'],
            'location' => ['required', 'in:header,footer'],
            'parent_id' => ['nullable', 'exists:navigation_menus,id'],
            'display_order' => ['nullable', 'integer'],
            'target' => ['required', 'in:_self,_blank'],
        ]);

        $data['display_order'] = (int) ($data['display_order'] ?? 0);
        $data['is_active'] = true;

        $menu = NavigationMenu::create($data);
        ActivityLogger::log('CREATE', 'Navigation Menus', "Added menu link '{$menu->title}'.");

        return back()->with('admin_success', 'Menu item added.');
    }

    public function toggleStatus(NavigationMenu $menu): RedirectResponse
    {
        return $this->toggleColumn($menu, 'is_active', 'Navigation Menus', $menu->title);
    }

    public function destroy(NavigationMenu $menu): RedirectResponse
    {
        $title = $menu->title;
        $menu->delete();
        ActivityLogger::log('DELETE', 'Navigation Menus', "Deleted menu link '{$title}'.");

        return back()->with('admin_success', 'Menu item deleted.');
    }
}
