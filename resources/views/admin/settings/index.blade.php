@extends('layouts.admin')

@section('title', 'Website Global Settings')
@section('page_title', 'Website Global Settings')
@section('page_subtitle', 'Manage agency identity, logos, central contact numbers, and social channels')

@section('content')
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-2">
        @csrf

        <div class="glass-card rounded-2xl p-6 space-y-4">
            <h2 class="font-display text-base font-bold text-white">Agency Identity &amp; Logos</h2>
            <div><label class="admin-label">Site Name</label><input type="text" name="site_name" value="{{ $settings['site_name'] ?? '' }}" class="admin-input"></div>
            <div><label class="admin-label">Site Tagline</label><input type="text" name="site_tagline" value="{{ $settings['site_tagline'] ?? '' }}" class="admin-input"></div>
            <div><label class="admin-label">Primary Logo</label><input type="file" name="logo" accept="image/*" class="admin-input text-xs"></div>
            <div><label class="admin-label">Light / White Logo</label><input type="file" name="logo_white" accept="image/*" class="admin-input text-xs"></div>
            <div><label class="admin-label">Footer Description</label><textarea name="footer_description" rows="3" class="admin-input">{{ $settings['footer_description'] ?? '' }}</textarea></div>
            <div><label class="admin-label">Copyright Text</label><input type="text" name="copyright_text" value="{{ $settings['copyright_text'] ?? '' }}" class="admin-input"></div>
        </div>

        <div class="glass-card rounded-2xl p-6 space-y-4">
            <h2 class="font-display text-base font-bold text-white">Central Contact &amp; Social Channels</h2>
            <div class="grid gap-3 sm:grid-cols-2">
                <div><label class="admin-label">Contact Phone</label><input type="text" name="contact_phone" value="{{ $settings['contact_phone'] ?? '' }}" class="admin-input"></div>
                <div><label class="admin-label">Alt Phone</label><input type="text" name="alt_phone" value="{{ $settings['alt_phone'] ?? '' }}" class="admin-input"></div>
                <div><label class="admin-label">Contact Email</label><input type="email" name="contact_email" value="{{ $settings['contact_email'] ?? '' }}" class="admin-input"></div>
                <div><label class="admin-label">WhatsApp Number</label><input type="text" name="whatsapp_number" value="{{ $settings['whatsapp_number'] ?? '' }}" class="admin-input"></div>
            </div>
            <div><label class="admin-label">Headquarters Address</label><textarea name="office_address" rows="2" class="admin-input">{{ $settings['office_address'] ?? '' }}</textarea></div>
            <div class="grid gap-3 sm:grid-cols-2">
                <div><label class="admin-label">LinkedIn URL</label><input type="url" name="social_linkedin" value="{{ $settings['social_linkedin'] ?? '' }}" class="admin-input"></div>
                <div><label class="admin-label">Instagram URL</label><input type="url" name="social_instagram" value="{{ $settings['social_instagram'] ?? '' }}" class="admin-input"></div>
                <div><label class="admin-label">Facebook URL</label><input type="url" name="social_facebook" value="{{ $settings['social_facebook'] ?? '' }}" class="admin-input"></div>
                <div><label class="admin-label">YouTube URL</label><input type="url" name="social_youtube" value="{{ $settings['social_youtube'] ?? '' }}" class="admin-input"></div>
            </div>
            <div><label class="admin-label">Google Maps Embed</label><input type="text" name="google_maps_embed" value="{{ $settings['google_maps_embed'] ?? '' }}" class="admin-input"></div>
            <button type="submit" class="btn-brand w-full rounded-xl px-6 py-3 text-xs font-semibold">Save All Website Settings</button>
        </div>
    </form>
@endsection
