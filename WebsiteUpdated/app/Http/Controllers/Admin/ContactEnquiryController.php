<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use Illuminate\Http\Request;

class ContactEnquiryController extends Controller
{
    /**
     * Display contact enquiries with search and filter.
     */
    public function index(Request $request)
    {
        $query = ContactEnquiry::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('read') && $request->read !== 'all') {
            $query->where('is_read', $request->read === 'read');
        }

        $enquiries = $query->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $unreadCount = ContactEnquiry::where('is_read', false)->count();
        $totalCount = ContactEnquiry::count();

        return view('admin.enquiries.index', compact('enquiries', 'unreadCount', 'totalCount'));
    }

    /**
     * Export enquiries to downloadable CSV file.
     */
    public function exportCsv()
    {
        $enquiries = ContactEnquiry::orderBy('created_at', 'desc')->get();
        $filename = 'chalkbyte_enquiries_' . date('Y_m_d_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($enquiries) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Status', 'Read', 'Admin Notes', 'Date Submitted']);

            foreach ($enquiries as $enquiry) {
                fputcsv($handle, [
                    $enquiry->id,
                    $enquiry->name,
                    $enquiry->email,
                    $enquiry->phone,
                    $enquiry->subject,
                    $enquiry->message,
                    ucfirst(str_replace('_', ' ', $enquiry->status)),
                    $enquiry->is_read ? 'Yes' : 'No',
                    $enquiry->admin_notes,
                    $enquiry->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * View specific enquiry details.
     */
    public function show(ContactEnquiry $enquiry)
    {
        if (!$enquiry->is_read) {
            $enquiry->is_read = true;
            $enquiry->save();
        }

        return view('admin.enquiries.show', compact('enquiry'));
    }

    /**
     * Update enquiry status and admin notes.
     */
    public function updateStatus(Request $request, ContactEnquiry $enquiry)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,in_progress,resolved',
            'admin_notes' => 'nullable|string|max:2000',
        ]);

        $enquiry->status = $validated['status'];
        if ($request->has('admin_notes')) {
            $enquiry->admin_notes = $validated['admin_notes'];
        }
        $enquiry->save();

        return back()->with('success', 'Enquiry status updated successfully.');
    }

    /**
     * Toggle read/unread flag.
     */
    public function toggleRead(ContactEnquiry $enquiry)
    {
        $enquiry->is_read = !$enquiry->is_read;
        $enquiry->save();

        return back()->with('success', 'Enquiry marked as ' . ($enquiry->is_read ? 'Read' : 'Unread') . '.');
    }

    /**
     * Delete enquiry.
     */
    public function destroy(ContactEnquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')
            ->with('success', 'Enquiry deleted successfully.');
    }
}

