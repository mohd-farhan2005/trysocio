<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use App\Services\MediaUploader;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class AdminBaseController extends Controller
{
    protected function uniqueSlug(string $modelClass, ?string $rawSlug, string $fallbackTitle, ?int $ignoreId = null, array $extraWhere = []): string
    {
        $base = Str::slug($rawSlug ?: $fallbackTitle) ?: 'item';
        $slug = $base;
        $counter = 2;

        while ($modelClass::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->when($extraWhere, fn ($q) => $q->where($extraWhere))
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }

    protected function uploadIfPresent(Request $request, string $field, string $folder, ?string $current = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $current;
        }

        return MediaUploader::store($request->file($field), $folder);
    }

    protected function logAndBack(string $action, string $module, string $description, string $message)
    {
        ActivityLogger::log($action, $module, $description);
        return back()->with('admin_success', $message);
    }

    protected function toggleColumn(Model $record, string $column, string $module, string $label)
    {
        $record->{$column} = ! (bool) $record->{$column};
        $record->save();

        $state = $record->{$column} ? 'Activated' : 'Deactivated';
        ActivityLogger::log('UPDATE', $module, "{$state} {$label} (#{$record->id}).");

        return back()->with('admin_success', "{$label} status updated.");
    }
}
