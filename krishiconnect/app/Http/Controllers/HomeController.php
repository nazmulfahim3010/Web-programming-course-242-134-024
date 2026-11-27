<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'categories' => Category::orderBy('name')->get(),
            'recent' => Listing::active()->with(['category', 'primaryImage'])->latest()->take(8)->get(),
        ]);
    }
}
