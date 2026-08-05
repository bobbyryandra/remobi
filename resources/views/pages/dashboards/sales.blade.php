@extends('layouts.app')

@section('content')
        <div class="ax-page-head">
          <div class="ax-page-head__row">
            <div>
              <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
              <h1 class="ax-page-head__title">Dashboard Remobi</h1>
              <p class="ax-page-head__subtitle">Ringkasan performa rental mobil &middot; {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
            </div>
            <div class="ax-page-head__actions">
              <a href="{{ route('bookings.create') }}" class="ax-btn ax-btn--primary">
                <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 5l0 14"/><path d="M5 12l14 0"/></svg>
                <span class="ax-btn__label">Booking Baru</span>
              </a>
            </div>
          </div>
        </div>

        <div class="ax-dash-grid">

          {{-- =================== KPI ROW (4 cards) =================== --}}

          {{-- 1. Revenue Bulan Ini --}}
          <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Revenue Bulan Ini">
            <div class="ax-card__body">
              <div class="ax-kpi__top">
                <span class="ax-kpi__icon ax-kpi__icon--c1">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2"/><path d="M12 3v3m0 12v3"/></svg>
                </span>
                @if($revenueDelta > 0)
                  <span class="ax-kpi__delta ax-kpi__delta--up"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 15l6 -6l6 6"/></svg>{{ $revenueDelta }}%</span>
                @elseif($revenueDelta < 0)
                  <span class="ax-kpi__delta ax-kpi__delta--down"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6l6 -6"/></svg>{{ abs($revenueDelta) }}%</span>
                @endif
              </div>
              <div class="ax-kpi__label">Revenue {{ now()->format('M Y') }}</div>
              <div class="ax-kpi__value ax-num">Rp{{ number_format($revenueThisMonth, 0, ',', '.') }}</div>
              <div style="margin-top:4px;font-size:var(--ax-text-xs);color:var(--ax-text-muted);">vs Rp{{ number_format($revenueLastMonth, 0, ',', '.') }} bln lalu</div>
            </div>
          </div>

          {{-- 2. Total Booking --}}
          <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Total Booking">
            <div class="ax-card__body">
              <div class="ax-kpi__top">
                <span class="ax-kpi__icon ax-kpi__icon--c2">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 4H7a2 2 0 0 0 -2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2V6a2 2 0 0 0 -2 -2h-2"/><path d="M9 12l2 2l4 -4"/></svg>
                </span>
                @if($bookingDelta > 0)
                  <span class="ax-kpi__delta ax-kpi__delta--up"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 15l6 -6l6 6"/></svg>{{ $bookingDelta }}%</span>
                @elseif($bookingDelta < 0)
                  <span class="ax-kpi__delta ax-kpi__delta--down"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 9l6 6l6 -6"/></svg>{{ abs($bookingDelta) }}%</span>
                @endif
              </div>
              <div class="ax-kpi__label">Total Booking</div>
              <div class="ax-kpi__value ax-num">{{ number_format($totalBookings) }}</div>
              <div style="margin-top:4px;font-size:var(--ax-text-xs);color:var(--ax-text-muted);">{{ $activeBookings }} aktif &middot; {{ $completedCount }} selesai</div>
            </div>
          </div>

          {{-- 3. Armada Aktif --}}
          <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Armada Aktif">
            <div class="ax-card__body">
              <div class="ax-kpi__top">
                <span class="ax-kpi__icon ax-kpi__icon--c3">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="8" width="16" height="10" rx="2"/><circle cx="8" cy="16" r="2"/><circle cx="16" cy="16" r="2"/><path d="M4 12h16"/><path d="M8 8V6a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2"/></svg>
                </span>
              </div>
              <div class="ax-kpi__label">Armada Aktif</div>
              <div class="ax-kpi__value ax-num">{{ $armadaAktif }} / {{ $totalUnits }}</div>
              <div style="margin-top:4px;font-size:var(--ax-text-xs);color:var(--ax-text-muted);">{{ $availableUnits }} avail &middot; {{ $rentedUnits }} disewa</div>
            </div>
          </div>

          {{-- 4. Utilization Rate --}}
          <div class="ax-card ax-kpi ax-col--3" role="region" aria-label="Utilization Rate">
            <div class="ax-card__body">
              <div class="ax-kpi__top">
                <span class="ax-kpi__icon ax-kpi__icon--c4">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 0 1 9 -9a9 9 0 0 1 9 9"/><path d="M3 12v6a2 2 0 0 0 2 2h14a2 2 0 0 0 2 -2v-6"/><path d="M3 12h4l3 8l4-16l3 8h4"/></svg>
                </span>
                <span class="ax-kpi__delta ax-kpi__delta--{{ $unitUtilization >= 50 ? 'up' : 'down' }}">{{ $unitUtilization }}%</span>
              </div>
              <div class="ax-kpi__label">Utilization Rate</div>
              <div class="ax-kpi__value ax-num">{{ $unitUtilization }}%</div>
              <div style="margin-top:4px;font-size:var(--ax-text-xs);color:var(--ax-text-muted);">{{ $rentedUnits }} dari {{ $totalUnits }} unit disewa</div>
            </div>
          </div>

          {{-- =================== CHART ROW: Revenue (8) + Unit Donut (4) =================== --}}

          <section class="ax-card ax-card--chart ax-col--8" role="region" aria-label="Revenue 7 Hari Terakhir">
            <div class="ax-card__header">
              <div class="ax-card__titles">
                <span class="ax-card__eyebrow">Performance</span>
                <h2 class="ax-card__title">Revenue 7 Hari Terakhir</h2>
                <p class="ax-card__subtitle">Penerimaan harian dari pembayaran (Rp)</p>
              </div>
            </div>
            <div class="ax-card__body">
              <div style="position:relative;height:340px;">
                <canvas id="revenueChart" aria-label="Line chart revenue 7 hari"></canvas>
              </div>
            </div>
          </section>

          <section class="ax-card ax-card--chart ax-col--4" role="region" aria-label="Status Unit">
            <div class="ax-card__header">
              <div class="ax-card__titles">
                <h2 class="ax-card__title">Status Unit</h2>
                <p class="ax-card__subtitle">{{ $totalUnits }} total unit armada</p>
              </div>
            </div>
            <div class="ax-card__body">
              <div style="position:relative;height:240px;">
                <canvas id="unitDonut" aria-label="Donut chart status unit"></canvas>
              </div>
            </div>
          </section>

          {{-- =================== FUNNEL ROW =================== --}}

          <section class="ax-card ax-col--12" role="region" aria-label="Booking Status Funnel">
            <div class="ax-card__header">
              <div class="ax-card__titles">
                <span class="ax-card__eyebrow">Pipeline</span>
                <h2 class="ax-card__title">Booking Status Funnel</h2>
                <p class="ax-card__subtitle">Distribusi booking dari inquiry hingga completed</p>
              </div>
            </div>
            <div class="ax-card__body">
              <div class="remobi-funnel">
                @foreach($funnelLabels as $i => $label)
                  @php $count = $funnelData[$i]; $pct = $totalBookings > 0 ? round(($count / max($totalBookings,1)) * 100) : 0; @endphp
                  <div class="remobi-funnel__step remobi-funnel__step--{{ $i }}">
                    <div class="remobi-funnel__bar" style="width:{{ max($pct, 15) }}%;">
                      <span class="remobi-funnel__label">{{ $label }}</span>
                      <span class="remobi-funnel__count">{{ $count }}</span>
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </section>

          {{-- =================== BOTTOM ROW: Recent Bookings (8) + Top Customers (4) =================== --}}

          <section class="ax-card ax-col--8" role="region" aria-label="Booking Terbaru">
            <div class="ax-card__header">
              <div class="ax-card__titles">
                <h2 class="ax-card__title">Booking Terbaru</h2>
                <p class="ax-card__subtitle">5 booking terakhir masuk sistem</p>
              </div>
              <div class="ax-card__actions">
                <a href="{{ route('bookings.index') }}" class="ax-btn ax-btn--ghost ax-btn--sm"><span class="ax-btn__label">Lihat semua</span></a>
              </div>
            </div>
            <div class="ax-card__body" style="padding-top:0;">
              @if($recentBookings->count() > 0)
                <div class="ax-table-wrap">
                  <table class="ax-table ax-table--hover">
                    <thead>
                      <tr>
                        <th>No Booking</th>
                        <th>Customer</th>
                        <th>Unit</th>
                        <th>Tgl Mulai</th>
                        <th style="text-align:right;">Total</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      @foreach($recentBookings as $booking)
                        @php
                          $unitLabel = $booking->unit
                            ? trim(($booking->unit->merk ?? '') . ' ' . ($booking->unit->model ?? '') . ' ' . ($booking->unit->plat_nomor ?? ''))
                            : '-';
                          if ($unitLabel === '') $unitLabel = $booking->unit?->plat_nomor ?? '-';
                          $statusClass = match($booking->status) {
                            'active', 'confirmed' => 'success',
                            'pending', 'inquiry', 'booked' => 'warning',
                            'completed' => 'info',
                            'cancelled' => 'danger',
                            default => 'neutral',
                          };
                        @endphp
                        <tr>
                          <td><strong>{{ $booking->no_booking }}</strong></td>
                          <td>{{ $booking->customer?->nama ?? '-' }}</td>
                          <td>{{ $unitLabel }}</td>
                          <td class="ax-num">{{ $booking->tgl_mulai?->format('d M Y') }}</td>
                          <td style="text-align:right;" class="ax-num">Rp{{ number_format($booking->total ?? 0, 0, ',', '.') }}</td>
                          <td><span class="ax-badge ax-badge--soft ax-badge--{{ $statusClass }}">{{ ucfirst($booking->status) }}</span></td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
              @else
                <p style="text-align:center;padding:40px;color:var(--ax-text-muted);">Belum ada booking.</p>
              @endif
            </div>
          </section>

          <section class="ax-card ax-col--4" role="region" aria-label="Top Customers">
            <div class="ax-card__header">
              <div class="ax-card__titles">
                <h2 class="ax-card__title">Top Customers</h2>
                <p class="ax-card__subtitle">Berdasarkan total revenue booking</p>
              </div>
            </div>
            <div class="ax-card__body" style="padding-top:0;">
              @if($topCustomers->count() > 0)
                <div class="remobi-top-list">
                  @foreach($topCustomers as $rank => $cust)
                    <div class="remobi-top-list__item">
                      <span class="remobi-top-list__rank">{{ $rank + 1 }}</span>
                      <div class="remobi-top-list__info">
                        <div class="remobi-top-list__name">{{ $cust->nama }}</div>
                        <div class="remobi-top-list__meta">{{ $cust->booking_count }} booking</div>
                      </div>
                      <div class="remobi-top-list__value ax-num">Rp{{ number_format($cust->total_spent, 0, ',', '.') }}</div>
                    </div>
                  @endforeach
                </div>
              @else
                <p style="text-align:center;padding:40px;color:var(--ax-text-muted);">Belum ada data customer.</p>
              @endif
            </div>
          </section>

        </div>

        {{-- Custom dashboard styles (teal accent, funnel, top-list) --}}
        <style>
          .remobi-funnel{display:flex;flex-direction:column;gap:var(--ax-space-3);}
          .remobi-funnel__step{display:flex;width:100%;}
          .remobi-funnel__bar{
            display:flex;align-items:center;justify-content:space-between;
            padding:var(--ax-space-3) var(--ax-space-4);
            border-radius:var(--ax-radius-md);color:#fff;font-weight:600;font-size:var(--ax-text-sm);
            min-width:160px;transition:width .4s ease;
            background:linear-gradient(90deg, var(--ax-accent, #00c896), color-mix(in srgb, var(--ax-accent, #00c896) 70%, #000));
          }
          .remobi-funnel__step--0 .remobi-funnel__bar{background:linear-gradient(90deg,#6b7280,#4b5563);}
          .remobi-funnel__step--1 .remobi-funnel__bar{background:linear-gradient(90deg,#00c896,#00a578);}
          .remobi-funnel__step--2 .remobi-funnel__bar{background:linear-gradient(90deg,#0d9488,#0f766e);}
          .remobi-funnel__step--3 .remobi-funnel__bar{background:linear-gradient(90deg,#1f2937,#111827);}
          .remobi-funnel__count{font-size:var(--ax-text-base);font-weight:700;}
          .remobi-top-list{display:flex;flex-direction:column;gap:var(--ax-space-2);}
          .remobi-top-list__item{display:flex;align-items:center;gap:var(--ax-space-3);padding:var(--ax-space-3);border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);transition:border-color .15s;}
          .remobi-top-list__item:hover{border-color:var(--ax-accent,#00c896);}
          .remobi-top-list__rank{
            flex-shrink:0;width:28px;height:28px;display:flex;align-items:center;justify-content:center;
            border-radius:50%;background:var(--ax-bg-subtle,#f3f4f6);color:var(--ax-text-strong,#111);
            font-weight:700;font-size:var(--ax-text-sm);
          }
          .remobi-top-list__item:first-child .remobi-top-list__rank{background:var(--ax-accent,#00c896);color:#fff;}
          .remobi-top-list__info{flex:1;min-width:0;}
          .remobi-top-list__name{font-weight:600;color:var(--ax-text-strong);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
          .remobi-top-list__meta{font-size:var(--ax-text-xs);color:var(--ax-text-muted);}
          .remobi-top-list__value{font-weight:700;color:var(--ax-text-strong);white-space:nowrap;}
        </style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
  'use strict';

  // Resolve effective text/border colors from CSS variables for theme awareness
  var cs = getComputedStyle(document.documentElement);
  function v(name, fallback) { var c = cs.getPropertyValue(name).trim(); return c || fallback; }
  var textColor    = v('--ax-text-strong', '#111827');
  var mutedColor   = v('--ax-text-muted', '#6b7280');
  var borderColor  = v('--ax-border', '#e5e7eb');
  var accent       = v('--ax-accent', '#00c896');
  var gridColor    = v('--ax-border', '#e5e7eb');

  Chart.defaults.font.family = getComputedStyle(document.body).fontFamily || 'Inter, system-ui, sans-serif';
  Chart.defaults.color = mutedColor;

  /* ---- Revenue Line Chart (7 days) ---- */
  var revCanvas = document.getElementById('revenueChart');
  if (revCanvas) {
    var revLabels = {!! json_encode($revenueChartLabels) !!};
    var revData   = {!! json_encode($revenueChartData) !!};
    var ctx = revCanvas.getContext('2d');
    var grad = ctx.createLinearGradient(0, 0, 0, 320);
    grad.addColorStop(0, accent + '55');
    grad.addColorStop(1, accent + '00');

    new Chart(ctx, {
      type: 'line',
      data: {
        labels: revLabels,
        datasets: [{
          label: 'Revenue (Rp)',
          data: revData,
          borderColor: accent,
          backgroundColor: grad,
          borderWidth: 2.5,
          tension: 0.35,
          fill: true,
          pointRadius: 4,
          pointHoverRadius: 6,
          pointBackgroundColor: accent,
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#111827',
            padding: 12,
            cornerRadius: 8,
            titleColor: '#fff',
            bodyColor: '#fff',
            callbacks: {
              label: function (ctx) {
                return 'Rp ' + Number(ctx.parsed.y).toLocaleString('id-ID');
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            grid: { color: gridColor, drawBorder: false },
            ticks: {
              color: mutedColor,
              callback: function (val) {
                if (val >= 1e6) return 'Rp' + (val / 1e6).toFixed(1) + 'jt';
                if (val >= 1e3) return 'Rp' + (val / 1e3).toFixed(0) + 'rb';
                return 'Rp' + val;
              }
            }
          },
          x: {
            grid: { display: false },
            ticks: { color: mutedColor }
          }
        }
      }
    });
  }

  /* ---- Unit Status Donut ---- */
  var donutCanvas = document.getElementById('unitDonut');
  if (donutCanvas) {
    new Chart(donutCanvas, {
      type: 'doughnut',
      data: {
        labels: {!! json_encode($unitStatusLabels) !!},
        datasets: [{
          data: {!! json_encode($unitStatusData) !!},
          backgroundColor: ['#00c896', '#0d9488', '#6b7280'],
          borderWidth: 2,
          borderColor: '#fff',
          hoverOffset: 6,
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
          legend: {
            position: 'bottom',
            labels: { color: textColor, usePointStyle: true, padding: 16, font: { size: 12 } }
          },
          tooltip: {
            backgroundColor: '#111827',
            padding: 12,
            cornerRadius: 8,
            callbacks: {
              label: function (ctx) {
                var total = ctx.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                var pct = total > 0 ? Math.round((ctx.parsed / total) * 100) : 0;
                return ctx.label + ': ' + ctx.parsed + ' unit (' + pct + '%)';
              }
            }
          }
        }
      }
    });
  }
})();
</script>
@endpush
