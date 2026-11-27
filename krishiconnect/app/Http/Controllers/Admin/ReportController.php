<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\Notification;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', Report::STATUS_OPEN);

        $reports = Report::with(['listing.farmer', 'reporter', 'resolver'])
            ->when($status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.reports.index', compact('reports', 'status'));
    }

    /** Dismiss the report, or take action (suspend listing / deactivate farmer). */
    public function resolve(Request $request, Report $report)
    {
        $data = $request->validate([
            'action' => ['required', 'in:dismiss,suspend_listing,deactivate_user'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data, $report, $request) {
            $listing = $report->listing;

            if ($data['action'] === 'suspend_listing') {
                $listing->update(['status' => Listing::STATUS_SUSPENDED]);
                Notification::notify($listing->farmer, 'listing_suspended',
                    'Your listing "'.$listing->title.'" was suspended after a report.', route('farmer.listings.index'));
            } elseif ($data['action'] === 'deactivate_user') {
                $listing->farmer->update(['is_active' => false]);
                $listing->update(['status' => Listing::STATUS_SUSPENDED]);
            }

            $report->update([
                'status' => $data['action'] === 'dismiss' ? Report::STATUS_DISMISSED : Report::STATUS_ACTION_TAKEN,
                'admin_note' => $data['admin_note'] ?? null,
                'resolved_by' => $request->user()->id,
            ]);
        });

        return back()->with('success', 'Report resolved.');
    }
}
