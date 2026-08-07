@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Penawaran</h1>
      <p class="ax-page-head__subtitle">{{ $quotation->no_quotation }}</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('quotations.update', $quotation) }}" method="POST" id="quotationForm">
      @csrf @method('PUT')

      {{-- Section: Nomor & Status --}}
      <h2 style="font-size:var(--ax-text-sm);font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--ax-text-muted);margin-bottom:var(--ax-space-3);">Informasi Penawaran</h2>
      <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:var(--ax-space-4);margin-bottom:var(--ax-space-5);">
        <div>
          <label class="ax-label" for="no_quotation">No. Penawaran <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="no_quotation" id="no_quotation" class="ax-input @error('no_quotation') ax-input--invalid @enderror" value="{{ old('no_quotation', $quotation->no_quotation) }}" required maxlength="50">
          @error('no_quotation')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="status">Status <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror" required>
            <option value="draft" {{ old('status',$quotation->status)=='draft'?'selected':'' }}>Draft</option>
            <option value="sent" {{ old('status',$quotation->status)=='sent'?'selected':'' }}>Terkirim</option>
            <option value="accepted" {{ old('status',$quotation->status)=='accepted'?'selected':'' }}>Diterima</option>
            <option value="rejected" {{ old('status',$quotation->status)=='rejected'?'selected':'' }}>Ditolak</option>
            <option value="expired" {{ old('status',$quotation->status)=='expired'?'selected':'' }}>Kedaluwarsa</option>
          </select>
          @error('status')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="valid_until">Berlaku Sampai</label>
          <input type="date" name="valid_until" id="valid_until" class="ax-input @error('valid_until') ax-input--invalid @enderror" value="{{ old('valid_until', $quotation->valid_until?->format('Y-m-d')) }}">
          @error('valid_until')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>

      {{-- Section: Customer --}}
      <h2 style="font-size:var(--ax-text-sm);font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--ax-text-muted);margin-bottom:var(--ax-space-3);">Data Customer</h2>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);margin-bottom:var(--ax-space-5);">
        <div>
          <label class="ax-label" for="customer_id">Pilih dari Database</label>
          <select name="customer_id" id="customer_id" class="ax-input" data-customer-select>
            <option value="">-- Customer Baru / Manual --</option>
            @foreach($customers as $c)
              <option value="{{ $c->id }}" data-nama="{{ e($c->nama) }}" data-perusahaan="{{ e($c->perusahaan) }}" data-telp="{{ e($c->telp) }}" {{ old('customer_id',$quotation->customer_id)==$c->id?'selected':'' }}>{{ $c->nama }}@if($c->perusahaan) ({{ $c->perusahaan }})@endif</option>
            @endforeach
          </select>
        </div>
        <div></div>
        <div>
          <label class="ax-label" for="nama_customer">Nama Customer</label>
          <input type="text" name="nama_customer" id="nama_customer" class="ax-input @error('nama_customer') ax-input--invalid @enderror" value="{{ old('nama_customer', $quotation->nama_customer) }}" maxlength="255">
          @error('nama_customer')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="perusahaan">Perusahaan</label>
          <input type="text" name="perusahaan" id="perusahaan" class="ax-input @error('perusahaan') ax-input--invalid @enderror" value="{{ old('perusahaan', $quotation->perusahaan) }}" maxlength="255">
          @error('perusahaan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="telp_customer">No. Telepon</label>
          <input type="text" name="telp_customer" id="telp_customer" class="ax-input @error('telp_customer') ax-input--invalid @enderror" value="{{ old('telp_customer', $quotation->telp_customer) }}" maxlength="50">
          @error('telp_customer')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="email_customer">Email</label>
          <input type="email" name="email_customer" id="email_customer" class="ax-input @error('email_customer') ax-input--invalid @enderror" value="{{ old('email_customer', $quotation->email_customer) }}" maxlength="255">
          @error('email_customer')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>

      {{-- Section: Kendaraan & Periode --}}
      <h2 style="font-size:var(--ax-text-sm);font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--ax-text-muted);margin-bottom:var(--ax-space-3);">Kendaraan & Periode</h2>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);margin-bottom:var(--ax-space-5);">
        <div>
          <label class="ax-label" for="unit_id">Pilih Unit dari Database</label>
          <select name="unit_id" id="unit_id" class="ax-input" data-unit-select>
            <option value="">-- Manual / Unit Lain --</option>
            @foreach($units as $u)
              <option value="{{ $u->id }}" data-nama="{{ e(trim(($u->merk ?? '') . ' ' . ($u->model ?? ''))) }}" data-plat="{{ e($u->plat_nomor) }}" data-tarif="{{ '0' }}" {{ old('unit_id',$quotation->unit_id)==$u->id?'selected':'' }}>{{ $u->plat_nomor }} - {{ $u->merk }} {{ $u->model }}</option>
            @endforeach
          </select>
        </div>
        <div></div>
        <div>
          <label class="ax-label" for="nama_unit">Nama Kendaraan</label>
          <input type="text" name="nama_unit" id="nama_unit" class="ax-input @error('nama_unit') ax-input--invalid @enderror" value="{{ old('nama_unit', $quotation->nama_unit) }}" maxlength="255" placeholder="Contoh: Toyota Avanza 2024">
          @error('nama_unit')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="plat_nomor">Plat Nomor</label>
          <input type="text" name="plat_nomor" id="plat_nomor" class="ax-input @error('plat_nomor') ax-input--invalid @enderror" value="{{ old('plat_nomor', $quotation->plat_nomor) }}" maxlength="50">
          @error('plat_nomor')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tipe">Tipe Sewa <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror" required>
            <option value="short_term" {{ old('tipe',$quotation->tipe)=='short_term'?'selected':'' }}>Short Term</option>
            <option value="long_term" {{ old('tipe',$quotation->tipe)=='long_term'?'selected':'' }}>Long Term</option>
          </select>
          @error('tipe')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div></div>
        <div>
          <label class="ax-label" for="tgl_mulai">Tanggal Mulai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tgl_mulai" id="tgl_mulai" class="ax-input @error('tgl_mulai') ax-input--invalid @enderror" value="{{ old('tgl_mulai', $quotation->tgl_mulai?->format('Y-m-d')) }}" required>
          @error('tgl_mulai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_selesai">Tanggal Selesai <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="date" name="tgl_selesai" id="tgl_selesai" class="ax-input @error('tgl_selesai') ax-input--invalid @enderror" value="{{ old('tgl_selesai', $quotation->tgl_selesai?->format('Y-m-d')) }}" required>
          @error('tgl_selesai')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>

      {{-- Section: Pricing --}}
      <h2 style="font-size:var(--ax-text-sm);font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--ax-text-muted);margin-bottom:var(--ax-space-3);">Rincian Harga</h2>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);margin-bottom:var(--ax-space-5);">
        <div>
          <label class="ax-label" for="tarif_per_hari">Tarif per Hari <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="tarif_per_hari" id="tarif_per_hari" class="ax-input @error('tarif_per_hari') ax-input--invalid @enderror" value="{{ old('tarif_per_hari', $quotation->tarif_per_hari) }}" required min="0" x-format-number>
          @error('tarif_per_hari')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="ppn_rate">PPN Rate (%) <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="ppn_rate" id="ppn_rate" class="ax-input @error('ppn_rate') ax-input--invalid @enderror" value="{{ old('ppn_rate', $quotation->ppn_rate) }}" required min="0" max="100" x-format-number>
          @error('ppn_rate')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="extra_charge">Biaya Tambahan</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="extra_charge" id="extra_charge" class="ax-input @error('extra_charge') ax-input--invalid @enderror" value="{{ old('extra_charge', $quotation->extra_charge) }}" min="0" x-format-number>
          @error('extra_charge')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="extra_charge_desc">Keterangan Biaya Tambahan</label>
          <input type="text" name="extra_charge_desc" id="extra_charge_desc" class="ax-input @error('extra_charge_desc') ax-input--invalid @enderror" value="{{ old('extra_charge_desc', $quotation->extra_charge_desc) }}" maxlength="500" placeholder="Contoh: Antar jemput bandara">
          @error('extra_charge_desc')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="discount">Diskon</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="discount" id="discount" class="ax-input @error('discount') ax-input--invalid @enderror" value="{{ old('discount', $quotation->discount) }}" min="0" x-format-number>
          @error('discount')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>

      {{-- Live preview --}}
      <div style="background:var(--ax-surface-subtle);border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);margin-bottom:var(--ax-space-5);">
        <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:var(--ax-space-3);">
          <div>
            <div style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);">Durasi (otomatis)</div>
            <div class="ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-lg);font-weight:700;" id="previewDurasi">1 hari</div>
          </div>
          <div>
            <div style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);">Subtotal</div>
            <div class="ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-lg);font-weight:700;" id="previewSubtotal">Rp0</div>
          </div>
          <div>
            <div style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);">PPN</div>
            <div class="ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-lg);font-weight:700;" id="previewPpn">Rp0</div>
          </div>
          <div>
            <div style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);">Total</div>
            <div class="ax-num" style="font-family:var(--ax-font-mono);font-size:var(--ax-text-xl);font-weight:800;color:var(--ax-text-strong);" id="previewTotal">Rp0</div>
          </div>
        </div>
      </div>

      {{-- Section: Catatan & Syarat --}}
      <h2 style="font-size:var(--ax-text-sm);font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:var(--ax-text-muted);margin-bottom:var(--ax-space-3);">Catatan & Syarat</h2>
      <div style="display:grid;grid-template-columns:1fr;gap:var(--ax-space-4);margin-bottom:var(--ax-space-5);">
        <div>
          <label class="ax-label" for="catatan">Catatan</label>
          <textarea name="catatan" id="catatan" class="ax-input @error('catatan') ax-input--invalid @enderror" rows="2" maxlength="1000">{{ old('catatan', $quotation->catatan) }}</textarea>
          @error('catatan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="syarat_ketentuan">Syarat & Ketentuan (tampil di PDF)</label>
          <textarea name="syarat_ketentuan" id="syarat_ketentuan" class="ax-input @error('syarat_ketentuan') ax-input--invalid @enderror" rows="4" maxlength="3000">{{ old('syarat_ketentuan', $quotation->syarat_ketentuan) }}</textarea>
          @error('syarat_ketentuan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('quotations.show', $quotation) }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>

<script>
document.querySelector('[data-customer-select]')?.addEventListener('change', function() {
  const opt = this.selectedOptions[0];
  if (!opt || !opt.dataset.nama) return;
  document.getElementById('nama_customer').value  = opt.dataset.nama || '';
  document.getElementById('perusahaan').value     = opt.dataset.perusahaan || '';
  document.getElementById('telp_customer').value  = opt.dataset.telp || '';
});

document.querySelector('[data-unit-select]')?.addEventListener('change', function() {
  const opt = this.selectedOptions[0];
  if (!opt || !opt.dataset.nama) return;
  document.getElementById('nama_unit').value  = opt.dataset.nama || '';
  document.getElementById('plat_nomor').value = opt.dataset.plat || '';
});

function fmt(n) { return 'Rp' + Math.round(n).toLocaleString('id-ID'); }

function updatePreview() {
  const mulai   = document.getElementById('tgl_mulai').value;
  const selesai = document.getElementById('tgl_selesai').value;
  const tarif   = parseFloat(document.getElementById('tarif_per_hari').value) || 0;
  const ppnRate = parseFloat(document.getElementById('ppn_rate').value) || 0;
  const extra   = parseFloat(document.getElementById('extra_charge').value) || 0;
  const disc    = parseFloat(document.getElementById('discount').value) || 0;

  let durasi = 1;
  if (mulai && selesai) {
    const d1 = new Date(mulai);
    const d2 = new Date(selesai);
    durasi = Math.max(1, Math.round((d2 - d1) / 86400000) + 1);
  }

  const subtotal = tarif * durasi;
  const net = subtotal + extra - disc;
  const ppn = net * (ppnRate / 100);
  const total = net + ppn;

  document.getElementById('previewDurasi').textContent   = durasi + ' hari';
  document.getElementById('previewSubtotal').textContent = fmt(subtotal);
  document.getElementById('previewPpn').textContent      = fmt(ppn);
  document.getElementById('previewTotal').textContent    = fmt(total);
}

['tgl_mulai','tgl_selesai','tarif_per_hari','ppn_rate','extra_charge','discount'].forEach(function(id) {
  document.getElementById(id)?.addEventListener('input', updatePreview);
});
updatePreview();
</script>
@endsection
