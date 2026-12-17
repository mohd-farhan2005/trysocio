<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:140'],
            'service' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:80'],
            'message' => ['nullable', 'string', 'max:2000'],
            'source_page' => ['nullable', 'string', 'max:120'],
        ]);

        $inquiry = Inquiry::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Thank you! Your marketing proposal request has been received. Our team will contact you shortly.',
                'inquiry_id' => $inquiry->id,
            ], 201);
        }

        return back()->with('inquiry_success', 'Thank you! Your marketing proposal request has been received. Our team will contact you shortly.');
    }
}
