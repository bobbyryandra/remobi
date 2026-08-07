@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Karyawan</h1>
      <p class="ax-page-head__subtitle">Ubah data karyawan.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('employees.update', $employee) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="nik">NIK <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="nik" id="nik" class="ax-input @error('nik') ax-input--invalid @enderror" value="{{ old('nik', $employee->nik) }}" required maxlength="20">
          @error('nik')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="nama">Nama <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="nama" id="nama" class="ax-input @error('nama') ax-input--invalid @enderror" value="{{ old('nama', $employee->nama) }}" required>
          @error('nama')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="jabatan">Jabatan</label>
          <input type="text" name="jabatan" id="jabatan" class="ax-input @error('jabatan') ax-input--invalid @enderror" value="{{ old('jabatan', $employee->jabatan) }}">
          @error('jabatan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tipe">Tipe <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="tipe" id="tipe" class="ax-input @error('tipe') ax-input--invalid @enderror" required>
            <option value="staff" {{ old('tipe', $employee->tipe) == 'staff' ? 'selected' : '' }}>Staff</option>
            <option value="supir" {{ old('tipe', $employee->tipe) == 'supir' ? 'selected' : '' }}>Supir</option>
            <option value="mekanik" {{ old('tipe', $employee->tipe) == 'mekanik' ? 'selected' : '' }}>Mekanik</option>
          </select>
          @error('tipe')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="gaji_pokok">Gaji Pokok <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="gaji_pokok" id="gaji_pokok" class="ax-input @error('gaji_pokok') ax-input--invalid @enderror" value="{{ old('gaji_pokok', $employee->gaji_pokok) }}" required min="0" x-format-number>
          @error('gaji_pokok')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tunjangan">Tunjangan</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="tunjangan" id="tunjangan" class="ax-input @error('tunjangan') ax-input--invalid @enderror" value="{{ old('tunjangan', $employee->tunjangan ?? 0) }}" min="0" x-format-number>
          @error('tunjangan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="bpjs_kesehatan">BPJS Kesehatan</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="bpjs_kesehatan" id="bpjs_kesehatan" class="ax-input @error('bpjs_kesehatan') ax-input--invalid @enderror" value="{{ old('bpjs_kesehatan', $employee->bpjs_kesehatan ?? 0) }}" min="0" x-format-number>
          @error('bpjs_kesehatan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="bpjs_ketenagakerjaan">BPJS Ketenagakerjaan</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="bpjs_ketenagakerjaan" id="bpjs_ketenagakerjaan" class="ax-input @error('bpjs_ketenagakerjaan') ax-input--invalid @enderror" value="{{ old('bpjs_ketenagakerjaan', $employee->bpjs_ketenagakerjaan ?? 0) }}" min="0" x-format-number>
          @error('bpjs_ketenagakerjaan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="pph_per_bulan">PPH per Bulan</label>
          <input type="text" inputmode="numeric" pattern="[0-9.]*" name="pph_per_bulan" id="pph_per_bulan" class="ax-input @error('pph_per_bulan') ax-input--invalid @enderror" value="{{ old('pph_per_bulan', $employee->pph_per_bulan ?? 0) }}" min="0" x-format-number>
          @error('pph_per_bulan')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="npwp">NPWP</label>
          <input type="text" name="npwp" id="npwp" class="ax-input @error('npwp') ax-input--invalid @enderror" value="{{ old('npwp', $employee->npwp) }}" maxlength="20">
          @error('npwp')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="status">Status <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="status" id="status" class="ax-input @error('status') ax-input--invalid @enderror" required>
            <option value="aktif" {{ old('status', $employee->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ old('status', $employee->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
          </select>
          @error('status')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_masuk">Tanggal Masuk</label>
          <input type="date" name="tgl_masuk" id="tgl_masuk" class="ax-input @error('tgl_masuk') ax-input--invalid @enderror" value="{{ old('tgl_masuk', $employee->tgl_masuk ? $employee->tgl_masuk->format('Y-m-d') : '') }}">
          @error('tgl_masuk')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="tgl_keluar">Tanggal Keluar</label>
          <input type="date" name="tgl_keluar" id="tgl_keluar" class="ax-input @error('tgl_keluar') ax-input--invalid @enderror" value="{{ old('tgl_keluar', $employee->tgl_keluar ? $employee->tgl_keluar->format('Y-m-d') : '') }}">
          @error('tgl_keluar')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('employees.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection