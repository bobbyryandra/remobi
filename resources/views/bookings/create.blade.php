@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Tambah Booking</h1>
      <p class="ax-page-head__subtitle">Input transaksi penyewaan baru</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('bookings.store') }}" method="POST">
      @csrf

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">

        <div>
          <label class="ax-label" for="customer_id">Customer <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="customer_id" id="customer_id" class="ax-input @error('customer_id') ax-input--invalid @enderror" required>
            <option value="__new__" data-new-url="{{ route('customers.create') }}">➕ Buat Customer Baru…</option>
            <option value="" @selected(!old('customer_id'))>-- Pilih Customer --</option>
            @foreach($customers as $customer)
              <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                {{ $customer->nama }} ({{ $customer->telp ?? '-' }})
              </option>
            @endforeach
          </select>
          @error('customer_id')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="unit_id">Unit <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="unit_id" id="unit_id" class="ax-input @error('unit_id') ax-input--invalid @enderror" required>
            <option value="__new__" data-new-url="{{ route('units.create') }}">➕ Buat Unit Baru…</option>
            <option value="" @selected(!old('unit_id'))>-- Pilih Unit --</option>
            @foreach($units as $unit)
              <option value="{{ $unit->id }}" {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                {{ $unit->plat_nomor }} — {{ $unit->merk }} {{ $unit->model }}
              </option>
            @endforeach
          </select>
          @error('unit_id')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="driver_id">Driver</label>
          <select name="driver_id" id="driver_id" class="ax-input @error('driver_id') ax-input--invalid @enderror">
            <option value="__new__" data-new-url="{{ route('drivers.create') }}">➕ Buat Driver Baru…</option>
            <option value="" @selected(!old('driver_id'))>-- Tanpa Driver --</option>
            @foreach($drivers as $driver)
              <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                {{ $driver->nama }} ({{ $driver->no_sim }})
              </option>
            @endforeach
          </select>
          @error('driver_id')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="package_id">Paket</label>
          <select name="package_id" id="package_id" class="ax-input @error('package_id') ax-input--invalid @enderror">
            <option value="__new__" data-new-url="{{ route('packages.create') }}">➕ Buat Paket Baru…</option>
            <option value="" @selected(!old('package_id'))>-- Pilih Paket --</option>
            @foreach($packages as $package)
              <option value="{{ $package->id }}" {{ old('package_id') == $package->id ? 'selected' : '' }}>
                {{ $package->nama }} — Rp{{ number_format($package->tarif, 0, ',', '.') }}
              </option>
            @endforeach
          </select>
          @error('package_id')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="tipe">Tipe Sewa</label>
          <select name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror">
            <option value="">-- Pilih Tipe --</option>
            <option value="short_term" {{ old('tipe') == 'short_term' ? 'selected' : '' }}>Short Term</option>
            <option value="long_term" {{ old('tipe') == 'long_term' ? 'selected' : '' }}>Long Term</option>
          </select>
          @error('tipe')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="status">Status</label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror">
            <option value="">-- Pilih Status --</option>
            <option value="inquiry" {{ old('status') == 'inquiry' ? 'selected' : '' }}>Inquiry — Menunggu</option>
            <option value="booked" {{ old('status') == 'booked' ? 'selected' : '' }}>Booked — Terkonfirmasi</option>
            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
            <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ old('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
          </select>
          @error('status')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="tgl_mulai">Tgl Mulai</label>
          <input type="date" name="tgl_mulai" id="tgl_mulai"
            class="ax-input @error('tgl_mulai') ax-input--invalid @enderror"
            value="{{ old('tgl_mulai') }}">
          @error('tgl_mulai')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="tgl_selesai">Tgl Selesai</label>
          <input type="date" name="tgl_selesai" id="tgl_selesai"
            class="ax-input @error('tgl_selesai') ax-input--invalid @enderror"
            value="{{ old('tgl_selesai') }}">
          @error('tgl_selesai')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="tarif_per_hari">Tarif Per Hari</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="tarif_per_hari" id="tarif_per_hari"
            class="ax-input @error('tarif_per_hari') ax-input--invalid @enderror"
            value="{{ old('tarif_per_hari') }}" placeholder="0" x-format-number>
          @error('tarif_per_hari')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div>
          <label class="ax-label" for="dp">DP / Uang Muka</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" min="0" name="dp" id="dp"
            class="ax-input @error('dp') ax-input--invalid @enderror"
            value="{{ old('dp') }}" placeholder="0" x-format-number>
          @error('dp')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

        <div style="grid-column:1/-1;">
          <label class="ax-label" for="catatan">Catatan</label>
          <textarea name="catatan" id="catatan" class="ax-input @error('catatan') ax-input--invalid @enderror"
            rows="3" placeholder="Catatan tambahan">{{ old('catatan') }}</textarea>
          @error('catatan')
            <div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>
          @enderror
        </div>

      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary">
          <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg>
          <span class="ax-btn__label">Simpan</span>
        </button>
        <a href="{{ route('bookings.index') }}" class="ax-btn ax-btn--secondary">
          <span class="ax-btn__label">Batal</span>
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
