<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Destination;
use App\Models\Review;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private function expireOverdueBookings(): void
    {
        // Hanya batalkan otomatis status PENDING / REJECTED; JANGAN pernah auto-cancel WAITING_VERIFICATION
        Booking::whereIn('status', ['PENDING', 'REJECTED'])
            ->whereNotNull('payment_deadline')
            ->where('payment_deadline', '<', now())
            ->update(['status' => 'EXPIRED']);
    }

    public function admin(Request $request)
    {
        $this->expireOverdueBookings();

        $filterDate = $request->input('date');
        $filterMonth = $request->filled('month') ? (int) $request->input('month') : null;
        $filterYear = $request->filled('year') ? (int) $request->input('year') : null;
        $filterDestinationId = $request->filled('destination_id') ? (int) $request->input('destination_id') : null;

        $applyBookingFilters = function ($query) use ($filterDate, $filterMonth, $filterYear, $filterDestinationId) {
            if ($filterDestinationId) {
                $query->where('destination_id', $filterDestinationId);
            }
            if ($filterDate) {
                $query->whereDate('created_at', $filterDate);
            } else {
                if ($filterMonth) {
                    $query->whereMonth('created_at', $filterMonth);
                }
                if ($filterYear) {
                    $query->whereYear('created_at', $filterYear);
                }
            }

            return $query;
        };

        $paidBookings = $applyBookingFilters(
            Booking::with(['details', 'destination'])->where('status', 'PAID')
        )->get();

        $allFilteredBookings = $applyBookingFilters(Booking::query())->get();

        // 1. Pendapatan hanya dari transaksi PAID (lunas / tervalidasi)
        $totalRevenue = (float) $paidBookings->sum('total_amount');
        $ticketsSold = (int) $paidBookings->sum(fn ($b) => $b->details->sum('quantity'));
        $paidTransactionsCount = $paidBookings->count();
        $pendingPaymentCount = $allFilteredBookings->whereIn('status', ['PENDING', 'WAITING_VERIFICATION', 'REJECTED'])->count();

        // 2. Keuntungan: pendapatan - biaya operasional tercatat (jika belum ada biaya operasional -> belum dapat dihitung)
        $costQuery = Destination::whereNotNull('operational_cost');
        if ($filterDestinationId) {
            $costQuery->where('id', $filterDestinationId);
        }
        $hasRecordedOperationalCost = $costQuery->exists();
        $recordedOperationalCost = $hasRecordedOperationalCost ? (float) $costQuery->sum('operational_cost') : null;
        $totalProfit = $hasRecordedOperationalCost ? ($totalRevenue - $recordedOperationalCost) : null;

        // 3. Perbandingan & rincian antar destinasi (strictly from PAID transactions)
        $destinations = Destination::with(['category', 'primaryImage', 'province'])
            ->orderBy('name')
            ->get();

        $paidByDestination = $paidBookings->groupBy('destination_id');
        $destinationBreakdown = $destinations
            ->when($filterDestinationId, fn ($col) => $col->where('id', $filterDestinationId))
            ->map(function ($dest) use ($paidByDestination) {
                $destBookings = $paidByDestination->get($dest->id, collect());
                $sold = (int) $destBookings->sum(fn ($b) => $b->details->sum('quantity'));
                $revenue = (float) $destBookings->sum('total_amount');

                return [
                    'id' => $dest->id,
                    'name' => $dest->name,
                    'slug' => $dest->slug,
                    'operational_status' => $dest->operational_status ?? 'buka',
                    'tickets_sold' => $sold,
                    'paid_count' => $destBookings->count(),
                    'revenue' => $revenue,
                ];
            })
            ->sortByDesc('revenue')
            ->values();

        $mostPopularDestination = $destinationBreakdown->where('tickets_sold', '>', 0)->sortByDesc('tickets_sold')->first();
        $highestRevenueDestination = $destinationBreakdown->where('revenue', '>', 0)->sortByDesc('revenue')->first();

        // 4. Data grafik harian / bulanan / tahunan dari transaksi PAID
        $chartYear = $filterYear ?: (int) date('Y');
        $chartMonth = $filterMonth ?: (int) date('m');

        $dailyRows = [];
        $daysInMonth = Carbon::createFromDate($chartYear, $chartMonth, 1)->daysInMonth;
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateStr = sprintf('%04d-%02d-%02d', $chartYear, $chartMonth, $d);
            $dayBookings = $paidBookings->filter(fn ($b) => $b->created_at->format('Y-m-d') === $dateStr);
            $dailyRows[] = [
                'label' => sprintf('%02d/%02d', $d, $chartMonth),
                'revenue' => (float) $dayBookings->sum('total_amount'),
                'tickets' => (int) $dayBookings->sum(fn ($b) => $b->details->sum('quantity')),
            ];
        }

        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $monthlyRows = [];
        for ($m = 1; $m <= 12; $m++) {
            $mBookings = $paidBookings->filter(fn ($b) => (int) $b->created_at->format('Y') === $chartYear && (int) $b->created_at->format('m') === $m);
            $monthlyRows[] = [
                'label' => $monthNames[$m - 1] . ' ' . $chartYear,
                'revenue' => (float) $mBookings->sum('total_amount'),
                'tickets' => (int) $mBookings->sum(fn ($b) => $b->details->sum('quantity')),
            ];
        }

        $years = $paidBookings->map(fn ($b) => (int) $b->created_at->format('Y'))->unique()->sort()->values();
        if ($years->isEmpty()) {
            $years = collect([$chartYear]);
        }
        $yearlyRows = $years->map(function ($y) use ($paidBookings) {
            $yBookings = $paidBookings->filter(fn ($b) => (int) $b->created_at->format('Y') === $y);

            return [
                'label' => (string) $y,
                'revenue' => (float) $yBookings->sum('total_amount'),
                'tickets' => (int) $yBookings->sum(fn ($b) => $b->details->sum('quantity')),
            ];
        })->values()->all();

        $chartData = [
            'daily' => $dailyRows,
            'monthly' => $monthlyRows,
            'yearly' => $yearlyRows,
        ];

        $totalUsers = User::count();
        $totalDestinations = $destinations->count();
        $totalBookings = Booking::count();

        $pendingVerifications = Booking::with(['destination', 'user', 'details.ticketPackage', 'passengers'])
            ->where('status', 'WAITING_VERIFICATION')
            ->latest()
            ->get();

        $recentBookings = $applyBookingFilters(
            Booking::with(['destination', 'user', 'details', 'passengers'])
        )->latest()->take(20)->get();

        $allReviews = Review::with(['user', 'destination', 'booking'])
            ->latest()
            ->take(20)
            ->get();

        $activePengelola = User::where('is_pengelola_active', true)->first();
        $pengelolaHistory = User::role('Pengelola Wisata')->orderByDesc('is_pengelola_active')->orderBy('id')->get();

        $availableYears = Booking::selectRaw('EXTRACT(YEAR FROM created_at)::int as y')
            ->distinct()
            ->orderByDesc('y')
            ->pluck('y')
            ->filter()
            ->values();
        if ($availableYears->isEmpty()) {
            $availableYears = collect([(int) date('Y')]);
        }

        return view('dashboard.admin', compact(
            'totalUsers',
            'totalDestinations',
            'totalBookings',
            'totalRevenue',
            'recordedOperationalCost',
            'hasRecordedOperationalCost',
            'totalProfit',
            'ticketsSold',
            'paidTransactionsCount',
            'pendingPaymentCount',
            'mostPopularDestination',
            'highestRevenueDestination',
            'destinationBreakdown',
            'chartData',
            'destinations',
            'pendingVerifications',
            'recentBookings',
            'allReviews',
            'activePengelola',
            'pengelolaHistory',
            'availableYears',
            'filterDate',
            'filterMonth',
            'filterYear',
            'filterDestinationId'
        ));
    }

    public function adminBookingDetail($bookingCode)
    {
        $booking = Booking::with(['destination', 'user', 'details.ticketPackage', 'payment', 'etickets', 'passengers'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        return view('dashboard.booking-detail', compact('booking'));
    }

    public function pengelola()
    {
        $this->expireOverdueBookings();

        $user = Auth::user();
        $destinationsQuery = Destination::with(['primaryImage', 'ticketPackages'])->orderBy('name');
        if (! $user->hasRole('Admin')) {
            $destinationsQuery->where('user_id', $user->id);
        }
        $destinations = $destinationsQuery->get();

        $destIds = $destinations->pluck('id');
        $paidBookings = Booking::with('details')
            ->whereIn('destination_id', $destIds)
            ->where('status', 'PAID')
            ->get();
        $totalBookings = $paidBookings->count();
        $ticketsSold = (int) $paidBookings->sum(fn ($b) => $b->details->sum('quantity'));
        $totalRevenue = (float) $paidBookings->sum('subtotal');

        $pendingVerifications = Booking::with(['destination', 'user', 'details.ticketPackage'])
            ->whereIn('destination_id', $destIds)
            ->where('status', 'WAITING_VERIFICATION')
            ->latest()
            ->get();

        $recentBookings = Booking::with(['destination', 'user', 'details'])
            ->whereIn('destination_id', $destIds)
            ->latest()
            ->take(10)
            ->get();

        $destinationReviews = Review::with(['user', 'destination'])
            ->whereIn('destination_id', $destIds)
            ->latest()
            ->take(20)
            ->get();

        return view('dashboard.pengelola', compact(
            'destinations',
            'totalBookings',
            'ticketsSold',
            'totalRevenue',
            'pendingVerifications',
            'recentBookings',
            'destinationReviews'
        ));
    }
}
