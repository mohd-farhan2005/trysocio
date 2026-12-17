<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\Testimonial;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends AdminBaseController
{
    public function index(): View
    {
        return view('admin.testimonials.index', [
            'testimonials' => Testimonial::with('branch')->orderBy('display_order')->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.testimonials.form', [
            'testimonial' => new Testimonial(['is_active' => true, 'rating' => 5]),
            'branches' => Branch::orderBy('display_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTestimonial($request);
        $data['photo'] = $this->uploadIfPresent($request, 'photo', 'testimonials');

        $t = Testimonial::create($data);
        ActivityLogger::log('CREATE', 'Testimonials', "Added testimonial from {$t->client_name}.");

        return redirect()->route('admin.testimonials.index')->with('admin_success', 'Testimonial added.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', [
            'testimonial' => $testimonial,
            'branches' => Branch::orderBy('display_order')->get(),
        ]);
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $data = $this->validateTestimonial($request);
        $data['photo'] = $this->uploadIfPresent($request, 'photo', 'testimonials', $testimonial->photo);

        $testimonial->update($data);
        ActivityLogger::log('UPDATE', 'Testimonials', "Updated testimonial from {$testimonial->client_name}.");

        return redirect()->route('admin.testimonials.index')->with('admin_success', 'Testimonial updated.');
    }

    public function toggleStatus(Testimonial $testimonial): RedirectResponse
    {
        return $this->toggleColumn($testimonial, 'is_active', 'Testimonials', $testimonial->client_name);
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        $name = $testimonial->client_name;
        $testimonial->delete();
        ActivityLogger::log('DELETE', 'Testimonials', "Deleted testimonial from {$name}.");

        return back()->with('admin_success', 'Testimonial deleted.');
    }

    private function validateTestimonial(Request $request): array
    {
        $data = $request->validate([
            'branch_id' => ['nullable', 'exists:branches,id'],
            'client_name' => ['required', 'string', 'max:140'],
            'program_name' => ['nullable', 'string', 'max:140'],
            'role_company' => ['nullable', 'string', 'max:160'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'content' => ['required', 'string'],
            'display_order' => ['nullable', 'integer'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['display_order'] = (int) ($data['display_order'] ?? 0);

        return $data;
    }
}
