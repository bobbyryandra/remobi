<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\Invoice;
use App\Models\Customer;
use App\Models\Unit;
use App\Models\Driver;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $query = Report::query();

        if ($search = request('search')) {
            $query->where('name', 'like', "%{$search}%");
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($type = request('type')) {
            $query->where('type', $type);
        }

        $reports = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'     => Report::count(),
            'generated' => Report::where('status', 'generated')->count(),
            'draft'     => Report::where('status', 'draft')->count(),
            'failed'    => Report::where('status', 'failed')->count(),
        ];

        return view('reports.index', compact('reports', 'stats'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:laba_rugi,cashflow,profit_unit,piutang,ppn,vendor_payable,custom',
            'status' => 'required|in:draft,generated,failed',
        ]);

        Report::create($validated);

        session()->flash('success', 'Laporan berhasil ditambahkan.');
        return redirect()->route('reports.index');
    }

    public function show(string $id)
    {
        $report = Report::findOrFail($id);
        return view('reports.show', compact('report'));
    }

    public function edit(string $id)
    {
        $report = Report::findOrFail($id);
        return view('reports.edit', compact('report'));
    }

    public function update(Request $request, string $id)
    {
        $report = Report::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:laba_rugi,cashflow,profit_unit,piutang,ppn,vendor_payable,custom',
            'status' => 'required|in:draft,generated,failed',
        ]);

        $report->update($validated);

        session()->flash('success', 'Laporan berhasil diperbarui.');
        return redirect()->route('reports.index');
    }

    public function destroy(string $id)
    {
        $report = Report::findOrFail($id);
        $report->delete();

        session()->flash('success', 'Laporan berhasil dihapus.');
        return redirect()->route('reports.index');
    }

    /* =================================================================
     *  PDF REPORTS — Revenue, Utilization, Driver, Customer
     * ================================================================= */

    /**
     * Laporan Pendapatan: revenue by month, by customer, by unit (PDF).
     */
    public function revenueReport()
    {
        $year = (int) request()->get('year', now()->year);

        // Revenue by month
        $byMonth = Booking::whereYear('tgl_mulai', $year)
            ->whereNotIn('status', ['cancelled'])
            ->selectRaw("DATE_FORMAT(tgl_mulai, '%m') as bulan, COUNT(*) as jumlah, SUM(total) as revenue")
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->keyBy(fn($item) => (int) $item->bulan);

        $namaBulan = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];

        $monthRows = [];
        $totalRevenue = 0;
        $totalBookings = 0;
        for ($m = 1; $m <= 12; $m++) {
            $data = $byMonth->get($m);
            $rev = $data ? (float) $data->revenue : 0;
            $cnt = $data ? (int) $data->jumlah : 0;
            $totalRevenue += $rev;
            $totalBookings += $cnt;
            $monthRows[] = ['cells' => [
                $namaBulan[$m] . ' ' . $year,
                (string) $cnt,
                'Rp' . number_format($rev, 0, ',', '.'),
            ]];
        }
        $monthRows[] = ['_is_total' => true, 'cells' => ['TOTAL', (string) $totalBookings, 'Rp' . number_format($totalRevenue, 0, ',', '.')]];

        // Revenue by customer (top 10)
        $byCustomer = Booking::with('customer')
            ->whereYear('tgl_mulai', $year)
            ->whereNotIn('status', ['cancelled'])
            ->selectRaw('customer_id, COUNT(*) as jumlah, SUM(total) as revenue')
            ->groupBy('customer_id')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        $customerRows = $byCustomer->map(fn($b) => ['cells' => [
            $b->customer?->nama ?? '-',
            (string) $b->jumlah,
            'Rp' . number_format($b->revenue, 0, ',', '.'),
        ]])->toArray();
        if (empty($customerRows)) {
            $customerRows[] = ['cells' => ['—', '0', 'Rp0']];
        }

        // Revenue by unit (top 10)
        $byUnit = Booking::with('unit')
            ->whereYear('tgl_mulai', $year)
            ->whereNotIn('status', ['cancelled'])
            ->selectRaw('unit_id, COUNT(*) as jumlah, SUM(total) as revenue')
            ->groupBy('unit_id')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        $unitRows = $byUnit->map(fn($b) => ['cells' => [
            trim(($b->unit?->plat_nomor ?? '') . ' ' . ($b->unit?->merk ?? '')),
            (string) $b->jumlah,
            'Rp' . number_format($b->revenue, 0, ',', '.'),
        ]])->toArray();
        if (empty($unitRows)) {
            $unitRows[] = ['cells' => ['—', '0', 'Rp0']];
        }

        $kpis = [
            ['label' => 'Total Revenue', 'value' => 'Rp' . number_format($totalRevenue, 0, ',', '.')],
            ['label' => 'Total Booking', 'value' => (string) $totalBookings],
            ['label' => 'Rata-rata/Booking', 'value' => 'Rp' . number_format($totalBookings > 0 ? $totalRevenue / $totalBookings : 0, 0, ',', '.')],
            ['label' => 'Periode', 'value' => (string) $year],
        ];

        $pdf = Pdf::loadView('exports.report', [
            'reportTitle' => 'Laporan Pendapatan',
            'periode'     => 'Tahun ' . $year,
            'kpis'        => $kpis,
            'sections'    => [
                ['title' => 'Pendapatan per Bulan', 'headers' => ['Bulan', 'Jumlah Booking', 'Revenue'], 'rows' => $monthRows],
                ['title' => 'Top 10 Customer berdasarkan Revenue', 'headers' => ['Customer', 'Jumlah Booking', 'Revenue'], 'rows' => $customerRows],
                ['title' => 'Top 10 Kendaraan berdasarkan Revenue', 'headers' => ['Kendaraan', 'Jumlah Booking', 'Revenue'], 'rows' => $unitRows],
            ],
            'company' => $this->getCompanyInfo(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Pendapatan-' . $year . '.pdf');
    }

    /**
     * Laporan Utilisasi: unit utilization rate, revenue per unit (PDF).
     */
    public function utilizationReport()
    {
        $year = (int) request()->get('year', now()->year);

        $units = Unit::all();
        $utilRows = [];
        $totalBookedDays = 0;
        $totalAvailDays = 0;

        foreach ($units as $unit) {
            $bookings = Booking::where('unit_id', $unit->id)
                ->whereYear('tgl_mulai', $year)
                ->whereNotIn('status', ['cancelled'])
                ->get();

            $bookedDays = $bookings->sum('durasi_hari');
            $revenue = $bookings->sum('total');
            $bookingCount = $bookings->count();
            $utilRate = round(($bookedDays / 365) * 100, 1);

            $totalBookedDays += $bookedDays;
            $totalAvailDays += 365;

            $utilRows[] = ['cells' => [
                trim("$unit->plat_nomor $unit->merk $unit->model"),
                (string) $bookingCount,
                (string) $bookedDays . ' hari',
                $utilRate . '%',
                'Rp' . number_format($revenue, 0, ',', '.'),
            ]];
        }
        // Sort by utilization desc
        usort($utilRows, fn($a, $b) => (float) str_replace('%', '', $b['cells'][3]) <=> (float) str_replace('%', '', $a['cells'][3]));

        $fleetUtilRate = $totalAvailDays > 0 ? round(($totalBookedDays / $totalAvailDays) * 100, 1) : 0;

        $kpis = [
            ['label' => 'Total Unit', 'value' => (string) $units->count()],
            ['label' => 'Total Hari Tersewa', 'value' => $totalBookedDays . ' hari'],
            ['label' => 'Utilisasi Armada', 'value' => $fleetUtilRate . '%'],
            ['label' => 'Periode', 'value' => (string) $year],
        ];

        $pdf = Pdf::loadView('exports.report', [
            'reportTitle' => 'Laporan Utilisasi Armada',
            'periode'     => 'Tahun ' . $year,
            'kpis'        => $kpis,
            'sections'    => [
                ['title' => 'Detail Utilisasi per Unit', 'headers' => ['Kendaraan', 'Jumlah Booking', 'Hari Sewa', 'Utilisasi', 'Revenue'], 'rows' => $utilRows],
            ],
            'company' => $this->getCompanyInfo(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Utilisasi-' . $year . '.pdf');
    }

    /**
     * Laporan Supir: bookings per driver, revenue generated (PDF).
     */
    public function driverReport()
    {
        $year = (int) request()->get('year', now()->year);

        $drivers = Driver::all();
        $driverRows = [];
        $totalRevenue = 0;
        $totalBookings = 0;

        foreach ($drivers as $driver) {
            $bookings = Booking::where('driver_id', $driver->id)
                ->whereYear('tgl_mulai', $year)
                ->whereNotIn('status', ['cancelled'])
                ->get();

            $bookingCount = $bookings->count();
            $revenue = $bookings->sum('total');
            $days = $bookings->sum('durasi_hari');
            $estFee = $days * (float) ($driver->tarif_harian ?? 0);

            $totalRevenue += $revenue;
            $totalBookings += $bookingCount;

            $driverRows[] = ['cells' => [
                $driver->nama,
                $driver->telp ?? '-',
                (string) $bookingCount,
                (string) $days . ' hari',
                'Rp' . number_format($revenue, 0, ',', '.'),
                'Rp' . number_format($estFee, 0, ',', '.'),
            ]];
        }
        // Sort by revenue desc
        usort($driverRows, fn($a, $b) => (float) filter_var($b['cells'][4], FILTER_SANITIZE_NUMBER_FLOAT) <=> (float) filter_var($a['cells'][4], FILTER_SANITIZE_NUMBER_FLOAT));
        $driverRows[] = ['_is_total' => true, 'cells' => ['TOTAL', '', (string) $totalBookings, '', 'Rp' . number_format($totalRevenue, 0, ',', '.'), '']];

        $kpis = [
            ['label' => 'Total Supir', 'value' => (string) $drivers->count()],
            ['label' => 'Total Booking', 'value' => (string) $totalBookings],
            ['label' => 'Total Revenue', 'value' => 'Rp' . number_format($totalRevenue, 0, ',', '.')],
            ['label' => 'Periode', 'value' => (string) $year],
        ];

        $pdf = Pdf::loadView('exports.report', [
            'reportTitle' => 'Laporan Kinerja Supir',
            'periode'     => 'Tahun ' . $year,
            'kpis'        => $kpis,
            'sections'    => [
                ['title' => 'Detail per Supir', 'headers' => ['Nama', 'Telp', 'Booking', 'Hari Kerja', 'Revenue Dibangkitkan', 'Est. Fee Supir'], 'rows' => $driverRows],
            ],
            'company' => $this->getCompanyInfo(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Supir-' . $year . '.pdf');
    }

    /**
     * Laporan Customer: top customers, booking frequency, total spent (PDF).
     */
    public function customerReport()
    {
        $year = (int) request()->get('year', now()->year);

        $customers = Customer::all();
        $customerRows = [];
        $totalSpent = 0;
        $totalBookings = 0;

        foreach ($customers as $cust) {
            $bookings = Booking::where('customer_id', $cust->id)
                ->whereYear('tgl_mulai', $year)
                ->whereNotIn('status', ['cancelled'])
                ->get();

            if ($bookings->isEmpty()) continue;

            $bookingCount = $bookings->count();
            $spent = $bookings->sum('total');
            $avgPerBooking = $bookingCount > 0 ? $spent / $bookingCount : 0;
            $paidAmount = Payment::whereIn('booking_id', $bookings->pluck('id'))->sum('jumlah');

            $totalSpent += $spent;
            $totalBookings += $bookingCount;

            $customerRows[] = ['cells' => [
                $cust->nama . ($cust->perusahaan ? ' (' . $cust->perusahaan . ')' : ''),
                $cust->tipe ?? 'Individu',
                $cust->telp ?? '-',
                (string) $bookingCount,
                'Rp' . number_format($spent, 0, ',', '.'),
                'Rp' . number_format($avgPerBooking, 0, ',', '.'),
                'Rp' . number_format($paidAmount, 0, ',', '.'),
            ]];
        }
        // Sort by total spent desc
        usort($customerRows, fn($a, $b) => (float) filter_var($b['cells'][4], FILTER_SANITIZE_NUMBER_FLOAT) <=> (float) filter_var($a['cells'][4], FILTER_SANITIZE_NUMBER_FLOAT));
        if (!empty($customerRows)) {
            $customerRows[] = ['_is_total' => true, 'cells' => ['TOTAL', '', '', (string) $totalBookings, 'Rp' . number_format($totalSpent, 0, ',', '.'), '', '']];
        }

        $kpis = [
            ['label' => 'Total Customer Aktif', 'value' => (string) count($customerRows)],
            ['label' => 'Total Booking', 'value' => (string) $totalBookings],
            ['label' => 'Total Spent', 'value' => 'Rp' . number_format($totalSpent, 0, ',', '.')],
            ['label' => 'Periode', 'value' => (string) $year],
        ];

        $pdf = Pdf::loadView('exports.report', [
            'reportTitle' => 'Laporan Customer',
            'periode'     => 'Tahun ' . $year,
            'kpis'        => $kpis,
            'sections'    => [
                ['title' => 'Detail per Customer (urut berdasarkan total spent)', 'headers' => ['Nama', 'Tipe', 'Telp', 'Booking', 'Total Spent', 'Rata-rata/Booking', 'Sudah Dibayar'], 'rows' => $customerRows ?: [['cells' => ['—', '', '', '0', 'Rp0', 'Rp0', 'Rp0']]]],
            ],
            'company' => $this->getCompanyInfo(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('Laporan-Customer-' . $year . '.pdf');
    }

    /* -----------------------------------------------------------------
     *  Helper
     * ----------------------------------------------------------------- */

    protected function getCompanyInfo(): array
    {
        return [
            'nama_perusahaan' => Setting::get('company.nama_perusahaan') ?? 'Remobi',
            'nama_legal'      => Setting::get('company.nama_legal') ?? 'PT Remobi Indonesia',
            'alamat'          => Setting::get('company.alamat'),
            'telp'            => Setting::get('company.telp'),
            'email'           => Setting::get('company.email'),
            'npwp'            => Setting::get('company.npwp'),
        ];
    }
}
