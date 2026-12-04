<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\City;
use App\Models\DailyQuota;
use App\Models\Destination;
use App\Models\DestinationImage;
use App\Models\Province;
use App\Models\TicketPackage;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PengelolaDestinationController extends Controller
{
    private function ensureDestinationAuthority(?Destination $destination = null): void
    {
        $user = Auth::user();
        if (! $user || ! $user->hasAnyRole(['Admin', 'Pengelola Wisata'])) {
            abort(403, 'Anda tidak memiliki akses ke manajemen destinasi.');
        }

        if ($destination && ! $user->hasRole('Admin') && $destination->user_id !== $user->id) {
            abort(403, 'Anda hanya berwenang mengelola destinasi milik Anda.');
        }
    }

    private function redirectTarget(): string
    {
        return Auth::user()?->hasRole('Admin') ? 'admin.dashboard' : 'pengelola.dashboard';
    }

    public function create()
    {
        $this->ensureDestinationAuthority();

        $categories = Category::all();
        $provinces = Province::orderBy('name')->get();
        $cities = City::orderBy('name')->get();

        return view('dashboard.destinations.create', compact('categories', 'provinces', 'cities'));
    }

    public function store(Request $request)
    {
        $this->ensureDestinationAuthority();

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'province_id' => 'required|exists:provinces,id',
            'city_id' => 'required|exists:cities,id',
            'description' => 'required|string',
            'address' => 'required|string',
            'opening_hours' => 'required|string',
            'default_price' => 'required|numeric|min:0',
            'default_quota' => 'required|integer|min:1',
            'operational_cost' => 'nullable|numeric|min:0',
            'operational_status' => 'nullable|in:buka,tutup_sementara',
            'closed_note' => 'nullable|string|max:255',
            'image_url' => 'required|url',
            'package_name' => 'required|string|max:255',
            'package_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $user = Auth::user();
            // Jika Admin menambah destinasi, hubungkan ke akun Pengelola aktif (jika ada) agar sinkron
            $ownerId = $user->id;
            if ($user->hasRole('Admin')) {
                $activePengelola = User::where('is_pengelola_active', true)->first();
                if ($activePengelola) {
                    $ownerId = $activePengelola->id;
                }
            }

            $slug = Str::slug($request->name) . '-' . Str::random(4);

            $destination = Destination::create([
                'user_id' => $ownerId,
                'category_id' => $request->category_id,
                'province_id' => $request->province_id,
                'city_id' => $request->city_id,
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'address' => $request->address,
                'opening_hours' => $request->opening_hours,
                'default_price' => $request->default_price,
                'default_quota' => $request->default_quota,
                'operational_cost' => $request->filled('operational_cost') ? $request->operational_cost : null,
                'is_featured' => $request->has('is_featured'),
                'is_active' => true,
                'operational_status' => $request->input('operational_status', 'buka'),
                'closed_note' => $request->input('operational_status', 'buka') === 'tutup_sementara' ? $request->closed_note : null,
            ]);

            DestinationImage::create([
                'destination_id' => $destination->id,
                'image_path' => $request->image_url,
                'caption' => $destination->name,
                'is_primary' => true,
            ]);

            TicketPackage::create([
                'destination_id' => $destination->id,
                'name' => $request->package_name,
                'price' => $request->package_price,
                'description' => 'Tiket masuk reguler ke ' . $destination->name,
                'is_active' => true,
            ]);

            for ($i = 0; $i < 14; $i++) {
                DailyQuota::create([
                    'destination_id' => $destination->id,
                    'visit_date' => now()->addDays($i)->format('Y-m-d'),
                    'total_quota' => $destination->default_quota,
                    'booked_quota' => 0,
                ]);
            }
        });

        return redirect()->route($this->redirectTarget())
            ->with('success', 'Destinasi wisata baru berhasil ditambahkan!');
    }

    public function edit(Destination $destination)
    {
        $this->ensureDestinationAuthority($destination);
        $destination->load(['primaryImage', 'ticketPackages']);

        $categories = Category::all();
        $provinces = Province::orderBy('name')->get();
        $cities = City::orderBy('name')->get();

        return view('dashboard.destinations.edit', compact('destination', 'categories', 'provinces', 'cities'));
    }

    public function update(Request $request, Destination $destination)
    {
        $this->ensureDestinationAuthority($destination);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'province_id' => 'required|exists:provinces,id',
            'city_id' => 'required|exists:cities,id',
            'description' => 'required|string',
            'address' => 'required|string',
            'opening_hours' => 'required|string',
            'default_price' => 'required|numeric|min:0',
            'default_quota' => 'required|integer|min:1',
            'operational_cost' => 'nullable|numeric|min:0',
            'operational_status' => 'required|in:buka,tutup_sementara',
            'closed_note' => 'nullable|string|max:255',
            'image_url' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($request, $destination) {
            $destination->update([
                'category_id' => $request->category_id,
                'province_id' => $request->province_id,
                'city_id' => $request->city_id,
                'name' => $request->name,
                'description' => $request->description,
                'address' => $request->address,
                'opening_hours' => $request->opening_hours,
                'default_price' => $request->default_price,
                'default_quota' => $request->default_quota,
                'operational_cost' => $request->filled('operational_cost') ? $request->operational_cost : null,
                'is_featured' => $request->has('is_featured'),
                'operational_status' => $request->operational_status,
                'closed_note' => $request->operational_status === 'tutup_sementara' ? $request->closed_note : null,
            ]);

            if ($request->filled('image_url')) {
                $primary = $destination->primaryImage()->first();
                if ($primary) {
                    $primary->update(['image_path' => $request->image_url, 'caption' => $destination->name]);
                } else {
                    DestinationImage::create([
                        'destination_id' => $destination->id,
                        'image_path' => $request->image_url,
                        'caption' => $destination->name,
                        'is_primary' => true,
                    ]);
                }
            }
        });

        return redirect()->route($this->redirectTarget())
            ->with('success', "Data destinasi {$destination->name} berhasil diperbarui.");
    }

    public function destroy(Destination $destination)
    {
        $this->ensureDestinationAuthority($destination);
        $name = $destination->name;
        $destination->delete();

        return redirect()->route($this->redirectTarget())
            ->with('success', "Destinasi {$name} berhasil dihapus.");
    }

    public function toggleStatus(Request $request, Destination $destination)
    {
        $this->ensureDestinationAuthority($destination);

        $request->validate([
            'operational_status' => 'nullable|in:buka,tutup_sementara',
            'closed_note' => 'nullable|string|max:255',
        ]);

        $newStatus = $request->input('operational_status')
            ?: ($destination->operational_status === 'buka' ? 'tutup_sementara' : 'buka');

        $destination->update([
            'operational_status' => $newStatus,
            'closed_note' => $newStatus === 'tutup_sementara'
                ? ($request->input('closed_note') ?: 'Tutup sementara oleh pengelola.')
                : null,
        ]);

        $label = $newStatus === 'buka' ? 'BUKA (aktif menerima pemesanan)' : 'TUTUP SEMENTARA (pemesanan dinonaktifkan)';

        return back()->with('success', "Status {$destination->name} berhasil diubah menjadi: {$label}.");
    }
}
