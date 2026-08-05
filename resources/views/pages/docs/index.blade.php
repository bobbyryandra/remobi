@extends('layouts.app')

@section('content')
<div x-data="{ active:'overview', copied:'' }">

        <div class="ax-page-head">
          <div class="ax-page-head__row">
            <div>
              <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
              <h1 class="ax-page-head__title">Playbook</h1>
              <p class="ax-page-head__subtitle">Dokumentasi lengkap sistem rental mobil — business process, modul, database, dan panduan operasional.</p>
            </div>
            <div class="ax-page-head__actions">
              <button type="button" class="ax-btn ax-btn--secondary ax-btn--pill">
                <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"/><path d="M12 8v4l3 3"/></svg>
                <span class="ax-btn__label">Changelog</span>
              </button>
              <button type="button" class="ax-btn ax-btn--primary">
                <svg class="ax-btn__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2 -2v-2"/><path d="M7 11l5 5l5 -5"/><path d="M12 4l0 12"/></svg>
                <span class="ax-btn__label">Download PDF</span>
              </button>
            </div>
          </div>
        </div>

        <div class="ax-dash-grid">

          <!-- ───────── TOC SIDEBAR (3) ───────── -->
          <aside class="ax-card ax-col--3" role="navigation" aria-label="On this page" style="align-self:start;position:sticky;top:var(--ax-space-5);">
            <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-4);">
              <div style="position:relative;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:11px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
                <input type="search" class="ax-input ax-input--sm" placeholder="Cari playbook…" style="padding-inline-start:34px;" aria-label="Search playbook">
              </div>

              <div>
                <div class="ax-label" style="margin-bottom:var(--ax-space-2);">Business Process</div>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:1px;">
                  <li><a href="#overview" @click="active='overview'" class="ax-cluster" :style="active==='overview' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Overview 4 Layer</a></li>
                  <li><a href="#layer-a" @click="active='layer-a'" class="ax-cluster" :style="active==='layer-a' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Layer A: Daily Rental</a></li>
                  <li><a href="#layer-b" @click="active='layer-b'" class="ax-cluster" :style="active==='layer-b' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Layer B: Fleet &amp; Finance</a></li>
                  <li><a href="#layer-c" @click="active='layer-c'" class="ax-cluster" :style="active==='layer-c' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Layer C: Procurement</a></li>
                  <li><a href="#vendor-layer" @click="active='vendor-layer'" class="ax-cluster" :style="active==='vendor-layer' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Vendor Layer</a></li>
                </ul>
              </div>

              <div>
                <div class="ax-label" style="margin-bottom:var(--ax-space-2);">Modul &amp; Role</div>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:1px;">
                  <li><a href="#modul-owner" @click="active='modul-owner'" class="ax-cluster" :style="active==='modul-owner' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Owner / Admin</a></li>
                  <li><a href="#modul-fo" @click="active='modul-fo'" class="ax-cluster" :style="active==='modul-fo' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Front Office &amp; Ops</a></li>
                  <li><a href="#modul-finance" @click="active='modul-finance'" class="ax-cluster" :style="active==='modul-finance' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Finance &amp; Vendor</a></li>
                </ul>
              </div>

              <div>
                <div class="ax-label" style="margin-bottom:var(--ax-space-2);">Fitur Khusus</div>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:1px;">
                  <li><a href="#ppn" @click="active='ppn'" class="ax-cluster" :style="active==='ppn' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">PPN 11%</a></li>
                  <li><a href="#risk" @click="active='risk'" class="ax-cluster" :style="active==='risk' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Customer Risk</a></li>
                  <li><a href="#gps" @click="active='gps'" class="ax-cluster" :style="active==='gps' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">GPS Tracking</a></li>
                  <li><a href="#pricing" @click="active='pricing'" class="ax-cluster" :style="active==='pricing' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Dynamic Pricing</a></li>
                </ul>
              </div>

              <div>
                <div class="ax-label" style="margin-bottom:var(--ax-space-2);">Database</div>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:1px;">
                  <li><a href="#db-master" @click="active='db-master'" class="ax-cluster" :style="active==='db-master' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Master Data</a></li>
                  <li><a href="#db-transaksi" @click="active='db-transaksi'" class="ax-cluster" :style="active==='db-transaksi' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Transaksi</a></li>
                </ul>
              </div>

              <div>
                <div class="ax-label" style="margin-bottom:var(--ax-space-2);">Roadmap</div>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:1px;">
                  <li><a href="#roadmap" @click="active='roadmap'" class="ax-cluster" :style="active==='roadmap' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Phase 1-6</a></li>
                  <li><a href="#tech-stack" @click="active='tech-stack'" class="ax-cluster" :style="active==='tech-stack' ? 'background:var(--ax-accent-wash);color:var(--ax-accent);' : 'color:var(--ax-text-muted);'" style="gap:var(--ax-space-2);padding:6px var(--ax-space-2);border-radius:var(--ax-radius-sm);text-decoration:none;font-size:var(--ax-text-sm);font-weight:var(--ax-weight-medium);">Tech Stack</a></li>
                </ul>
              </div>
            </div>
          </aside>

          <!-- ───────── DOC BODY (6) ───────── -->
          <div class="ax-col--6" style="display:flex;flex-direction:column;gap:var(--ax-space-6);min-width:0;">

            <!-- ░░ OVERVIEW ░░ -->
            <section class="ax-card ax-card--accent-edge" role="region" aria-label="Overview" id="overview">
              <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Business Process</span>
                <h2 style="font-family:var(--ax-font-display);font-size:var(--ax-text-2xl);font-weight:700;color:var(--ax-text-strong);line-height:1.2;">4 Core Layer Bisnis Rental</h2>
                <p style="color:var(--ax-text-muted);font-size:var(--ax-text-md);line-height:1.7;">Bisnis rental mobil punya 4 mesin yang jalan bersamaan. Tiap layer punya frekuensi, tujuan, dan output berbeda. Vendor bukan cycle terpisah — melainkan dimension yang cross-cutting ke semua layer.</p>

                <div class="g4" style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
                  <div class="nb" style="border:2px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <div style="font-family:var(--ax-font-mono);font-size:11px;font-weight:600;margin-bottom:6px;color:var(--ax-accent);">LAYER A</div>
                    <div style="font-family:var(--ax-font-display);font-size:20px;font-weight:700;margin-bottom:8px;">DAILY</div>
                    <div style="font-size:12px;color:var(--ax-text-muted);line-height:1.6;">
                      <b>Core engine.</b> Uang masuk tiap hari.<br>
                      Inquiry -> Booking -> Kontrak -> Serah Terima -> Sewa -> Kembali -> Settlement
                    </div>
                  </div>
                  <div class="nb" style="border:2px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <div style="font-family:var(--ax-font-mono);font-size:11px;font-weight:600;margin-bottom:6px;color:var(--ax-viz-violet);">LAYER B</div>
                    <div style="font-family:var(--ax-font-display);font-size:20px;font-weight:700;margin-bottom:8px;">PARALLEL</div>
                    <div style="font-size:12px;color:var(--ax-text-muted);line-height:1.6;">
                      <b>Jaga armada + keuangan.</b> Jalan di belakang layar.<br>
                      Maintenance, Service, Pajak, Finance harian -> bulanan
                    </div>
                  </div>
                  <div class="nb" style="border:2px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <div style="font-family:var(--ax-font-mono);font-size:11px;font-weight:600;margin-bottom:6px;color:var(--ax-viz-amber);">LAYER C</div>
                    <div style="font-family:var(--ax-font-display);font-size:20px;font-weight:700;margin-bottom:8px;">PERIODIK</div>
                    <div style="font-size:12px;color:var(--ax-text-muted);line-height:1.6;">
                      <b>Investasi armada.</b> Beli baru atau ganti lama.<br>
                      Evaluasi -> Survey -> Beli (cash/kredit) -> Disposal
                    </div>
                  </div>
                  <div class="nb" style="border:2px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <div style="font-family:var(--ax-font-mono);font-size:11px;font-weight:600;margin-bottom:6px;color:var(--ax-viz-emerald);">VENDOR</div>
                    <div style="font-family:var(--ax-font-display);font-size:20px;font-weight:700;margin-bottom:8px;">CROSS-CUT</div>
                    <div style="font-size:12px;color:var(--ax-text-muted);line-height:1.6;">
                      <b>Rent-to-rent.</b> Mempengaruhi semua layer.<br>
                      Booking vendor unit -> Vendor cost = COGS -> Settlement dual mode
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ LAYER A ░░ -->
            <section class="ax-card" role="region" aria-label="Layer A" id="layer-a">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Layer A</span><h2 class="ax-card__title">Daily Rental — Booking &amp; Operasional</h2><p class="ax-card__subtitle">Dari customer tanya harga sampai unit dikembalikan. Core engine bisnis.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">

                <h3 style="font-family:var(--ax-font-display);font-size:var(--ax-text-md);font-weight:600;color:var(--ax-text-strong);">Alur Booking</h3>
                <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);overflow:hidden;background:var(--ax-surface-subtle);">
                  <pre style="margin:0;padding:var(--ax-space-4);overflow-x:auto;font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);line-height:1.9;color:var(--ax-text);">
Inquiry -> Blacklist Check -> Cek Tanggal -> Pilih Paket -> Lock Unit -> Bayar DP -> Kontrak + PPN -> Serah Terima</pre>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Short-Term (Harian/Mingguan)</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Customer inquiry via chat/telp/walk-in</li>
                      <li>Blacklist check otomatis</li>
                      <li>Cek ketersediaan tanggal</li>
                      <li>Pilih paket: lepas kunci / dengan supir</li>
                      <li>Unit bisa OWNED atau VENDOR — auto-detect</li>
                      <li>Bayar DP 30-50% atau lunas</li>
                      <li>PPN 11% auto-calc di invoice</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Long-Term (Bulanan/Tahunan)</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Paket subscription</li>
                      <li>Pilih supir dedicated / lepas kunci kontrak</li>
                      <li>Lock unit + data customer + data perusahaan</li>
                      <li>Bayar deposit 1-2 bulan + bulan pertama</li>
                      <li>Kontrak sewa jangka panjang</li>
                      <li>PPN 11% per invoice bulanan</li>
                      <li>Tagihan auto-generate tiap tanggal 1</li>
                    </ul>
                  </div>
                </div>

                <h3 style="font-family:var(--ax-font-display);font-size:var(--ax-text-md);font-weight:600;color:var(--ax-text-strong);margin-top:var(--ax-space-2);">Operasional &amp; Pengembalian</h3>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Inspeksi Awal</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Input KM + BBM awal</li>
                      <li>Catat kerusakan existing</li>
                      <li>Upload foto 360 + video</li>
                      <li>Fuel policy: set kondisi BBM awal (full tank)</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Inspeksi Akhir</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Bandingkan kondisi awal vs akhir</li>
                      <li>Cek BBM akhir: hitung denda fuel</li>
                      <li>Hitung denda otomatis</li>
                      <li>Rusak parah: trigger Insurance Claim</li>
                      <li>Settlement + kembalikan jaminan</li>
                    </ul>
                  </div>
                </div>

                <div class="ax-alert ax-alert--info" role="note" style="margin:0;">
                  <span class="ax-alert__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9h.01"/><path d="M11 12h1v4h1"/><path d="M12 3a9 9 0 1 0 0 18a9 9 0 0 0 0 -18"/></svg></span>
                  <div class="ax-alert__content"><p class="ax-alert__title">Fuel Policy: Full-to-Full</p><p class="ax-alert__message">Standar industri rental Indonesia. Unit diserahterimakan full tank. Saat kembali, BBM harus full. Kalau kurang, hitung denda berdasarkan harga BBM x liter kurang + biaya admin.</p></div>
                </div>
              </div>
            </section>

            <!-- ░░ LAYER B ░░ -->
            <section class="ax-card" role="region" aria-label="Layer B" id="layer-b">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Layer B</span><h2 class="ax-card__title">Fleet &amp; Finance</h2><p class="ax-card__subtitle">Maintenance armada dan pencatatan keuangan. Jalan paralel dengan Layer A.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">

                <h3 style="font-family:var(--ax-font-display);font-size:var(--ax-text-md);font-weight:600;color:var(--ax-text-strong);">Maintenance per Unit</h3>
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;text-align:center;background:var(--ax-surface);">
                    <div style="font-family:var(--ax-font-display);font-size:24px;font-weight:700;">5-10K</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);margin-top:4px;"><b>KM</b><br>Service rutin: oli, filter</div>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;text-align:center;background:var(--ax-surface);">
                    <div style="font-family:var(--ax-font-display);font-size:24px;font-weight:700;">40K+</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);margin-top:4px;"><b>KM</b><br>Ganti ban + spooring</div>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;text-align:center;background:var(--ax-surface);">
                    <div style="font-family:var(--ax-font-display);font-size:24px;font-weight:700;">2 THN</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);margin-top:4px;"><b>ATAU LEMAH</b><br>Ganti accu</div>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;text-align:center;background:var(--ax-surface);">
                    <div style="font-family:var(--ax-font-display);font-size:24px;font-weight:700;">1 THN</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);margin-top:4px;"><b>PAJAK</b><br>Bayar pajak tahunan</div>
                  </div>
                </div>

                <h3 style="font-family:var(--ax-font-display);font-size:var(--ax-text-md);font-weight:600;color:var(--ax-text-strong);margin-top:var(--ax-space-2);">Finance &amp; Reporting</h3>
                <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);overflow:hidden;background:var(--ax-surface-subtle);">
                  <pre style="margin:0;padding:var(--ax-space-4);overflow-x:auto;font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);line-height:1.9;color:var(--ax-text);">
Pemasukan: Sewa + Denda + Extra Charge + PPN 11% = Akumulasi Harian
Pengeluaran: BBM + Cuci + Service + Vendor Cost + Insurance Claim = Akumulasi Harian</pre>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Laporan Bulanan (8 Output)</h4>
                    <ol style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
                      <li>Laba Rugi (incl vendor cost sebagai COGS)</li>
                      <li>Cashflow statement</li>
                      <li>Profit per Unit: owned vs vendor margin</li>
                      <li>Piutang aging report</li>
                      <li>Hutang Leasing summary</li>
                      <li>Vendor Payable aging</li>
                      <li>PPN Summary (Keluaran - Masukan)</li>
                      <li>Insurance Claim status</li>
                    </ol>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Akhir Bulan</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Payroll: Staff + Supir + Mekanik</li>
                      <li>Leasing: Cicilan unit kredit</li>
                      <li>Vendor Settlement: Bayar hutang vendor</li>
                      <li>Flag unit merugi -> Disposal (Layer C)</li>
                      <li>PPN: Hitung kurang/lebih bayar</li>
                    </ul>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ LAYER C ░░ -->
            <section class="ax-card" role="region" aria-label="Layer C" id="layer-c">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Layer C</span><h2 class="ax-card__title">Procurement &amp; Disposal</h2><p class="ax-card__subtitle">Investasi armada: beli unit baru atau jual unit lama.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">

                <h3 style="font-family:var(--ax-font-display);font-size:var(--ax-text-md);font-weight:600;color:var(--ax-text-strong);">Pembelian Armada Baru</h3>
                <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);overflow:hidden;background:var(--ax-surface-subtle);">
                  <pre style="margin:0;padding:var(--ax-space-4);overflow-x:auto;font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);line-height:1.9;color:var(--ax-text);">
Evaluasi -> Survey Dealer -> Test Drive -> Negosiasi -> Pilih Metode (Cash/Kredit)</pre>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Cash</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Bayar full harga</li>
                      <li>Terima unit + BPKB + STNK + faktur</li>
                      <li>Daftar asuransi: All Risk / TLO</li>
                      <li>Masuk inventory (ownership_type: owned)</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Kredit / Leasing</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Submit dokumen: NIB + NPWP + rekening koran</li>
                      <li>Credit analysis 1-3 minggu</li>
                      <li>DP + tenor + bunga + cicilan bulanan</li>
                      <li>BPKB ditahan leasing sampai lunas</li>
                    </ul>
                  </div>
                </div>

                <h3 style="font-family:var(--ax-font-display);font-size:var(--ax-text-md);font-weight:600;color:var(--ax-text-strong);margin-top:var(--ax-space-2);">Disposal Unit Lama</h3>
                <p style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.7;">Unit yang udah tua (umur ekonomis 5-8 tahun) dievaluasi. Tiga pilihan:</p>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <div style="font-weight:600;font-size:var(--ax-text-sm);margin-bottom:6px;">Keep</div>
                    <div style="font-size:12px;color:var(--ax-text-muted);">Lanjut operasi kalau unit masih sehat dan profit bagus.</div>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <div style="font-weight:600;font-size:var(--ax-text-sm);margin-bottom:6px;">Jual</div>
                    <div style="font-size:12px;color:var(--ax-text-muted);">Tentukan harga jual berdasarkan book value + kondisi. Pasang iklan atau tawar ke dealer.</div>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <div style="font-weight:600;font-size:var(--ax-text-sm);margin-bottom:6px;">Tukar Tambah</div>
                    <div style="font-size:12px;color:var(--ax-text-muted);">Cari unit pengganti yang lebih baru. Tukar dengan unit lama sebagai DP.</div>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ VENDOR LAYER ░░ -->
            <section class="ax-card" role="region" aria-label="Vendor Layer" id="vendor-layer">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Vendor Layer</span><h2 class="ax-card__title">Vendor Management (Rent-to-Rent)</h2><p class="ax-card__subtitle">Sewa unit dari vendor untuk rental harian/retail. BUKAN cycle terpisah — dimension cross-cutting.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Owned (Aset Perusahaan)</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Milik PT, dibeli cash atau kredit</li>
                      <li>Revenue 100% milik perusahaan</li>
                      <li>Margin 70-80%</li>
                      <li>PSAK: Aset tetap, depresiasi</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Vendor (Rent-to-Rent)</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Sewa dari vendor pihak ketiga</li>
                      <li>Vendor cost = persentase x tarif sewa</li>
                      <li>Margin 20-40%</li>
                      <li>PSAK: COGS, bukan aset. Hutang vendor.</li>
                    </ul>
                  </div>
                </div>

                <h3 style="font-family:var(--ax-font-display);font-size:var(--ax-text-md);font-weight:600;color:var(--ax-text-strong);">Vendor Lifecycle</h3>
                <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);overflow:hidden;background:var(--ax-surface-subtle);">
                  <pre style="margin:0;padding:var(--ax-space-4);overflow-x:auto;font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);line-height:1.9;color:var(--ax-text);">
Kontrak Vendor -> Unit Masuk Inventory -> Booking Customer -> Vendor Cost Calc -> Settlement -> Bayar Vendor</pre>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Settlement Per Booking</h4>
                    <p style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.6;">Saat booking selesai, settlement langsung dibuat. 1 booking = 1 settlement. Cocok untuk volume rendah, kontrol ketat.</p>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Settlement Bulanan</h4>
                    <p style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.6;">Semua booking vendor dalam 1 bulan diakumulasi. End of month: batch job bikin 1 settlement per vendor. Cocok untuk volume tinggi.</p>
                  </div>
                </div>

                <div class="ax-alert ax-alert--info" role="note" style="margin:0;">
                  <span class="ax-alert__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9h.01"/><path d="M11 12h1v4h1"/><path d="M12 3a9 9 0 1 0 0 18a9 9 0 0 0 0 -18"/></svg></span>
                  <div class="ax-alert__content"><p class="ax-alert__title">Contoh Vendor Cost</p><p class="ax-alert__message">Vendor A: 60% -> Sewa Rp500.000/hari -> Vendor cost Rp300.000 -> Margin Rp200.000. Persentase bisa diubah super admin kapan saja, berlaku untuk booking baru.</p></div>
                </div>
              </div>
            </section>

            <!-- ░░ MODUL: OWNER ░░ -->
            <section class="ax-card" role="region" aria-label="Modul Owner" id="modul-owner">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Role</span><h2 class="ax-card__title">Owner / Admin</h2><p class="ax-card__subtitle">Dashboard eksekutif. Lihat performa bisnis real-time dan ambil keputusan strategis.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Dashboard Utama</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Revenue hari ini, minggu ini, bulan ini</li>
                      <li>Unit available vs rented vs maintenance</li>
                      <li>Split: owned vs vendor units</li>
                      <li>Booking aktif + due hari ini</li>
                      <li>Piutang + Vendor payable outstanding</li>
                      <li>PPN terhutang bulan ini</li>
                      <li>Customer risk overview</li>
                      <li>GPS map: posisi real-time semua unit</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Akses Penuh</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Semua modul bisa diakses</li>
                      <li>Vendor management: kontrak, persentase, settlement</li>
                      <li>Procurement: approval beli unit baru</li>
                      <li>Disposal: evaluasi unit tua</li>
                      <li>Pengaturan sistem: user roles, master data</li>
                      <li>Export laporan PDF / Excel</li>
                    </ul>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ MODUL: FRONT OFFICE ░░ -->
            <section class="ax-card" role="region" aria-label="Modul Front Office" id="modul-fo">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Role</span><h2 class="ax-card__title">Front Office &amp; Operasional</h2><p class="ax-card__subtitle">Staff yang handle customer sehari-hari dan pastikan unit siap pakai.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Front Office</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Create/edit/cancel booking</li>
                      <li>Cek ketersediaan unit</li>
                      <li>Auto blacklist check</li>
                      <li>Auto-detect owned vs vendor</li>
                      <li>Generate kontrak PDF + PPN</li>
                      <li>Input pembayaran</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Serah Terima</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Inspeksi awal: KM, BBM, foto</li>
                      <li>Inspeksi akhir: bandingkan kondisi</li>
                      <li>Fuel policy: cek BBM, hitung denda</li>
                      <li>Hitung denda otomatis</li>
                      <li>Trigger Insurance Claim</li>
                      <li>Settlement + kembali jaminan</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Operasional</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Status board semua unit</li>
                      <li>Filter: owned vs vendor</li>
                      <li>Jadwal maintenance</li>
                      <li>GPS map real-time</li>
                      <li>Assign supir + conflict detection</li>
                      <li>Long-term monitoring</li>
                    </ul>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ MODUL: FINANCE ░░ -->
            <section class="ax-card" role="region" aria-label="Modul Finance" id="modul-finance">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Role</span><h2 class="ax-card__title">Finance &amp; Vendor Manager</h2><p class="ax-card__subtitle">Pencatatan keuangan, payroll, vendor settlement, dan generate laporan bulanan.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Finance</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Input pemasukan: sewa, denda, extra charge</li>
                      <li>Input pengeluaran: BBM, cuci, service, repair</li>
                      <li>Vendor cost auto-calc dari booking</li>
                      <li>Payroll: BPJS + PPh 21 + THR auto-calc</li>
                      <li>PPN: Keluaran - Masukan = Setor</li>
                      <li>Generate laporan bulanan</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Vendor Manager</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Kelola vendor master data (CRUD)</li>
                      <li>Kelola kontrak vendor (set persentase)</li>
                      <li>View settlements (outstanding / paid)</li>
                      <li>Bayar vendor (update status)</li>
                      <li>Vendor performance report</li>
                      <li>Vendor payable aging</li>
                    </ul>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ PPN ░░ -->
            <section class="ax-card" role="region" aria-label="PPN" id="ppn">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Fitur Khusus</span><h2 class="ax-card__title">PPN 11% Compliance</h2><p class="ax-card__subtitle">Sewa kendaraan = Jasa Kena Pajak (JKP). Wajib pungut PPN 11% dari total tarif sewa.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);overflow:hidden;background:var(--ax-surface-subtle);">
                  <pre style="margin:0;padding:var(--ax-space-4);overflow-x:auto;font-family:var(--ax-font-mono);font-size:var(--ax-text-xs);line-height:1.9;color:var(--ax-text);">
Tarif Sewa x PPN 11% = Total Invoice -> Faktur Pajak -> Setor ke Negara</pre>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Implementasi Database</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>bookings: ppn_rate, ppn_amount, total_amount</li>
                      <li>payments: ppn_amount, dasar_pengenaan_pajak</li>
                      <li>invoices: auto-generate DPP + PPN = Total</li>
                      <li>Faktur Pajak: generate NSFP</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Laporan PPN Bulanan</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>PPN Keluaran: total PPN dipungut</li>
                      <li>PPN Masukan: PPN dari pembelian</li>
                      <li>Kurang/Lebih Bayar</li>
                      <li>Export CSV siap upload e-Faktur</li>
                    </ul>
                  </div>
                </div>
                <div class="ax-alert ax-alert--warning" role="note" style="margin:0;">
                  <span class="ax-alert__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9v4"/><path d="M10.363 3.591l-8.106 13.534a1.914 1.914 0 0 0 1.636 2.871h16.214a1.914 1.914 0 0 0 1.636 -2.87l-8.106 -13.536a1.914 1.914 0 0 0 -3.274 0z"/><path d="M12 16h.01"/></svg></span>
                  <div class="ax-alert__content"><p class="ax-alert__title">Contoh Perhitungan</p><p class="ax-alert__message">Tarif sewa Rp500.000/hari x 3 hari = Rp1.500.000 (DPP). PPN 11% = Rp165.000. Total tagihan = Rp1.665.000.</p></div>
                </div>
              </div>
            </section>

            <!-- ░░ RISK ░░ -->
            <section class="ax-card" role="region" aria-label="Customer Risk" id="risk">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Fitur Khusus</span><h2 class="ax-card__title">Customer Risk &amp; Blacklist</h2><p class="ax-card__subtitle">Risk management untuk mencegah kerugian dari customer bermasalah.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;">
                  <div style="border:1px solid var(--ax-viz-emerald);border-radius:var(--ax-radius-md);padding:16px;text-align:center;background:var(--ax-surface);">
                    <div style="font-family:var(--ax-font-display);font-size:20px;font-weight:700;color:var(--ax-viz-emerald);">GOOD</div>
                    <div style="font-size:12px;color:var(--ax-text-muted);margin-top:6px;">Customer normal. Riwayat bersih. Booking otomatis approved.</div>
                  </div>
                  <div style="border:1px solid var(--ax-viz-amber);border-radius:var(--ax-radius-md);padding:16px;text-align:center;background:var(--ax-surface);">
                    <div style="font-family:var(--ax-font-display);font-size:20px;font-weight:700;color:var(--ax-viz-amber);">FLAGGED</div>
                    <div style="font-size:12px;color:var(--ax-text-muted);margin-top:6px;">Pernah telat bayar / rusak ringan. Butuh deposit lebih besar.</div>
                  </div>
                  <div style="border:1px solid var(--ax-danger-500);border-radius:var(--ax-radius-md);padding:16px;text-align:center;background:var(--ax-surface);">
                    <div style="font-family:var(--ax-font-display);font-size:20px;font-weight:700;color:var(--ax-danger-500);">BLACKLIST</div>
                    <div style="font-size:12px;color:var(--ax-text-muted);margin-top:6px;">Pernah bawa kabur unit / fraud. Booking DITOLAK otomatis.</div>
                  </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Trigger Otomatis</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Telat bayar 2x+ -> auto-flag ke FLAGGED</li>
                      <li>Kerusakan > Rp1jt -> auto-flag ke FLAGGED</li>
                      <li>Unit tidak kembali -> auto BLACKLIST</li>
                      <li>KTP tidak valid -> auto BLACKLIST</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Database</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>mst_customers: risk_score, risk_notes</li>
                      <li>customer_risk_logs: audit trail perubahan</li>
                      <li>blacklist_references: cross-check antar cabang</li>
                    </ul>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ GPS ░░ -->
            <section class="ax-card" role="region" aria-label="GPS" id="gps">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Fitur Khusus</span><h2 class="ax-card__title">GPS Tracking</h2><p class="ax-card__subtitle">Integrasi dengan provider GPS third-party. Bukan build sendiri — cukup API integration layer.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Fitur</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>Real-time location di map</li>
                      <li>Geofence: notif keluar area</li>
                      <li>History playback rute</li>
                      <li>Speed monitoring</li>
                      <li>Engine cut-off (emergency)</li>
                      <li>Fuel monitoring</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Database</h4>
                    <ul style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.7;padding-left:16px;margin:0;">
                      <li>gps_devices: unit_id, device_imei, provider</li>
                      <li>gps_tracking_logs: lat, lng, speed, fuel</li>
                      <li>gps_geofences: polygon, alert_on_exit</li>
                      <li>gps_alerts: geofence/speed/fuel/engine</li>
                    </ul>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ PRICING ░░ -->
            <section class="ax-card" role="region" aria-label="Dynamic Pricing" id="pricing">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Fitur Khusus</span><h2 class="ax-card__title">Dynamic Pricing &amp; Promo</h2><p class="ax-card__subtitle">Tarif sewa tidak flat sepanjang tahun. Peak season, corporate rate, promo, dan long-term discount.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:6px;">Seasonal Pricing</h4>
                    <ul style="font-size:12px;color:var(--ax-text-muted);line-height:1.6;padding-left:16px;margin:0;">
                      <li>Peak season: Lebaran, Natal (+30-50%)</li>
                      <li>Low season: weekday (-10-20%)</li>
                      <li>Event-based: konser, pameran (+20%)</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:6px;">Promo &amp; Discount</h4>
                    <ul style="font-size:12px;color:var(--ax-text-muted);line-height:1.6;padding-left:16px;margin:0;">
                      <li>Promo code: persentase / nominal</li>
                      <li>Early bird: booking 7+ hari diskon 10%</li>
                      <li>Long-term: 7+ hari diskon 15%</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:6px;">Corporate Rate</h4>
                    <ul style="font-size:12px;color:var(--ax-text-muted);line-height:1.6;padding-left:16px;margin:0;">
                      <li>Rate khusus per perusahaan</li>
                      <li>Volume discount: 10+ booking/bulan</li>
                      <li>Credit term: net 30</li>
                    </ul>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ DATABASE MASTER ░░ -->
            <section class="ax-card" role="region" aria-label="Database Master" id="db-master">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Database</span><h2 class="ax-card__title">Master Data</h2><p class="ax-card__subtitle">Tabel fondasi yang dirujuk oleh semua transaksi. 56 total tables (40 existing + 4 vendor + 12 v3).</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);overflow:hidden;">
                    <table class="ax-table ax-table--compact">
                      <thead><tr><th colspan="2" style="background:var(--ax-accent-wash);color:var(--ax-accent);">mst_customers</th></tr></thead>
                      <tbody>
                        <tr><td>id</td><td>PK, auto increment</td></tr>
                        <tr><td>nama</td><td>varchar(255)</td></tr>
                        <tr><td>no_ktp</td><td>varchar(32), unique</td></tr>
                        <tr><td>no_sim</td><td>varchar(32)</td></tr>
                        <tr><td>telp</td><td>varchar(20)</td></tr>
                        <tr><td>tipe</td><td>enum: individual, perusahaan</td></tr>
                        <tr><td>risk_score</td><td>enum: good, flagged, blacklist</td></tr>
                        <tr><td>risk_notes</td><td>text, nullable</td></tr>
                      </tbody>
                    </table>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);overflow:hidden;">
                    <table class="ax-table ax-table--compact">
                      <thead><tr><th colspan="2" style="background:var(--ax-viz-cyan);color:#fff;">mst_units</th></tr></thead>
                      <tbody>
                        <tr><td>id</td><td>PK</td></tr>
                        <tr><td>plat_nomor</td><td>varchar(20), unique</td></tr>
                        <tr><td>tipe</td><td>varchar(100)</td></tr>
                        <tr><td>harga_perolehan</td><td>decimal(12,2)</td></tr>
                        <tr><td>metode_beli</td><td>enum: cash, kredit</td></tr>
                        <tr><td>ownership_type</td><td>enum: owned, vendor</td></tr>
                        <tr><td>vendor_contract_id</td><td>FK -> vendor_contracts</td></tr>
                        <tr><td>status</td><td>enum: available, rented, maintenance, retired, sold</td></tr>
                        <tr><td>km_sekarang</td><td>int</td></tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ DATABASE TRANSAKSI ░░ -->
            <section class="ax-card" role="region" aria-label="Database Transaksi" id="db-transaksi">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Database</span><h2 class="ax-card__title">Transaksi &amp; Tabel Baru</h2><p class="ax-card__subtitle">Semua aktivitas dari 4 layer + fitur v3 tersimpan di sini.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;background:var(--ax-surface);">
                    <div style="font-weight:600;font-size:12px;margin-bottom:6px;">Layer A</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);line-height:1.6;">
                      bookings, payments, contracts, inspections, documents
                    </div>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;background:var(--ax-surface);">
                    <div style="font-weight:600;font-size:12px;margin-bottom:6px;">Layer B</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);line-height:1.6;">
                      maintenances, payroll_periods, employees, fuel_logs, fleet_schedules
                    </div>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;background:var(--ax-surface);">
                    <div style="font-weight:600;font-size:12px;margin-bottom:6px;">Layer C</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);line-height:1.6;">
                      insurance_policies, units, documents
                    </div>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;background:var(--ax-surface);">
                    <div style="font-weight:600;font-size:12px;margin-bottom:6px;">Vendor</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);line-height:1.6;">
                      vendors, vendor_contracts, vendor_settlements, vendor_settlement_items
                    </div>
                  </div>
                </div>
                <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
                  <div style="border:1px solid var(--ax-viz-amber);border-radius:var(--ax-radius-md);padding:12px;background:var(--ax-surface);">
                    <div style="font-weight:600;font-size:12px;margin-bottom:6px;color:var(--ax-viz-amber);">PPN</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);line-height:1.6;">
                      invoices, tax_reports
                    </div>
                  </div>
                  <div style="border:1px solid var(--ax-danger-500);border-radius:var(--ax-radius-md);padding:12px;background:var(--ax-surface);">
                    <div style="font-weight:600;font-size:12px;margin-bottom:6px;color:var(--ax-danger-500);">Risk</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);line-height:1.6;">
                      customer_risk_logs, blacklist_references
                    </div>
                  </div>
                  <div style="border:1px solid var(--ax-viz-cyan);border-radius:var(--ax-radius-md);padding:12px;background:var(--ax-surface);">
                    <div style="font-weight:600;font-size:12px;margin-bottom:6px;color:var(--ax-viz-cyan);">GPS</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);line-height:1.6;">
                      gps_devices, gps_tracking_logs, gps_geofences, gps_alerts
                    </div>
                  </div>
                  <div style="border:1px solid var(--ax-viz-violet);border-radius:var(--ax-radius-md);padding:12px;background:var(--ax-surface);">
                    <div style="font-weight:600;font-size:12px;margin-bottom:6px;color:var(--ax-viz-violet);">Pricing</div>
                    <div style="font-size:11px;color:var(--ax-text-muted);line-height:1.6;">
                      pricing_seasons, promo_codes, corporate_rates, booking_pricing
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ ROADMAP ░░ -->
            <section class="ax-card" role="region" aria-label="Roadmap" id="roadmap">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Roadmap</span><h2 class="ax-card__title">6 Phase Build</h2><p class="ax-card__subtitle">Phase 1-4 COMPLETE. Phase 5 Vendor APPROVED. Phase 6 v3 features di-planning.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <div style="display:grid;grid-template-columns:repeat(6,1fr);gap:8px;">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;text-align:center;background:var(--ax-surface);">
                    <div style="font-weight:700;font-size:12px;">P1</div>
                    <div style="font-size:10px;color:var(--ax-text-muted);">CORE</div>
                    <div style="font-size:10px;color:var(--ax-viz-emerald);font-weight:600;">DONE</div>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;text-align:center;background:var(--ax-surface);">
                    <div style="font-weight:700;font-size:12px;">P2</div>
                    <div style="font-size:10px;color:var(--ax-text-muted);">OPS</div>
                    <div style="font-size:10px;color:var(--ax-viz-emerald);font-weight:600;">DONE</div>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;text-align:center;background:var(--ax-surface);">
                    <div style="font-weight:700;font-size:12px;">P3</div>
                    <div style="font-size:10px;color:var(--ax-text-muted);">PAYROLL+CRM</div>
                    <div style="font-size:10px;color:var(--ax-viz-emerald);font-weight:600;">DONE</div>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:12px;text-align:center;background:var(--ax-surface);">
                    <div style="font-weight:700;font-size:12px;">P4</div>
                    <div style="font-size:10px;color:var(--ax-text-muted);">NOTIF+REPORT</div>
                    <div style="font-size:10px;color:var(--ax-viz-emerald);font-weight:600;">DONE</div>
                  </div>
                  <div style="border:1px solid var(--ax-viz-amber);border-radius:var(--ax-radius-md);padding:12px;text-align:center;background:var(--ax-surface);">
                    <div style="font-weight:700;font-size:12px;">P5</div>
                    <div style="font-size:10px;color:var(--ax-text-muted);">VENDOR</div>
                    <div style="font-size:10px;color:var(--ax-viz-amber);font-weight:600;">QUEUED</div>
                  </div>
                  <div style="border:1px solid var(--ax-viz-cyan);border-radius:var(--ax-radius-md);padding:12px;text-align:center;background:var(--ax-surface);">
                    <div style="font-weight:700;font-size:12px;">P6</div>
                    <div style="font-size:10px;color:var(--ax-text-muted);">v3</div>
                    <div style="font-size:10px;color:var(--ax-viz-cyan);font-weight:600;">PLAN</div>
                  </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--ax-space-4);">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Phase 5: Vendor (Next)</h4>
                    <ol style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
                      <li>Vendor master + kontrak CRUD</li>
                      <li>Unit ownership_type flag</li>
                      <li>Vendor cost auto-calc di booking</li>
                      <li>Settlement dual mode</li>
                      <li>Vendor payable + aging report</li>
                      <li>Dashboard: margin split</li>
                    </ol>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:var(--ax-space-4);background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:var(--ax-space-2);color:var(--ax-text-strong);">Phase 6: v3 Features</h4>
                    <ol style="font-size:var(--ax-text-xs);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
                      <li>PPN 11% — auto-calc, invoice, faktur pajak</li>
                      <li>Customer Risk — scoring, blacklist</li>
                      <li>Dynamic Pricing — seasonal, promo</li>
                      <li>Fuel Policy — full-to-full</li>
                      <li>Driver Conflict — double-book detection</li>
                      <li>Insurance Claim — workflow</li>
                      <li>GPS Tracking — third-party integration</li>
                      <li>Online Portal — customer booking web</li>
                    </ol>
                  </div>
                </div>
              </div>
            </section>

            <!-- ░░ TECH STACK ░░ -->
            <section class="ax-card" role="region" aria-label="Tech Stack" id="tech-stack">
              <div class="ax-card__header"><div class="ax-card__titles"><span class="ax-card__eyebrow">Teknologi</span><h2 class="ax-card__title">Tech Stack</h2><p class="ax-card__subtitle">Teknologi yang digunakan untuk membangun sistem rental mobil.</p></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-4);">
                <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;">
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:6px;">Backend</h4>
                    <ul style="font-size:12px;color:var(--ax-text-muted);line-height:1.6;padding-left:16px;margin:0;">
                      <li>Laravel 13</li>
                      <li>PHP 8.5</li>
                      <li>MySQL (prod) / SQLite (dev)</li>
                      <li>32 models, 18 controllers</li>
                      <li>151+ routes</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:6px;">Frontend</h4>
                    <ul style="font-size:12px;color:var(--ax-text-muted);line-height:1.6;padding-left:16px;margin:0;">
                      <li>Blade + Tailwind v4</li>
                      <li>Vireo Admin Template</li>
                      <li>Alpine.js</li>
                      <li>ApexCharts / Chart.js</li>
                      <li>108 views</li>
                    </ul>
                  </div>
                  <div style="border:1px solid var(--ax-border);border-radius:var(--ax-radius-md);padding:16px;background:var(--ax-surface);">
                    <h4 style="font-size:var(--ax-text-sm);font-weight:600;margin-bottom:6px;">Infrastructure</h4>
                    <ul style="font-size:12px;color:var(--ax-text-muted);line-height:1.6;padding-left:16px;margin:0;">
                      <li>Vite (asset bundling)</li>
                      <li>GPS: third-party API</li>
                      <li>VPS / shared hosting</li>
                      <li>40+56 = 56 tables</li>
                    </ul>
                  </div>
                </div>
              </div>
            </section>

          </div>

          <!-- ───────── RAIL (3) ───────── -->
          <aside class="ax-col--3" style="display:flex;flex-direction:column;gap:var(--ax-space-6);min-width:0;">

            <section class="ax-card" role="region" aria-label="Quick Stats" style="align-self:start;position:sticky;top:var(--ax-space-5);">
              <div class="ax-card__header"><div class="ax-card__titles"><h2 class="ax-card__title">Quick Stats</h2></div></div>
              <div class="ax-card__body" style="padding-top:0;display:flex;flex-direction:column;gap:var(--ax-space-3);">
                <div class="ax-cluster" style="justify-content:space-between;"><span style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);">Total Tables</span><span class="ax-num" style="font-weight:600;">56</span></div>
                <div class="ax-cluster" style="justify-content:space-between;"><span style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);">Phase Complete</span><span class="ax-num" style="font-weight:600;color:var(--ax-viz-emerald);">4 / 6</span></div>
                <div class="ax-cluster" style="justify-content:space-between;"><span style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);">Views</span><span class="ax-num" style="font-weight:600;">108</span></div>
                <div class="ax-cluster" style="justify-content:space-between;"><span style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);">Routes</span><span class="ax-num" style="font-weight:600;">151+</span></div>
              </div>
            </section>

            <section class="ax-card ax-card--accent-edge" role="region" aria-label="Need help">
              <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);text-align:center;">
                <span class="ax-avatar ax-avatar--lg ax-avatar--squircle" style="background:var(--ax-accent-wash);color:var(--ax-accent);margin:0 auto;"><svg class="ax-avatar__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 9h8"/><path d="M8 13h6"/><path d="M5 5h14a1 1 0 0 1 1 1v9a1 1 0 0 1 -1 1h-7l-4 4v-4h-3a1 1 0 0 1 -1 -1v-9a1 1 0 0 1 1 -1"/></svg></span>
                <h3 style="font-family:var(--ax-font-display);font-size:var(--ax-text-md);font-weight:600;color:var(--ax-text-strong);">Butuh bantuan?</h3>
                <p style="color:var(--ax-text-muted);font-size:var(--ax-text-sm);line-height:1.55;">Playbook ini selalu diupdate sesuai perkembangan sistem.</p>
                <a href="/pengaturan" class="ax-btn ax-btn--primary ax-btn--block"><span class="ax-btn__label">Hubungi Admin</span></a>
              </div>
            </section>
          </aside>

        </div>
</div>
@endsection
