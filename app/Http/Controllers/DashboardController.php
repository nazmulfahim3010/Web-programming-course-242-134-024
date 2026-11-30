<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = $request->user();

        return view('dashboard', [
            'plotCount' => $user->plots()->count(),
            'recentPlots' => $user->plots()->latest()->limit(5)->get(),
        ]);
    }
}
