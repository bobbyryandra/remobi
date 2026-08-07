@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Payroll Item</h1>
      <p class="ax-page-head__subtitle">Ubah perhitungan gaji karyawan.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('payroll-items.update', $item) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="payroll_period_id">Periode <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="payroll_period_id" id="payroll_period_id" class="ax-input @error('payroll_period_id') ax-input--invalid @enderror" required>
            @foreach($payroll_periods as $p)
              <option value="{{ $p->id }}" {{ old('payroll_period_id', $item->payroll_period_id) == $p->id ? 'selected' : '' }}>{{ $p->periode }}</option>
            @endforeach
          </select>
          @error('payroll_period_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="employee_id">Karyawan <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="employee_id" id="employee_id" class="ax-input @error('employee_id') ax-input--invalid @enderror" required>
            @foreach($employees as $e)
              <option value="{{ $e->id }}" {{ old('employee_id', $item->employee_id) == $e->id ? 'selected' : '' }}>{{ $e->nama }} ({{ $e->nik }})</option>
            @endforeach
          </select>
          @error('employee_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="gaji_pokok">Gaji Pokok <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="gaji_pokok" id="gaji_pokok" class="ax-input @error('gaji_pokok') ax-input--invalid @enderror" value="{{ old('gaji_pokok', $item->gaji_pokok) }}" required min="0" x-format-number>
          @error('gaji_pokok')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tunjangan">Tunjangan</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="tunjangan" id="tunjangan" class="ax-input @error('tunjangan') ax-input--invalid @enderror" value="{{ old('tunjangan', $item->tunjangan) }}" min="0" x-format-number>
          @error('tunjangan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="bpjs_kesehatan">BPJS Kesehatan</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="bpjs_kesehatan" id="bpjs_kesehatan" class="ax-input @error('bpjs_kesehatan') ax-input--invalid @enderror" value="{{ old('bpjs_kesehatan', $item->bpjs_kesehatan) }}" min="0" x-format-number>
          @error('bpjs_kesehatan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="bpjs_ketenagakerjaan">BPJS Ketenagakerjaan</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="bpjs_ketenagakerjaan" id="bpjs_ketenagakerjaan" class="ax-input @error('bpjs_ketenagakerjaan') ax-input--invalid @enderror" value="{{ old('bpjs_ketenagakerjaan', $item->bpjs_ketenagakerjaan) }}" min="0" x-format-number>
          @error('bpjs_ketenagakerjaan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="pph">PPh</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="pph" id="pph" class="ax-input @error('pph') ax-input--invalid @enderror" value="{{ old('pph', $item->pph) }}" min="0" x-format-number>
          @error('pph')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="thr">THR</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="thr" id="thr" class="ax-input @error('thr') ax-input--invalid @enderror" value="{{ old('thr', $item->thr) }}" min="0" x-format-number>
          @error('thr')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="lembur">Lembur</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="lembur" id="lembur" class="ax-input @error('lembur') ax-input--invalid @enderror" value="{{ old('lembur', $item->lembur) }}" min="0" x-format-number>
          @error('lembur')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="potongan">Potongan</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" step="0.01" name="potongan" id="potongan" class="ax-input @error('potongan') ax-input--invalid @enderror" value="{{ old('potongan', $item->potongan) }}" min="0" x-format-number>
          @error('potongan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="catatan">Catatan</label>
          <textarea name="catatan" id="catatan" class="ax-input @error('catatan') ax-input--invalid @enderror" rows="3">{{ old('catatan', $item->catatan) }}</textarea>
          @error('catatan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('payroll-items.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection
