<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Category;
use App\Models\Province;
use App\Models\City;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('destinations')->get();
        $provinces = Province::orderBy('name')->get();
        
        $featuredDestinations = Destination::with(['category', 'province', 'city', 'primaryImage', 'ticketPackages'])
            ->active()
            ->featured()
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('categories', 'provinces', 'featuredDestinations'));
    }
}
