@extends('layouts.app')
@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Edit Template</h1>
      <p class="ax-page-head__subtitle">Ubah template notifikasi.</p>
    </div>
  </div>
</div>
<div class="ax-card">
  <div class="ax-card__body">
    <form action="{{ route('notification-templates.update', $notificationTemplate) }}" method="POST">
      @csrf @method('PUT')
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
        <div>
          <label class="ax-label" for="channel_id">Channel <span style="color:var(--ax-danger-500);">*</span></label>
          <select name="channel_id" id="channel_id" class="ax-input @error('channel_id') ax-input--invalid @enderror" required>
            @foreach($channels as $c)
              <option value="{{ $c->id }}" {{ old('channel_id',$notificationTemplate->channel_id)==$c->id?'selected':'' }}>{{ $c->name }}</option>
            @endforeach
          </select>
          @error('channel_id')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="name">Nama <span style="color:var(--ax-danger-500);">*</span></label>
          <input type="text" name="name" id="name" class="ax-input @error('name') ax-input--invalid @enderror" value="{{ old('name', $notificationTemplate->name) }}" required maxlength="100">
          @error('name')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div>
          <label class="ax-label" for="subject">Subjek</label>
          <input type="text" name="subject" id="subject" class="ax-input @error('subject') ax-input--invalid @enderror" value="{{ old('subject', $notificationTemplate->subject) }}" maxlength="255">
          @error('subject')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
        <div style="grid-column:1/-1;">
          <label class="ax-label" for="body">Body <span style="color:var(--ax-danger-500);">*</span></label>
          <textarea name="body" id="body" class="ax-input @error('body') ax-input--invalid @enderror" rows="5" required>{{ old('body', $notificationTemplate->body) }}</textarea>
          @error('body')<div style="color:var(--ax-danger-500);font-size:var(--ax-text-xs);margin-top:4px;">{{ $message }}</div>@enderror
        </div>
      </div>
      <div class="ax-cluster" style="gap:var(--ax-space-3);margin-top:var(--ax-space-5);padding-top:var(--ax-space-4);border-top:1px solid var(--ax-border);">
        <button type="submit" class="ax-btn ax-btn--primary"><svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12l5 5l10 -10"/></svg><span class="ax-btn__label">Update</span></button>
        <a href="{{ route('notification-templates.index') }}" class="ax-btn ax-btn--secondary"><span class="ax-btn__label">Batal</span></a>
      </div>
    </form>
  </div>
</div>
@endsection