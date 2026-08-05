@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Tambah User</h1>
      <p class="ax-page-head__subtitle">Buat akun pengguna baru.</p>
    </div>
  </div>
</div>

<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('users.store') }}" method="POST">
      @csrf
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="name">Nama <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="name" id="name" class="ax-input @error('name') ax-input--invalid @enderror" value="{{ old('name') }}" required>
          @error('name')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="email">Email <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="email" name="email" id="email" class="ax-input @error('email') ax-input--invalid @enderror" value="{{ old('email') }}" required>
          @error('email')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="role">Role <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="role" id="role" class="ax-input @error('role') ax-input--invalid @enderror" required>
            <option value="">-- Pilih Role --</option>
            <option value="superadmin" {{ old('role') == 'superadmin' ? 'selected' : '' }}>Superadmin</option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="operator" {{ old('role') == 'operator' ? 'selected' : '' }}>Operator</option>
            <option value="cs" {{ old('role') == 'cs' ? 'selected' : '' }}>Customer Service</option>
          </select>
          @error('role')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="phone">Telepon</label>
          <input type="text" name="phone" id="phone" class="ax-input" value="{{ old('phone') }}">
        </div>
        <div>
          <label class="ax-label" for="password">Password <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="password" name="password" id="password" class="ax-input @error('password') ax-input--invalid @enderror" required>
          @error('password')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="password_confirmation">Konfirmasi Password <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="password" name="password_confirmation" id="password_confirmation" class="ax-input" required>
        </div>
        <div>
          <label class="ax-label" for="status">Status <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="status" id="status" class="ax-input" required>
            <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
          </select>
        </div>
      </div>
      <div style="margin-top:var(--ax-space-5);display:flex;gap:var(--ax-space-2);">
        <a href="{{ route('users.index') }}" class="ax-btn ax-btn--ghost">Batal</a>
        <button type="submit" class="ax-btn ax-btn--primary">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection