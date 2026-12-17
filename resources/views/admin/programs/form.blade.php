@extends('layouts.admin')

@section('title', $program->exists ? 'Edit Service / Course' : 'Add Service / Course')
@section('page_title', $program->exists ? 'Edit: ' . $program->title : 'Add New Service / Course')

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.programs.index') }}" class="btn-ghost-dark rounded-xl px-4 py-2 text-xs font-semibold">&larr; Back to List</a>
    </div>

    <form action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}" method="POST" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-12">
        @csrf
        @if ($program->exists) @method('PUT') @endif

        <div class="space-y-6 lg:col-span-8">
            <div class="glass-card rounded-2xl p-6 space-y-4">
                <h2 class="font-display text-base font-bold text-white">1. Program / Service Details</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2"><label class="admin-label">Title *</label><input type="text" name="title" value="{{ old('title', $program->title) }}" required class="admin-input"></div>
                    <div>
                        <label class="admin-label">Category</label>
                        <select name="category_id" class="admin-input">
                            <option value="">Uncategorized</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $program->category_id) == $cat->id)>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div><label class="admin-label">Slug (optional)</label><input type="text" name="slug" value="{{ old('slug', $program->slug) }}" class="admin-input"></div>
                    <div><label class="admin-label">Duration / Billing</label><input type="text" name="duration" value="{{ old('duration', $program->duration) }}" class="admin-input"></div>
                    <div><label class="admin-label">Level / Wing</label><input type="text" name="level" value="{{ old('level', $program->level) }}" class="admin-input"></div>
                    <div><label class="admin-label">Eligibility / Target</label><input type="text" name="eligibility" value="{{ old('eligibility', $program->eligibility) }}" class="admin-input"></div>
                    <div><label class="admin-label">CTA Button Label</label><input type="text" name="enquiry_btn_text" value="{{ old('enquiry_btn_text', $program->enquiry_btn_text) }}" class="admin-input"></div>
                    <div class="sm:col-span-2"><label class="admin-label">Short Description</label><textarea name="short_description" rows="2" class="admin-input">{{ old('short_description', $program->short_description) }}</textarea></div>
                    <div class="sm:col-span-2"><label class="admin-label">Full Description</label><textarea name="full_description" rows="4" class="admin-input">{{ old('full_description', $program->full_description) }}</textarea></div>
                </div>
            </div>

            <div class="glass-card rounded-2xl p-6 space-y-4">
                <h2 class="font-display text-base font-bold text-white">2. Highlights &amp; Outcomes</h2>
                <div><label class="admin-label">Key Highlights (one per line)</label><textarea name="highlights" rows="3" class="admin-input">{{ old('highlights', $program->highlights) }}</textarea></div>
                <div><label class="admin-label">Learning / Delivery Outcomes</label><textarea name="learning_outcomes" rows="3" class="admin-input">{{ old('learning_outcomes', $program->learning_outcomes) }}</textarea></div>
                <div><label class="admin-label">Benefits</label><textarea name="benefits" rows="2" class="admin-input">{{ old('benefits', $program->benefits) }}</textarea></div>
            </div>

            <div class="glass-card rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="font-display text-base font-bold text-white">3. Syllabus / Capability Modules</h2>
                    <button type="button" onclick="addModuleRow()" class="btn-ghost-dark rounded-lg px-3 py-1.5 text-xs font-semibold">+ Add Module</button>
                </div>
                <div id="modules-wrap" class="space-y-3">
                    @foreach ($program->modules ?? [['title' => '', 'hours' => '', 'description' => '']] as $mod)
                        <div class="grid gap-2 rounded-xl border border-white/10 bg-white/[0.02] p-3 sm:grid-cols-3">
                            <input type="text" name="module_title[]" value="{{ $mod['title'] ?? '' }}" placeholder="Module Title" class="admin-input">
                            <input type="text" name="module_hours[]" value="{{ $mod['hours'] ?? '' }}" placeholder="Hours / Scope" class="admin-input">
                            <input type="text" name="module_description[]" value="{{ $mod['description'] ?? '' }}" placeholder="Description" class="admin-input">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="glass-card rounded-2xl p-6 space-y-3">
                <h2 class="font-display text-base font-bold text-white">4. SEO Settings</h2>
                <div><label class="admin-label">SEO Title</label><input type="text" name="seo_title" value="{{ old('seo_title', $program->seo_title) }}" class="admin-input"></div>
                <div><label class="admin-label">Meta Description</label><textarea name="meta_description" rows="2" class="admin-input">{{ old('meta_description', $program->meta_description) }}</textarea></div>
                <div><label class="admin-label">Meta Keywords</label><input type="text" name="meta_keywords" value="{{ old('meta_keywords', $program->meta_keywords) }}" class="admin-input"></div>
            </div>
        </div>

        <div class="space-y-6 lg:col-span-4">
            <div class="glass-card rounded-2xl p-6 space-y-4">
                <h2 class="font-display text-base font-bold text-white">Publish Controls</h2>
                <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $program->is_active))> Active / Published</label>
                <label class="flex items-center gap-2 text-sm text-slate-200"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $program->is_featured))> Featured on Homepage</label>
                <div><label class="admin-label">Display Order</label><input type="number" name="display_order" value="{{ old('display_order', $program->display_order) }}" class="admin-input"></div>
                <button type="submit" class="btn-brand w-full rounded-xl px-5 py-3 text-xs font-semibold">Save &amp; Publish</button>
            </div>

            <div class="glass-card rounded-2xl p-6 space-y-4">
                <h2 class="font-display text-base font-bold text-white">Visuals</h2>
                <div><label class="admin-label">Featured Image</label><input type="file" name="featured_image" accept="image/*" class="admin-input text-xs"></div>
                <div><label class="admin-label">Banner Image</label><input type="file" name="banner_image" accept="image/*" class="admin-input text-xs"></div>
            </div>

            <div class="glass-card rounded-2xl p-6 space-y-2">
                <h2 class="font-display text-base font-bold text-white">Offered At Offices</h2>
                @foreach ($branches as $b)
                    <label class="flex items-center gap-2 text-xs text-slate-300">
                        <input type="checkbox" name="branches[]" value="{{ $b->id }}" @checked(in_array($b->id, old('branches', $program->branch_ids ?? [])))>
                        {{ $b->city }}
                    </label>
                @endforeach
            </div>
        </div>
    </form>

    <script>
        function addModuleRow() {
            const div = document.createElement('div');
            div.className = 'grid gap-2 rounded-xl border border-white/10 bg-white/[0.02] p-3 sm:grid-cols-3';
            div.innerHTML = '<input type="text" name="module_title[]" placeholder="Module Title" class="admin-input"><input type="text" name="module_hours[]" placeholder="Hours / Scope" class="admin-input"><input type="text" name="module_description[]" placeholder="Description" class="admin-input">';
            document.getElementById('modules-wrap').appendChild(div);
        }
    </script>
@endsection
