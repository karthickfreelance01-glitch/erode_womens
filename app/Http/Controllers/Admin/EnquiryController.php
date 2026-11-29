<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
        $query = Enquiry::query();

        if ($q = trim((string) $request->input('q'))) {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('phone', 'like', "%{$q}%")
                  ->orWhere('email', 'like', "%{$q}%")
                  ->orWhere('message', 'like', "%{$q}%");
            });
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($service = $request->input('service')) {
            $query->where('service', $service);
        }
        if ($from = $request->input('from')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        if ($request->input('export') === 'csv') {
            return $this->export($query->latest()->get());
        }

        $enquiries = $query->latest()->paginate(15)->withQueryString();

        $counts = ['all' => Enquiry::count()];
        foreach (array_keys(Enquiry::STATUSES) as $s) {
            $counts[$s] = Enquiry::where('status', $s)->count();
        }

        return view('admin.enquiries.index', compact('enquiries', 'counts'));
    }

    public function show(Enquiry $enquiry)
    {
        if (! $enquiry->read_at) {
            $enquiry->update(['read_at' => now()]);
        }

        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function update(Request $request, Enquiry $enquiry)
    {
        $data = $request->validate([
            'status'     => ['required', Rule::in(array_keys(Enquiry::STATUSES))],
            'admin_note' => 'nullable|string|max:3000',
        ]);

        $enquiry->update($data);

        return back()->with('success', 'Enquiry updated.');
    }

    public function destroy(Enquiry $enquiry)
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted.');
    }

    public function bulk(Request $request)
    {
        $request->validate([
            'ids'    => 'required|array',
            'ids.*'  => 'integer',
            'action' => ['required', Rule::in(['delete', 'read', ...array_keys(Enquiry::STATUSES)])],
        ]);

        $q = Enquiry::whereIn('id', $request->ids);

        match ($request->action) {
            'delete' => $q->delete(),
            'read'   => $q->update(['read_at' => now()]),
            default  => $q->update(['status' => $request->action]),
        };

        return back()->with('success', 'Selected enquiries updated.');
    }

    protected function export($rows)
    {
        $filename = 'enquiries-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel
            fputcsv($out, ['ID', 'Date', 'Name', 'Phone', 'Email', 'Service', 'Enquiry For', 'Message', 'Source', 'Status', 'Note']);
            foreach ($rows as $r) {
                fputcsv($out, [
                    $r->id, $r->created_at->format('d-m-Y H:i'), $r->name, $r->phone, $r->email,
                    $r->service, $r->relationship, $r->message, $r->source,
                    Enquiry::STATUSES[$r->status] ?? $r->status, $r->admin_note,
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
