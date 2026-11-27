<?php

namespace App\Http\Controllers\Farmer;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\PurchaseRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** FR-FDSH-01..03 */
    public function index(Request $request)
    {
        $user = $request->user();
        $requests = PurchaseRequest::whereHas('listing', fn ($q) => $q->where('user_id', $user->id));

        $stats = [
            'listings' => $user->listings()->count(),
            'active' => $user->listings()->where('status', Listing::STATUS_ACTIVE)->count(),
            'pending' => (clone $requests)->where('status', PurchaseRequest::STATUS_PENDING)->count(),
            'accepted' => (clone $requests)->where('status', PurchaseRequest::STATUS_ACCEPTED)->count(),
        ];

        return view('farmer.dashboard', [
            'stats' => $stats,
            'recentRequests' => (clone $requests)->with(['listing', 'buyer'])->latest()->take(5)->get(),
            'listings' => $user->listings()->with('category')->latest()->take(5)->get(),
        ]);
    }
}
