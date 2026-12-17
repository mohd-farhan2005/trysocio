@extends('layouts.admin')

@section('title', $branch->exists ? 'Edit Branch' : 'Add New Branch')
@section('page_title', $branch->exists ? 'Edit Branch: ' . $branch->name : 'Add New Branch')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.branches.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">&larr; Back to Branches</a>
    </div>

    <form action="{{ $branch->exists ? route('admin.branches.update', $branch) : route('admin.branches.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-12">
        @csrf
        @if ($branch->exists) @method('PUT') @endif

        <div class="space-y-6 lg:col-span-8">
            <div class="glass-card rounded-2xl p-6 space-y-4">
                <h2 class="font-display text-base font-bold text-white">1. Basic Office Information</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="admin-label">Branch Name *</label><input type="text" name="name" value="{{ old('name', $branch->name) }}" required class="admin-input"></div>
                    <div><label class="admin-label">City *</label><input type="text" name="city" value="{{ old('city', $branch->city) }}" required class="admin-input"></div>
                    <div class="sm:col-span-2"><label class="admin-label">URL Slug (auto if blank)</label><input type="text" name="slug" value="{{ old('slug', $branch->slug) }}" class="admin-input"></div>
                    <div class="sm:col-span-2"><label class="admin-label">Short Description</label><textarea name="short_description" rows="2" class="admin-input">{{ old('short_description', $branch->short_description) }}</textarea></div>
                    <div class="sm:col-span-2"><label class="admin-label">Full Description</label><textarea name="full_description" rows="4" class="admin-input">{{ old('full_description', $branch->full_description) }}</textarea></div>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-6 space-y-4">
                <h2 class="font-display text-base font-bold text-white">2. Contact &amp; Location Information</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="admin-label">Phone</label><input type="text" name="phone" value="{{ old('phone', $branch->phone) }}" class="admin-input"></div>
                    <div><label class="admin-label">Alt Phone</label><input type="text" name="alt_phone" value="{{ old('alt_phone', $branch->alt_phone) }}" class="admin-input"></div>
                    <div><label class="admin-label">Email</label><input type="email" name="email" value="{{ old('email', $branch->email) }}" class="admin-input"></div>
                    <div><label class="admin-label">WhatsApp</label><input type="text" name="whatsapp" value="{{ old('whatsapp', $branch->whatsapp) }}" class="admin-input"></div>
                    <div class="sm:col-span-2"><label class="admin-label">Address</label><textarea name="address" rows="2" class="admin-input">{{ old('address', $branch->address) }}</textarea></div>
                    <div class="sm:col-span-2"><label class="admin-label">Google Maps Embed URL</label><input type="text" name="map_embed_url" value="{{ old('map_embed_url', $branch->map_embed_url) }}" class="admin-input"></div>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-base font-bold text-white">3. Facilities &amp; Amenities</h2>
                    <button type="button" onclick="addFacilityRow()" class="btn-ghost-dark rounded-lg px-3 py-1.5 text-xs font-semibold">+ Add Facility Item</button>
                </div>
                <div id="facilities-wrap" class="space-y-3">
                    @foreach (old('facilities_title') ? collect(old('facilities_title'))->map(fn($t, $i) => ['title' => $t, 'icon' => old('facilities_icon')[$i] ?? '', 'description' => old('facilities_description')[$i] ?? '']) : ($branch->facilities ?? [['title' => '', 'icon' => '', 'description' => '']]) as $fac)
                        <div class="grid gap-2 rounded-xl border border-white/10 bg-white/[0.02] p-3 sm:grid-cols-3">
                            <input type="text" name="facilities_title[]" value="{{ $fac['title'] ?? '' }}" placeholder="Title" class="admin-input">
                            <input type="text" name="facilities_icon[]" value="{{ $fac['icon'] ?? '' }}" placeholder="Icon name" class="admin-input">
                            <input type="text" name="facilities_description[]" value="{{ $fac['description'] ?? '' }}" placeholder="Description" class="admin-input">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="glass-card rounded-2xl p-6 space-y-4">
                <h2 class="font-display text-base font-bold text-white">4. Branch SEO Settings</h2>
                <div class="space-y-3">
                    <div><label class="admin-label">SEO Title</label><input type="text" name="seo_title" value="{{ old('seo_title', $branch->seo_title) }}" class="admin-input"></div>
                    <div><label class="admin-label">Meta Description</label><textarea name="meta_description" rows="2" class="admin-input">{{ old('meta_description', $branch->meta_description) }}</textarea></div>
                    <div><label class="admin-label">Meta Keywords</label><input type="text" name="meta_keywords" value="{{ old('meta_keywords', $branch->meta_keywords) }}" class="admin-input"></div>
                </div>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="glass-card rounded-2xl p-6 space-y-4">
                <h2 class="font-display text-base font-bold text-white">Status &amp; Order</h2>
                <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $branch->is_active))> Active / Published</label>
                <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_hq" value="1" @checked(old('is_hq', $branch->is_hq))> Headquarters (HQ)</label>
                <div><label class="admin-label">Display Order</label><input type="number" name="display_order" value="{{ old('display_order', $branch->display_order) }}" class="admin-input"></div>
                <button type="submit" class="btn-brand w-full rounded-xl px-5 py-3 text-xs font-semibold">Save &amp; Publish Branch</button>
            </div>

            <div class="glass-card rounded-2xl p-6 space-y-4">
                <h2 class="font-display text-base font-bold text-white">Branch Photos</h2>
                <div><label class="admin-label">Banner Image</label><input type="file" name="banner_image" accept="image/*" class="admin-input text-xs"></div>
                <div><label class="admin-label">Thumbnail Image</label><input type="file" name="thumbnail_image" accept="image/*" class="admin-input text-xs"></div>
            </div>

            <div class="glass-card rounded-2xl p-6 space-y-3">
                <h2 class="font-display text-base font-bold text-white">Services / Courses Offered</h2>
                <div class="max-h-60 space-y-2 overflow-y-auto pr-1 text-xs">
                    @foreach ($programs as $prog)
                        <label class="flex items-center gap-2 text-slate-300">
                            <input type="checkbox" name="courses[]" value="{{ $prog->id }}" @checked(in_array($prog->id, $selectedProgramIds))>
                            {{ $prog->title }}
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </form>

    <script>
        function addFacilityRow() {
            const div = document.createElement('div');
            div.className = 'grid gap-2 rounded-xl border border-white/10 bg-white/[0.02] p-3 sm:grid-cols-3';
            div.innerHTML = '<input type="text" name="facilities_title[]" placeholder="Title" class="admin-input"><input type="text" name="facilities_icon[]" placeholder="Icon name" class="admin-input"><input type="text" name="facilities_description[]" placeholder="Description" class="admin-input">';
            document.getElementById('facilities-wrap').appendChild(div);
        }
    </script>
@endsection
