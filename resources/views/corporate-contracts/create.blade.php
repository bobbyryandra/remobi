@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Tambah Kontrak Korporat</h1>
      <p class="ax-page-head__subtitle">Kontrak sewa tahunan untuk customer perusahaan dengan billing bulanan</p>
    </div>
  </div>
</div>

<div class="ax-dash-grid">
  <div class="ax-card ax-col--8" style="grid-column:span 8;">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Form Kontrak Tahunan</h2>
        <p class="ax-card__subtitle">Durasi otomatis 365 hari. Invoice bulanan akan di-generate otomatis setelah disimpan.</p>
      </div>
    </div>
    <div class="ax-card__body">
      <form action="{{ route('corporate-contracts.store') }}" method="POST" id="contract-form">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

          {{-- Customer --}}
          <div style="grid-column:1/-1;">
            <label class="ax-label" for="customer_id">Perusahaan / Customer <span style="color:var(--ax-danger-500);">*</span></label>
            <select name="customer_id" id="customer_id" class="ax-input @error('customer_id') ax-input--invalid @enderror" required>
              <option value="">-- Pilih Perusahaan --</option>
              @foreach($customers as $customer)
                <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                  {{ $customer->perusahaan ?? $customer->nama }}
                  @if($customer->perusahaan) ({{ $customer->nama }}) @endif
                </option>
              @endforeach
            </select>
            @error('customer_id')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
            @if($customers->isEmpty())
              <div style="color:var(--ax-warning-500);font-size:var(--ax-text-xs);margin-top:4px;">Belum ada customer dengan tipe "perusahaan". Tambahkan customer terlebih dahulu.</div>
            @endif
          </div>

          {{-- Unit --}}
          <div>
            <label class="ax-label" for="unit_id">Unit / Kendaraan <span style="color:var(--ax-danger-500);">*</span></label>
            <select name="unit_id" id="unit_id" class="ax-input @error('unit_id') ax-input--invalid @enderror" required>
              <option value="">-- Pilih Unit --</option>
              @foreach($units as $unit)
                <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                  {{ $unit->plat_nomor }} - {{ $unit->merk }} {{ $unit->model }}
                </option>
              @endforeach
            </select>
            @error('unit_id')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          {{-- Tanggal Mulai --}}
          <div>
            <label class="ax-label" for="tgl_mulai">Tanggal Mulai Kontrak <span style="color:var(--ax-danger-500);">*</span></label>
            <input type="date" name="tgl_mulai" id="tgl_mulai"
              class="ax-input @error('tgl_mulai') ax-input--invalid @enderror"
              value="{{ old('tgl_mulai', date('Y-m-d')) }}" required>
            @error('tgl_mulai')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          {{-- Tarif Bulanan --}}
          <div>
            <label class="ax-label" for="monthly_rate">Tarif Bulanan (termasuk PPN) <span style="color:var(--ax-danger-500);">*</span></label>
            <div style="position:relative;">
              <span style="position:absolute;inset-inline-start:12px;top:50%;transform:translateY(-50%);color:var(--ax-text-subtle);font-weight:600;">Rp</span>
              <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="monthly_rate" id="monthly_rate"
                class="ax-input @error('monthly_rate') ax-input--invalid @enderror"
                value="{{ old('monthly_rate') }}" placeholder="10000000" required
                style="padding-inline-start:36px;font-weight:var(--ax-weight-medium);" x-format-number>
            </div>
            <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);margin-top:4px;">
              Nilai tahunan = 12 x tarif bulanan. Setiap invoice = tarif bulanan / bulan.
            </div>
            @error('monthly_rate')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          {{-- Billing Cycle --}}
          <div>
            <label class="ax-label" for="billing_cycle">Siklus Billing</label>
            <select name="billing_cycle" id="billing_cycle" class="ax-input">
              <option value="monthly" {{ old('billing_cycle', 'monthly') === 'monthly' ? 'selected' : '' }}>Bulanan (12 invoice)</option>
              <option value="quarterly" {{ old('billing_cycle') === 'quarterly' ? 'selected' : '' }}>Triwulanan (4 invoice)</option>
              <option value="annual" {{ old('billing_cycle') === 'annual' ? 'selected' : '' }}>Tahunan (1 invoice)</option>
            </select>
          </div>

          {{-- Billing Day --}}
          <div>
            <label class="ax-label" for="billing_day">Tanggal Jatuh Tempo</label>
            <select name="billing_day" id="billing_day" class="ax-input">
              @for($d = 1; $d <= 28; $d++)
                <option value="{{ $d }}" {{ old('billing_day', 5) == $d ? 'selected' : '' }}>Tanggal {{ $d }}</option>
              @endfor
            </select>
            <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);margin-top:4px;">
              Tanggal setiap bulan dimana invoice jatuh tempo.
            </div>
          </div>

          {{-- DP --}}
          <div>
            <label class="ax-label" for="dp">Uang Muka (DP) - Opsional</label>
            <div style="position:relative;">
              <span style="position:absolute;inset-inline-start:12px;top:50%;transform:translateY(-50%);color:var(--ax-text-subtle);font-weight:600;">Rp</span>
              <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="dp" id="dp"
                class="ax-input @error('dp') ax-input--invalid @enderror"
                value="{{ old('dp') }}" placeholder="0"
                style="padding-inline-start:36px;" x-format-number>
            </div>
            @error('dp')
              <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
            @enderror
          </div>

          {{-- Catatan --}}
          <div style="grid-column:1/-1;">
            <label class="ax-label" for="catatan">Catatan Kontrak</label>
            <textarea name="catatan" id="catatan" class="ax-input" rows="3" placeholder="Catatan tambahan, syarat khusus, dsb.">{{ old('catatan') }}</textarea>
          </div>
        </div>

        {{-- Summary Box --}}
        <div style="margin-top:var(--ax-space-5);padding:var(--ax-space-4);background:var(--ax-surface-subtle);border-radius:var(--ax-radius-md);border:1px solid var(--ax-border);">
          <h3 style="font-size:var(--ax-text-sm);font-weight:700;text-transform:uppercase;letter-spacing:0.5px;color:var(--ax-text-strong);margin-bottom:var(--ax-space-3);">Ringkasan Otomatis</h3>
          <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:var(--ax-space-3);">
            <div>
              <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">Nilai Kontrak Tahunan</div>
              <div id="summary_annual" style="font-weight:700;font-size:var(--ax-text-lg);color:var(--ax-text-strong);">Rp 0</div>
            </div>
            <div>
              <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">PPN (11%) per Invoice</div>
              <div id="summary_ppn" style="font-weight:700;font-size:var(--ax-text-lg);color:var(--ax-text-strong);">Rp 0</div>
            </div>
            <div>
              <div style="font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">DPP per Invoice</div>
              <div id="summary_dpp" style="font-weight:700;font-size:var(--ax-text-lg);color:var(--ax-text-strong);">Rp 0</div>
            </div>
          </div>
        </div>

        <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
          <button type="submit" class="ax-btn ax-btn--primary">
            <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
            <span class="ax-btn__label">Simpan & Generate Invoice</span>
          </button>
          <a href="{{ route('corporate-contracts.index') }}" class="ax-btn ax-btn--secondary">
            <span class="ax-btn__label">Batal</span>
          </a>
        </div>
      </form>
    </div>
  </div>

  {{-- Sidebar Info --}}
  <div class="ax-card ax-col--4" style="grid-column:span 4;">
    <div class="ax-card__header">
      <div class="ax-card__titles">
        <h2 class="ax-card__title">Cara Kerja</h2>
      </div>
    </div>
    <div class="ax-card__body">
      <ol style="padding-inline-start:18px;font-size:var(--ax-text-sm);color:var(--ax-text);line-height:1.8;">
        <li>Sistem membuat <strong>1 booking</strong> tipe long-term, durasi 365 hari.</li>
        <li><strong>12 invoice bulanan</strong> otomatis di-generate (atau 4 triwulan / 1 tahun).</li>
        <li>Tiap invoice: DPP + PPN 11% = tarif bulanan.</li>
        <li>Jatuh tempo tiap tanggal yang dipilih (default: tanggal 5).</li>
        <li>Invoice berstatus <code>draft</code> sampai dibayar / dikirim.</li>
        <li>Customer <strong>otomatis di-flag</strong> jika ada invoice terlambat > 30 hari.</li>
      </ol>
      <div style="margin-top:var(--ax-space-4);padding:var(--ax-space-3);background:color-mix(in oklab,var(--ax-viz-blue) 8%,transparent);border-radius:var(--ax-radius-sm);font-size:var(--ax-text-xs);color:var(--ax-text-strong);">
        <strong>Rumus:</strong><br>
        Nilai Tahunan = Tarif Bulanan x 12<br>
        Subtotal (DPP) = Total / 1.11<br>
        PPN = Total - DPP
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  var rateInput = document.getElementById('monthly_rate');
  var summaryAnnual = document.getElementById('summary_annual');
  var summaryPpn = document.getElementById('summary_ppn');
  var summaryDpp = document.getElementById('summary_dpp');

  function fmt(num) {
    return 'Rp ' + num.toLocaleString('id-ID', {maximumFractionDigits: 0});
  }

  function update() {
    var monthly = parseFloat(rateInput.value) || 0;
    var annual = monthly * 12;
    var ppn = annual * 0.11 / 12;
    var dpp = annual / 1.11 / 12;
    summaryAnnual.textContent = fmt(annual);
    summaryPpn.textContent = fmt(ppn);
    summaryDpp.textContent = fmt(dpp);
  }

  rateInput.addEventListener('input', update);
  update();
});
</script>
@endsection
