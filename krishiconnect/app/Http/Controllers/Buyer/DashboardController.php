<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\PurchaseRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /** FR-BDSH-01..03 */
    public function index(Request $request)
    {
        $user = $request->user();
        $counts = $user->purchaseRequests()
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $stats = [];
        foreach ([PurchaseRequest::STATUS_PENDING, PurchaseRequest::STATUS_ACCEPTED, PurchaseRequest::STATUS_REJECTED, PurchaseRequest::STATUS_COMPLETED, PurchaseRequest::STATUS_CANCELLED] as $status) {
            $stats[$status] = $counts[$status] ?? 0;
        }

        return view('buyer.dashboard', [
            'stats' => $stats,
            'requests' => $user->purchaseRequests()->with(['listing.farmer'])->latest()->take(8)->get(),
            'notifications' => $user->notifications()->take(5)->get(),
        ]);
    }
}
