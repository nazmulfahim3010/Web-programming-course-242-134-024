<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReportRequest;
use App\Models\Listing;
use App\Models\Report;

class ReportController extends Controller
{
    /** FR-ADM-04: any signed-in user (except the owner) may report a listing. */
    public function store(StoreReportRequest $request, Listing $listing)
    {
        $this->authorize('report', $listing);

        $alreadyReported = Report::where('listing_id', $listing->id)
            ->where('reporter_id', $request->user()->id)
            ->where('status', Report::STATUS_OPEN)->exists();

        if ($alreadyReported) {
            return back()->with('warning', 'You have already reported this listing. An administrator will review it.');
        }

        Report::create($request->validated() + [
            'listing_id' => $listing->id,
            'reporter_id' => $request->user()->id,
            'status' => Report::STATUS_OPEN,
        ]);

        return back()->with('success', 'Thank you. Your report has been submitted for review.');
    }
}
