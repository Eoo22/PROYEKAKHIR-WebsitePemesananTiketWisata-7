<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\BookingPassenger;
use App\Models\DailyQuota;
use App\Models\Destination;
use App\Models\Eticket;
use App\Models\Payment;
use App\Models\TicketPackage;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    public const MAX_TICKETS_PER_TRANSACTION = 5;
    public const PAYMENT_TIMEOUT_MINUTES = 3;

    private function ensureCustomerOnly(): void
    {
        $user = Auth::user();
        if (! $user || ! $user->hasRole('Pelanggan') || $user->hasAnyRole(['Admin', 'Pengelola Wisata'])) {
            abort(403, 'Hanya akun Pelanggan yang diperbolehkan mengakses pemesanan tiket.');
        }
    }

    private function expireIfNeeded(Booking $booking): Booking
    {
        // Timer hanya berjalan sebelum bukti bayar diunggah (PENDING) atau saat menunggu unggah ulang (REJECTED).
        // Status WAITING_VERIFICATION dan PAID tidak pernah dibatalkan otomatis.
        if (
            in_array($booking->status, ['PENDING', 'REJECTED'], true)
            && $booking->payment_deadline
            && now()->greaterThan($booking->payment_deadline)
        ) {
            $booking->update(['status' => 'EXPIRED']);
            $booking->refresh();
        }

        return $booking;
    }

    public function store(Request $request)
    {
        $this->ensureCustomerOnly();

        $validated = $request->validate([
            'destination_id' => 'required|exists:destinations,id',
            'ticket_package_id' => 'required|exists:ticket_packages,id',
            'visit_date' => 'required|date|after_or_equal:today',
            'quantity' => 'required|integer|min:1|max:' . self::MAX_TICKETS_PER_TRANSACTION,
            'passengers' => 'required|array|size:' . (int) $request->input('quantity', 1),
            'passengers.*.full_name' => 'required|string|max:255',
            'passengers.*.phone' => 'required|string|min:8|max:20',
            'passengers.*.email' => 'required|email|max:255',
            'passengers.*.nik' => 'required|digits:16',
        ], [
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh menggunakan tanggal yang sudah lewat.',
            'quantity.max' => 'Maksimal pemesanan per transaksi adalah ' . self::MAX_TICKETS_PER_TRANSACTION . ' tiket.',
            'passengers.required' => 'Data lengkap setiap penumpang wajib diisi.',
            'passengers.size' => 'Jumlah data penumpang harus sama dengan jumlah tiket yang dipesan.',
            'passengers.*.full_name.required' => 'Nama lengkap penumpang wajib diisi.',
            'passengers.*.phone.required' => 'Nomor HP penumpang wajib diisi.',
            'passengers.*.phone.min' => 'Nomor HP penumpang minimal 8 karakter.',
            'passengers.*.email.required' => 'Email penumpang wajib diisi.',
            'passengers.*.email.email' => 'Format email penumpang tidak valid.',
            'passengers.*.nik.required' => 'NIK penumpang wajib diisi.',
            'passengers.*.nik.digits' => 'NIK penumpang harus terdiri dari tepat 16 digit angka.',
        ]);

        if (Carbon::parse($validated['visit_date'])->startOfDay()->lt(now()->startOfDay())) {
            return back()->withErrors(['visit_date' => 'Tanggal kunjungan sudah lewat.'])->withInput();
        }

        $user = Auth::user();
        $destination = Destination::findOrFail($validated['destination_id']);

        if (! $destination->isOpen()) {
            return back()->withErrors([
                'visit_date' => 'Destinasi sedang tutup sementara oleh pengelola dan tidak menerima pemesanan untuk saat ini.',
            ])->withInput();
        }

        $package = TicketPackage::where('id', $validated['ticket_package_id'])
            ->where('destination_id', $destination->id)
            ->where('is_active', true)
            ->firstOrFail();

        try {
            $booking = DB::transaction(function () use ($user, $destination, $package, $validated) {
                DailyQuota::firstOrCreate(
                    ['destination_id' => $destination->id, 'visit_date' => $validated['visit_date']],
                    ['total_quota' => $destination->default_quota, 'booked_quota' => 0]
                );

                $dailyQuota = DailyQuota::where('destination_id', $destination->id)
                    ->where('visit_date', $validated['visit_date'])
                    ->lockForUpdate()
                    ->firstOrFail();

                if (($dailyQuota->booked_quota + $validated['quantity']) > $dailyQuota->total_quota) {
                    throw new \RuntimeException("Maaf, kuota tiket untuk tanggal {$validated['visit_date']} tidak mencukupi (Tersisa: {$dailyQuota->remaining_quota}).");
                }

                $subtotal = $package->price * $validated['quantity'];
                $serviceFee = 3000;
                $totalAmount = $subtotal + $serviceFee;
                $bookingCode = 'TRVL-' . date('Ymd') . '-' . strtoupper(Str::random(5));

                $booking = Booking::create([
                    'booking_code' => $bookingCode,
                    'user_id' => $user->id,
                    'destination_id' => $destination->id,
                    'visit_date' => $validated['visit_date'],
                    'subtotal' => $subtotal,
                    'service_fee' => $serviceFee,
                    'total_amount' => $totalAmount,
                    'customer_name' => $user->name,
                    'customer_email' => $user->email,
                    'customer_phone' => $user->phone ?: ($validated['passengers'][0]['phone'] ?? '-'),
                    'status' => 'PENDING',
                    'payment_deadline' => now()->addMinutes(self::PAYMENT_TIMEOUT_MINUTES),
                ]);

                BookingDetail::create([
                    'booking_id' => $booking->id,
                    'ticket_package_id' => $package->id,
                    'quantity' => $validated['quantity'],
                    'unit_price' => $package->price,
                    'subtotal' => $subtotal,
                ]);

                foreach (array_values($validated['passengers']) as $idx => $p) {
                    BookingPassenger::create([
                        'booking_id' => $booking->id,
                        'ticket_number' => $idx + 1,
                        'full_name' => $p['full_name'],
                        'phone' => $p['phone'],
                        'email' => $p['email'],
                        'nik' => $p['nik'],
                    ]);
                }

                return $booking;
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['visit_date' => $e->getMessage()])->withInput();
        }

        return redirect()->route('bookings.payment', $booking->booking_code);
    }

    public function payment($bookingCode)
    {
        $this->ensureCustomerOnly();

        $booking = Booking::with(['destination', 'details.ticketPackage', 'payment', 'passengers'])
            ->where('booking_code', $bookingCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $booking = $this->expireIfNeeded($booking);

        return view('bookings.payment', compact('booking'));
    }

    public function submitPaymentProof(Request $request, $bookingCode)
    {
        $this->ensureCustomerOnly();

        $booking = Booking::where('booking_code', $bookingCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $booking = $this->expireIfNeeded($booking);

        if (in_array($booking->status, ['EXPIRED', 'CANCELLED'], true)) {
            return redirect()->route('bookings.payment', $booking->booking_code)
                ->withErrors(['payment_proof' => 'Batas waktu pembayaran 3 menit telah habis. Pemesanan sudah kedaluwarsa.']);
        }

        if ($booking->status === 'PAID') {
            return redirect()->route('bookings.eticket', $booking->booking_code);
        }

        if ($booking->status === 'WAITING_VERIFICATION') {
            return redirect()->route('bookings.payment', $booking->booking_code)
                ->with('info', 'Bukti pembayaran Anda sedang menunggu verifikasi.');
        }

        $request->validate([
            'payment_method' => 'required|in:BCA,Mandiri,BRI,BNI,QRIS,SALDO',
            'payment_proof' => 'required_unless:payment_method,SALDO|file|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:4096',
        ], [
            'payment_method.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
            'payment_proof.required_unless' => 'Bukti pembayaran wajib diunggah untuk metode transfer/QRIS.',
            'payment_proof.mimes' => 'Bukti pembayaran harus berupa file gambar (JPG, JPEG, PNG, atau WEBP).',
            'payment_proof.mimetypes' => 'Format file ditolak. Hanya file gambar JPG, PNG, atau WEBP yang diperbolehkan.',
            'payment_proof.max' => 'Ukuran file maksimal 4 MB.',
        ]);

        if ($request->payment_method === 'SALDO') {
            try {
                DB::transaction(function () use ($booking) {
                    $lockedBooking = Booking::with(['details', 'destination', 'payment', 'passengers'])
                        ->where('id', $booking->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($lockedBooking->status === 'PAID') {
                        return;
                    }

                    $lockedUser = User::where('id', Auth::id())->lockForUpdate()->firstOrFail();
                    if ((float) $lockedUser->balance < (float) $lockedBooking->total_amount) {
                        throw new \RuntimeException('Saldo Anda (Rp ' . number_format($lockedUser->balance, 0, ',', '.') . ') tidak mencukupi untuk total tagihan Rp ' . number_format($lockedBooking->total_amount, 0, ',', '.') . '.');
                    }

                    $lockedUser->decrement('balance', $lockedBooking->total_amount);

                    Payment::updateOrCreate(
                        ['booking_id' => $lockedBooking->id],
                        [
                            'transaction_id' => 'PAY-SLD-' . strtoupper(Str::random(8)),
                            'payment_type' => 'saldo',
                            'payment_proof' => null,
                            'gross_amount' => $lockedBooking->total_amount,
                            'transaction_status' => 'settlement',
                            'settlement_time' => now(),
                            'refund_amount' => null,
                            'refunded_at' => null,
                        ]
                    );

                    $this->settleBookingAndIssueTickets($lockedBooking, 'SALDO');
                });
            } catch (\RuntimeException $e) {
                return back()->withErrors(['payment_method' => $e->getMessage()]);
            }

            return redirect()->route('bookings.eticket', $booking->booking_code)
                ->with('success', 'Pembayaran dengan Saldo Travelinsa berhasil! E-Ticket Anda sudah aktif.');
        }

        $file = $request->file('payment_proof');
        if (! $file || ! $file->isValid()) {
            return back()->withErrors(['payment_proof' => 'File bukti pembayaran gagal diproses. Pastikan ukuran gambar tidak terlalu besar (maks. 2–4 MB).']);
        }

        $isServerless = (bool) (isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']) || getenv('VERCEL'));
        $uploadDir = public_path('uploads/payment_proofs');

        if (! $isServerless && (is_dir($uploadDir) || is_writable(public_path('uploads')) || is_writable(public_path()))) {
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = $booking->booking_code . '-' . time() . '.' . $ext;
            $file->move($uploadDir, $filename);
            $proofPath = 'uploads/payment_proofs/' . $filename;
        } else {
            // Vercel serverless bersifat read-only pada public/: simpan sebagai data URI terkompresi di database
            $rawBytes = @file_get_contents($file->getRealPath());
            if ($rawBytes === false) {
                return back()->withErrors(['payment_proof' => 'Gagal membaca file bukti pembayaran.']);
            }

            $mime = $file->getMimeType() ?: 'image/jpeg';
            $binary = $rawBytes;

            if (function_exists('imagecreatefromstring') && function_exists('imagejpeg')) {
                $img = @imagecreatefromstring($rawBytes);
                if ($img !== false) {
                    $w = imagesx($img);
                    $h = imagesy($img);
                    $maxW = 1000;
                    if ($w > $maxW) {
                        $newH = (int) round($h * ($maxW / $w));
                        $resized = imagecreatetruecolor($maxW, $newH);
                        imagecopyresampled($resized, $img, 0, 0, 0, 0, $maxW, $newH, $w, $h);
                        imagedestroy($img);
                        $img = $resized;
                    }
                    ob_start();
                    imagejpeg($img, null, 75);
                    $compressed = ob_get_clean();
                    imagedestroy($img);
                    if ($compressed !== false && strlen($compressed) > 0) {
                        $binary = $compressed;
                        $mime = 'image/jpeg';
                    }
                }
            }

            $proofPath = 'data:' . $mime . ';base64,' . base64_encode($binary);
        }

        DB::transaction(function () use ($booking, $request, $proofPath) {
            // Hentikan timer otomatis (payment_deadline = null) setelah bukti diunggah
            $booking->update([
                'status' => 'WAITING_VERIFICATION',
                'payment_method' => $request->payment_method,
                'payment_proof' => $proofPath,
                'payment_deadline' => null,
                'rejection_reason' => null,
                'refund_amount' => null,
                'refunded_at' => null,
            ]);

            Payment::updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'transaction_id' => 'PAY-MAN-' . strtoupper(Str::random(8)),
                    'payment_type' => strtolower($request->payment_method),
                    'payment_proof' => $proofPath,
                    'gross_amount' => $booking->total_amount,
                    'transaction_status' => 'waiting_verification',
                    'refund_amount' => null,
                    'refunded_at' => null,
                ]
            );
        });

        return redirect()->route('bookings.payment', $booking->booking_code)
            ->with('success', 'Bukti pembayaran berhasil diunggah. Timer otomatis dihentikan dan status kini Menunggu Verifikasi.');
    }

    private function settleBookingAndIssueTickets(Booking $lockedBooking, ?string $paymentMethodOverride = null): void
    {
        $totalQty = (int) $lockedBooking->details->sum('quantity');

        DailyQuota::firstOrCreate(
            ['destination_id' => $lockedBooking->destination_id, 'visit_date' => $lockedBooking->visit_date],
            ['total_quota' => $lockedBooking->destination->default_quota, 'booked_quota' => 0]
        );

        $quota = DailyQuota::where('destination_id', $lockedBooking->destination_id)
            ->where('visit_date', $lockedBooking->visit_date)
            ->lockForUpdate()
            ->firstOrFail();

        if (($quota->booked_quota + $totalQty) > $quota->total_quota) {
            throw new \RuntimeException("Overbooking dicegah: kuota tanggal {$lockedBooking->visit_date->format('d/m/Y')} tersisa {$quota->remaining_quota} tiket (dibutuhkan {$totalQty}).");
        }

        $quota->increment('booked_quota', $totalQty);

        $updateData = [
            'status' => 'PAID',
            'payment_deadline' => null,
            'rejection_reason' => null,
            'refund_amount' => null,
            'refunded_at' => null,
        ];
        if ($paymentMethodOverride) {
            $updateData['payment_method'] = $paymentMethodOverride;
        }
        $lockedBooking->update($updateData);

        if ($lockedBooking->payment) {
            $lockedBooking->payment->update([
                'transaction_status' => 'settlement',
                'settlement_time' => now(),
                'refund_amount' => null,
                'refunded_at' => null,
            ]);
        }

        if ($lockedBooking->etickets()->count() === 0) {
            $passengers = $lockedBooking->passengers->values();
            for ($i = 1; $i <= $totalQty; $i++) {
                $passenger = $passengers->get($i - 1);
                $eticket = Eticket::create([
                    'booking_id' => $lockedBooking->id,
                    'ticket_code' => 'TKT-' . date('ymd') . '-' . strtoupper(Str::random(6)),
                    'qr_code_path' => null,
                    'visitor_name' => $passenger?->full_name ?? "Tiket #{$i} - {$lockedBooking->customer_name}",
                    'visitor_identity' => $passenger?->masked_nik,
                    'status' => 'VALID',
                ]);

                if ($passenger) {
                    $passenger->update(['eticket_id' => $eticket->id]);
                }
            }
        }
    }

    public function verifyPayment($bookingCode)
    {
        $user = Auth::user();
        if (! $user || ! $user->hasAnyRole(['Admin', 'Pengelola Wisata'])) {
            abort(403);
        }

        $booking = Booking::with(['details', 'destination', 'payment', 'etickets', 'passengers'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        if (! $user->hasRole('Admin') && $booking->destination->user_id !== $user->id) {
            abort(403, 'Anda tidak berwenang memverifikasi pemesanan destinasi ini.');
        }

        try {
            $result = DB::transaction(function () use ($booking) {
                $lockedBooking = Booking::with(['details', 'destination', 'payment', 'passengers'])
                    ->where('id', $booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedBooking->status === 'PAID') {
                    return 'already_paid';
                }

                if ($lockedBooking->status !== 'WAITING_VERIFICATION' || ! $lockedBooking->payment_proof) {
                    throw new \RuntimeException("Pemesanan {$lockedBooking->booking_code} tidak berada dalam status Menunggu Verifikasi.");
                }

                $this->settleBookingAndIssueTickets($lockedBooking);

                return 'verified';
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        if ($result === 'already_paid') {
            return back()->with('info', "Pemesanan {$booking->booking_code} sudah berstatus PAID.");
        }

        return back()->with('success', "Pembayaran {$booking->booking_code} disetujui! E-Ticket berhasil diterbitkan.");
    }

    public function rejectPayment(Request $request, $bookingCode)
    {
        $user = Auth::user();
        if (! $user || ! $user->hasAnyRole(['Admin', 'Pengelola Wisata'])) {
            abort(403);
        }

        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:5|max:500',
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi agar pelanggan dapat memperbaikinya.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $booking = Booking::with(['destination', 'payment'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        if (! $user->hasRole('Admin') && $booking->destination->user_id !== $user->id) {
            abort(403, 'Anda tidak berwenang menolak pembayaran destinasi ini.');
        }

        try {
            $refundAmount = DB::transaction(function () use ($booking, $validated) {
                $lockedBooking = Booking::with('payment')
                    ->where('id', $booking->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedBooking->status !== 'WAITING_VERIFICATION') {
                    throw new \RuntimeException('Hanya pemesanan berstatus WAITING_VERIFICATION yang dapat ditolak.');
                }

                // Karena pembayaran tidak disetujui: kembalikan saldo pelanggan secara otomatis,
                // sementara pendapatan (hanya PAID) & kuota/tiket (hanya PAID) tetap tidak berubah.
                $customer = User::where('id', $lockedBooking->user_id)->lockForUpdate()->firstOrFail();
                $amountToRefund = (float) $lockedBooking->total_amount;

                if (! $lockedBooking->refunded_at) {
                    $customer->increment('balance', $amountToRefund);
                }

                $now = now();
                $lockedBooking->update([
                    'status' => 'REJECTED',
                    'rejection_reason' => $validated['rejection_reason'],
                    'rejected_at' => $now,
                    'refund_amount' => $amountToRefund,
                    'refunded_at' => $lockedBooking->refunded_at ?? $now,
                    'payment_deadline' => $now->copy()->addMinutes(self::PAYMENT_TIMEOUT_MINUTES),
                ]);

                if ($lockedBooking->payment) {
                    $lockedBooking->payment->update([
                        'transaction_status' => 'rejected_refunded',
                        'refund_amount' => $amountToRefund,
                        'refunded_at' => $lockedBooking->payment->refunded_at ?? $now,
                    ]);
                }

                return $amountToRefund;
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Pembayaran {$booking->booking_code} ditolak. Saldo pelanggan sebesar Rp " . number_format($refundAmount, 0, ',', '.') . " otomatis dikembalikan, dan pendapatan serta tiket terjual tidak berubah.");
    }

    public function eticket($bookingCode)
    {
        $this->ensureCustomerOnly();

        $booking = Booking::with(['destination', 'details.ticketPackage', 'etickets.passenger', 'payment'])
            ->where('booking_code', $bookingCode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $booking = $this->expireIfNeeded($booking);

        if ($booking->status !== 'PAID') {
            return redirect()->route('bookings.payment', $bookingCode)
                ->with('warning', 'Tiket hanya dapat diakses setelah pembayaran diverifikasi (PAID).');
        }

        return view('bookings.eticket', compact('booking'));
    }

    public function myBookings()
    {
        $this->ensureCustomerOnly();

        // Hanya auto-expire status PENDING / REJECTED yang melewati payment_deadline (bukan WAITING_VERIFICATION)
        Booking::where('user_id', Auth::id())
            ->whereIn('status', ['PENDING', 'REJECTED'])
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<', now())
            ->update(['status' => 'EXPIRED']);

        $bookings = Booking::with(['destination.primaryImage', 'details.ticketPackage', 'etickets', 'passengers'])
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function proofImage($bookingCode)
    {
        $user = Auth::user();
        $booking = Booking::with('destination')->where('booking_code', $bookingCode)->firstOrFail();

        $allowed = $user && (
            $user->hasRole('Admin')
            || $booking->user_id === $user->id
            || ($user->hasRole('Pengelola Wisata') && $booking->destination?->user_id === $user->id)
        );

        if (! $allowed) {
            abort(403);
        }

        $proof = $booking->payment_proof;
        if (! $proof) {
            abort(404);
        }

        if (preg_match('/^data:(image\/[a-zA-Z0-9.+-]+);base64,(.+)$/s', $proof, $matches)) {
            $binary = base64_decode($matches[2], true);
            if ($binary === false) {
                abort(404);
            }

            return response($binary, 200, [
                'Content-Type' => $matches[1],
                'Cache-Control' => 'private, max-age=3600',
            ]);
        }

        $localPath = public_path($proof);
        if (is_file($localPath)) {
            return response()->file($localPath);
        }

        abort(404);
    }
}
