<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Destination $destination)
    {
        $user = Auth::user();
        if (! $user || ! $user->hasRole('Pelanggan') || $user->hasAnyRole(['Admin', 'Pengelola Wisata'])) {
            abort(403, 'Hanya pelanggan yang dapat memberikan ulasan.');
        }

        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:1000',
        ], [
            'booking_id.required' => 'Pilih transaksi pemesanan yang valid untuk diulas.',
            'rating.required' => 'Rating bintang wajib dipilih.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'comment.required' => 'Komentar ulasan wajib diisi.',
            'comment.min' => 'Ulasan minimal 5 karakter.',
        ]);

        $booking = Booking::where('id', $validated['booking_id'])
            ->where('user_id', $user->id)
            ->where('destination_id', $destination->id)
            ->where('status', 'PAID')
            ->first();

        if (! $booking) {
            return back()->withErrors([
                'review' => 'Ulasan hanya dapat diberikan oleh pelanggan yang memiliki pemesanan lunas/tervalidasi pada destinasi ini.',
            ])->withInput();
        }

        if ($booking->review()->exists()) {
            return back()->withErrors([
                'review' => 'Anda sudah memberikan ulasan untuk pemesanan ' . $booking->booking_code . '.',
            ]);
        }

        Review::create([
            'user_id' => $user->id,
            'destination_id' => $destination->id,
            'booking_id' => $booking->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
            'is_visible' => true,
        ]);

        return redirect()->route('destinations.show', $destination->slug)
            ->with('review_success', 'Terima kasih! Ulasan Anda berhasil ditambahkan.');
    }
}
