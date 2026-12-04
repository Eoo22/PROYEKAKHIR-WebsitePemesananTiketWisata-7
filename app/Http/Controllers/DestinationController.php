<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Category;
use App\Models\Province;
use App\Models\City;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $provinces = Province::orderBy('name')->get();
        $cities = collect();

        if ($request->filled('province_id')) {
            $cities = City::where('province_id', $request->province_id)->orderBy('name')->get();
        }

        $query = Destination::with(['category', 'province', 'city', 'primaryImage', 'ticketPackages'])
            ->active();

        // Search & Filter (Modul 3) — case-insensitive on PostgreSQL & MySQL
        if ($request->filled('search')) {
            $search = trim($request->search);
            $likeOp = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';
            $query->where(function ($q) use ($search, $likeOp) {
                $q->where('name', $likeOp, "%{$search}%")
                  ->orWhere('description', $likeOp, "%{$search}%")
                  ->orWhere('address', $likeOp, "%{$search}%")
                  ->orWhereHas('province', function ($pq) use ($search, $likeOp) {
                      $pq->where('name', $likeOp, "%{$search}%");
                  })
                  ->orWhereHas('city', function ($cq) use ($search, $likeOp) {
                      $cq->where('name', $likeOp, "%{$search}%");
                  });
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('province_id')) {
            $query->where('province_id', $request->province_id);
        }

        if ($request->filled('city_id')) {
            $query->where('city_id', $request->city_id);
        }

        // Sorting
        $sort = $request->get('sort', 'latest');
        if ($sort === 'price_asc') {
            $query->orderBy('default_price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('default_price', 'desc');
        } elseif ($sort === 'featured') {
            $query->orderByDesc('is_featured')->latest();
        } else {
            $query->latest();
        }

        $destinations = $query->paginate(9)->withQueryString();

        $totalDestinations = Destination::active()->count();
        $totalProvinces = Province::has('destinations')->count();
        $totalCategories = Category::has('destinations')->count();

        return view('destinations.index', compact(
            'destinations',
            'categories',
            'provinces',
            'cities',
            'totalDestinations',
            'totalProvinces',
            'totalCategories'
        ));
    }

    public function show($slug)
    {
        $destination = Destination::with([
            'category',
            'province',
            'city',
            'images',
            'ticketPackages' => function ($q) {
                $q->where('is_active', true)->orderBy('price', 'asc');
            },
            'reviews' => function ($q) {
                $q->where('is_visible', true)->with('user')->latest();
            }
        ])
        ->where('slug', $slug)
        ->firstOrFail();

        $eligibleReviewBookings = collect();
        $user = Auth::user();
        if ($user && $user->hasRole('Pelanggan') && ! $user->hasAnyRole(['Admin', 'Pengelola Wisata'])) {
            $eligibleReviewBookings = $destination->bookings()
                ->where('user_id', $user->id)
                ->where('status', 'PAID')
                ->whereDoesntHave('review')
                ->latest()
                ->get();
        }

        $relatedDestinations = Destination::with(['primaryImage', 'category', 'city', 'province'])
            ->active()
            ->where('category_id', $destination->category_id)
            ->where('id', '!=', $destination->id)
            ->take(3)
            ->get();

        return view('destinations.show', compact('destination', 'relatedDestinations', 'eligibleReviewBookings'));
    }
}
