<?php

namespace App\Http\Controllers;

use App\Services\ProfitService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, ProfitService $profit)
    {
        $user = $request->user();

        return view('dashboard', [
            'plotCount' => $user->plots()->count(),
            'cropCount' => $user->crops()->where('status', 'growing')->count(),
            'profit' => $profit->forUser($user),
            'categories' => $profit->expensesByCategory($user),
            'monthly' => $profit->monthly($user, 6),
            'recentPlots' => $user->plots()->latest()->limit(5)->get(),
        ]);
    }
}
