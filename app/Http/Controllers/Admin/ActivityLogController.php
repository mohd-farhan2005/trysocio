<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $query = ActivityLog::latest();

        if ($module = $request->input('module')) {
            $query->where('module', $module);
        }
        if ($search = trim((string) $request->input('search'))) {
            $query->where(fn ($q) => $q->where('description', 'like', "%{$search}%")->orWhere('user_name', 'like', "%{$search}%"));
        }

        return view('admin.activity-logs.index', [
            'logs' => $query->paginate(25)->withQueryString(),
            'modules' => ActivityLog::query()->distinct()->pluck('module'),
        ]);
    }
}
