<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Eticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TourismApiController extends Controller
{
    // GET /api/v1/destinations
    public function destinations(Request $request)
    {
        $destinations = Destination::with(['category', 'province', 'city', 'primaryImage', 'ticketPackages'])
            ->active()
            ->latest()
            ->paginate(10);

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar destinasi berhasil diambil',
            'data' => $destinations,
        ], 200);
    }

    // GET /api/v1/destinations/{slug}
    public function destinationDetail($slug)
    {
        $destination = Destination::with(['category', 'province', 'city', 'images', 'ticketPackages', 'reviews.user'])
            ->where('slug', $slug)
            ->first();

        if (!$destination) {
            return response()->json([
                'status' => 'error',
                'message' => 'Destinasi tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $destination,
        ], 200);
    }

    // POST /api/v1/tickets/validate (Validasi kode tiket oleh Pengelola Wisata / Admin)
    public function validateTicket(Request $request)
    {
        $user = Auth::user();
        if (! $user || ! $user->hasAnyRole(['Admin', 'Pengelola Wisata'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Hanya Admin atau Pengelola Wisata yang berwenang memvalidasi tiket.',
            ], 403);
        }

        $request->validate([
            'ticket_code' => 'required|string',
        ]);

        $ticket = Eticket::with(['booking.destination'])->where('ticket_code', $request->ticket_code)->first();

        if (!$ticket) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tiket tidak valid atau tidak terdaftar di sistem!',
            ], 404);
        }

        if ($ticket->status === 'USED') {
            return response()->json([
                'status' => 'error',
                'message' => 'PERINGATAN: Tiket ini sudah pernah digunakan pada ' . $ticket->validated_at->format('d M Y H:i'),
                'data' => $ticket,
            ], 400);
        }

        if ($ticket->status === 'CANCELLED') {
            return response()->json([
                'status' => 'error',
                'message' => 'Tiket ini telah dibatalkan.',
            ], 400);
        }

        // Tandai tiket sebagai USED
        $ticket->update([
            'status' => 'USED',
            'validated_at' => now(),
            'validated_by' => Auth::id(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'VALID! Tiket berhasil diverifikasi untuk masuk.',
            'data' => [
                'ticket_code' => $ticket->ticket_code,
                'visitor_name' => $ticket->visitor_name,
                'destination' => $ticket->booking->destination->name,
                'visit_date' => $ticket->booking->visit_date,
                'validated_at' => $ticket->validated_at,
            ],
        ], 200);
    }
}
