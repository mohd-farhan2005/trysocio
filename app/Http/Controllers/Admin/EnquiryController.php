<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\Inquiry;
use App\Models\InquiryNote;
use App\Models\Program;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EnquiryController extends AdminBaseController
{
    public function index(Request $request): View
    {
        $query = Inquiry::query()->with(['assignee', 'branch'])->latest();

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('company', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($location = $request->input('location')) {
            $query->where('location', $location);
        }
        if ($service = $request->input('service')) {
            $query->where('service', $service);
        }

        return view('admin.enquiries.index', [
            'enquiries' => $query->paginate(15)->withQueryString(),
            'branches' => Branch::orderBy('display_order')->get(),
            'programs' => Program::orderBy('title')->get(),
            'staffUsers' => User::where('is_active', true)->orderBy('name')->get(),
            'statuses' => ['new', 'contacted', 'qualified', 'converted', 'closed'],
        ]);
    }

    public function show(Inquiry $enquiry): View
    {
        $enquiry->load(['notes', 'assignee', 'branch']);

        return view('admin.enquiries.show', [
            'enquiry' => $enquiry,
            'staffUsers' => User::where('is_active', true)->orderBy('name')->get(),
            'statuses' => ['new', 'contacted', 'qualified', 'converted', 'closed'],
        ]);
    }

    public function updateStatus(Request $request, Inquiry $enquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,contacted,qualified,converted,closed'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $enquiry->update($data);
        ActivityLogger::log('UPDATE', 'Enquiries', "Updated enquiry #{$enquiry->id} ({$enquiry->name}) status to {$data['status']}.");

        return back()->with('admin_success', 'Lead pipeline status & assignment updated.');
    }

    public function addNote(Request $request, Inquiry $enquiry): RedirectResponse
    {
        $data = $request->validate([
            'note' => ['required', 'string', 'max:2000'],
        ]);

        InquiryNote::create([
            'inquiry_id' => $enquiry->id,
            'user_id' => Auth::id(),
            'author_name' => Auth::user()->name,
            'note' => $data['note'],
        ]);

        ActivityLogger::log('NOTE', 'Enquiries', "Added internal note to enquiry #{$enquiry->id} ({$enquiry->name}).");

        return back()->with('admin_success', 'Internal note saved.');
    }

    public function destroy(Inquiry $enquiry): RedirectResponse
    {
        $name = $enquiry->name;
        $id = $enquiry->id;
        $enquiry->delete();

        ActivityLogger::log('DELETE', 'Enquiries', "Deleted enquiry #{$id} ({$name}).");

        return redirect()->route('admin.enquiries.index')->with('admin_success', 'Enquiry record deleted.');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $rows = Inquiry::query()
            ->with('assignee')
            ->when($request->input('status'), fn ($q, $s) => $q->where('status', $s))
            ->latest()
            ->get();

        ActivityLogger::log('EXPORT', 'Enquiries', 'Exported ' . $rows->count() . ' enquiries to CSV.');

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Date', 'Name', 'Email', 'Phone', 'Company', 'Service', 'Location', 'Status', 'Assigned To', 'Message']);
            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->id,
                    $row->created_at?->format('Y-m-d H:i'),
                    $row->name,
                    $row->email,
                    $row->phone,
                    $row->company,
                    $row->service,
                    $row->location,
                    $row->status,
                    $row->assignee?->name,
                    $row->message,
                ]);
            }
            fclose($out);
        }, 'trysocio-enquiries-' . now()->format('Y-m-d') . '.csv');
    }
}
