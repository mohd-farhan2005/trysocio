<?php

namespace App\Http\Controllers\Admin;

use App\Models\SiteSetting;
use App\Services\ActivityLogger;
use App\Services\MediaUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends AdminBaseController
{
    public function index(): View
    {
        return view('admin.settings.index', [
            'settings' => SiteSetting::getMap(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $fields = [
            'site_name', 'site_tagline', 'footer_description', 'copyright_text',
            'contact_phone', 'alt_phone', 'contact_email', 'whatsapp_number',
            'office_address', 'social_facebook', 'social_instagram',
            'social_linkedin', 'social_youtube', 'google_maps_embed',
        ];

        foreach ($fields as $key) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $request->input($key)]
            );
        }

        foreach (['logo', 'logo_white'] as $fileKey) {
            if ($request->hasFile($fileKey)) {
                $path = MediaUploader::store($request->file($fileKey), 'settings');
                SiteSetting::updateOrCreate(['key' => $fileKey], ['value' => $path]);
            }
        }

        ActivityLogger::log('UPDATE', 'Website Settings', 'Updated global website settings and contact channels.');

        return back()->with('admin_success', 'Website global settings saved.');
    }
}
