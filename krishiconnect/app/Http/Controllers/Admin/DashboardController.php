<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use App\Models\PurchaseRequest;
use App\Models\Report;
use App\Models\User;

class DashboardController extends Controller
{
    /** FR-ADM-01 */
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'Users' => User::where('role', '!=', User::ROLE_ADMIN)->count(),
                'Farmers' => User::where('role', User::ROLE_FARMER)->count(),
                'Buyers' => User::where('role', User::ROLE_BUYER)->count(),
                'Active listings' => Listing::active()->count(),
                'Purchase requests' => PurchaseRequest::count(),
                'Open reports' => Report::where('status', Report::STATUS_OPEN)->count(),
            ],
            'reports' => Report::with(['listing', 'reporter'])->where('status', Report::STATUS_OPEN)->latest()->take(5)->get(),
        ]);
    }
}
