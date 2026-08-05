<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Unit;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        /* ----------------------------------------------------------------
         * 1. REVENUE (this month / last month / growth %)
         * ---------------------------------------------------------------- */
        $revenueThisMonth = (float) Payment::whereMonth('tgl_bayar', now()->month)
            ->whereYear('tgl_bayar', now()->year)
            ->sum('jumlah');

        $revenueLastMonth = (float) Payment::whereMonth('tgl_bayar', now()->subMonth()->month)
            ->whereYear('tgl_bayar', now()->subMonth()->year)
            ->sum('jumlah');

        $revenueDelta = $revenueLastMonth > 0
            ? round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1)
            : ($revenueThisMonth > 0 ? 100 : 0);

        /* ----------------------------------------------------------------
         * 2. BOOKING STATS (total + by status)
         *    DB may use inquiry/booked OR pending/confirmed — handle both
         * ---------------------------------------------------------------- */
        $totalBookings   = Booking::count();
        $inquiryCount    = Booking::whereIn('status', ['inquiry', 'pending'])->count();
        $bookedCount     = Booking::whereIn('status', ['booked', 'confirmed'])->count();
        $activeCount     = Booking::where('status', 'active')->count();
        $completedCount  = Booking::where('status', 'completed')->count();
        $cancelledCount  = Booking::where('status', 'cancelled')->count();
        $activeBookings  = $activeCount + $bookedCount; // active + confirmed pipeline

        // Month-over-month booking delta
        $bookingsThisMonth = Booking::whereMonth('tgl_mulai', now()->month)
            ->whereYear('tgl_mulai', now()->year)->count();
        $bookingsLastMonth = Booking::whereMonth('tgl_mulai', now()->subMonth()->month)
            ->whereYear('tgl_mulai', now()->subMonth()->year)->count();
        $bookingDelta = $bookingsLastMonth > 0
            ? round((($bookingsThisMonth - $bookingsLastMonth) / $bookingsLastMonth) * 100, 1)
            : ($bookingsThisMonth > 0 ? 100 : 0);

        /* ----------------------------------------------------------------
         * 3. UNIT STATS + UTILIZATION RATE
         * ---------------------------------------------------------------- */
        $totalUnits       = Unit::count();
        $rentedUnits      = Unit::where('status', 'rented')->count();
        $availableUnits   = Unit::where('status', 'available')->count();
        $maintenanceUnits = Unit::where('status', 'maintenance')->count();
        $armadaAktif      = $availableUnits + $rentedUnits; // available + rented
        $unitUtilization  = $totalUnits > 0 ? round(($rentedUnits / $totalUnits) * 100, 1) : 0;

        /* ----------------------------------------------------------------
         * 4. REVENUE CHART — last 7 days, grouped by tgl_bayar
         * ---------------------------------------------------------------- */
        $revenueChartLabels = [];
        $revenueChartData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $rev  = (float) Payment::whereDate('tgl_bayar', $date)->sum('jumlah');
            $revenueChartLabels[] = Carbon::parse($date)->format('d M');
            $revenueChartData[]   = $rev;
        }

        /* ----------------------------------------------------------------
         * 5. RECENT BOOKINGS (last 5, with customer + unit names)
         * ---------------------------------------------------------------- */
        $recentBookings = Booking::with(['customer', 'unit'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        /* ----------------------------------------------------------------
         * 6. TOP CUSTOMERS by total booking revenue
         * ---------------------------------------------------------------- */
        $topCustomers = Customer::select('customers.id', 'customers.nama', 'customers.telp',
                DB::raw('COUNT(bookings.id) as booking_count'),
                DB::raw('COALESCE(SUM(bookings.total), 0) as total_spent'))
            ->leftJoin('bookings', 'bookings.customer_id', '=', 'customers.id')
            ->whereNotNull('bookings.id')
            ->orWhereExists(function ($q) {
                $q->select(DB::raw(1))
                  ->from('bookings')
                  ->whereColumn('bookings.customer_id', 'customers.id');
            })
            ->groupBy('customers.id', 'customers.nama', 'customers.telp')
            ->orderByDesc('total_spent')
            ->limit(5)
            ->get();

        /* ----------------------------------------------------------------
         * 7. BOOKING FUNNEL (inquiry -> booked -> active -> completed)
         * ---------------------------------------------------------------- */
        $funnelLabels = ['Inquiry', 'Booked', 'Active', 'Completed'];
        $funnelData   = [$inquiryCount, $bookedCount, $activeCount, $completedCount];

        /* ----------------------------------------------------------------
         * 8. UNIT STATUS DONUT data
         * ---------------------------------------------------------------- */
        $unitStatusLabels = ['Available', 'Rented', 'Maintenance'];
        $unitStatusData   = [$availableUnits, $rentedUnits, $maintenanceUnits];

        return view('pages.dashboards.sales', compact(
            'revenueThisMonth',
            'revenueLastMonth',
            'revenueDelta',
            'totalBookings',
            'inquiryCount',
            'bookedCount',
            'activeCount',
            'completedCount',
            'cancelledCount',
            'activeBookings',
            'bookingDelta',
            'bookingsThisMonth',
            'totalUnits',
            'rentedUnits',
            'availableUnits',
            'maintenanceUnits',
            'armadaAktif',
            'unitUtilization',
            'revenueChartLabels',
            'revenueChartData',
            'recentBookings',
            'topCustomers',
            'funnelLabels',
            'funnelData',
            'unitStatusLabels',
            'unitStatusData'
        ) + ['title' => 'Dashboard', 'route' => 'dashboards/sales']);
    }
}
