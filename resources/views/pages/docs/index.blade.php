@extends('layouts.app')

@section('content')
<div class="ax-page-head">
  <div class="ax-page-head__row">
    <div>
      <nav class="ax-breadcrumb" data-ax-breadcrumb aria-label="Breadcrumb"></nav>
      <h1 class="ax-page-head__title">Panduan Pengguna</h1>
      <p class="ax-page-head__subtitle">Cara menggunakan sistem Remobi Rental Mobil — langkah demi langkah untuk setiap modul</p>
    </div>
  </div>
</div>

<div class="ax-dash-grid" style="gap:var(--ax-space-4);">

  {{-- SEARCH BOX --}}
  <div class="ax-col--12">
    <div style="position:relative;">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:12px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--ax-text-subtle);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
      <input type="search" class="ax-input" placeholder="Cari panduan…" id="guideSearch" aria-label="Cari panduan" style="padding-inline-start:38px;" oninput="filterGuides()">
    </div>
  </div>

  {{-- 1 · BOOKING & RENTAL --}}
  <div class="ax-col--4" id="guide-booking" data-section="booking">
    <section class="ax-card h-full" role="region" aria-label="Booking & Rental">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Layer A</span>
          <h2 class="ax-card__title">Booking &amp; Rental</h2>
          <p class="ax-card__subtitle">Dari customer tanya harga sampai unit kembali</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Short-Term (Harian/Mingguan)</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Customer tanya harga via chat/telp/walk-in</li>
            <li>Cek ketersediaan tanggal di menu Booking → Calendar</li>
            <li>Pilih paket: harian/mingguan, lepas kunci atau dengan supir</li>
            <li>Klik <b>Create Booking</b>, isi data customer + unit + durasi</li>
            <li>Bayar DP 30-50% atau lunas via Midtrans</li>
            <li>Invoice dan kontrak otomatis ter-generate</li>
            <li>Serah terima unit: input KM + BBM + foto kondisi di <b>Serah Terima</b></li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Long-Term (Bulanan/Tahunan)</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Pilih paket bulanan/tahunan di menu Paket</li>
            <li>Pilih supir dedicated atau lepas kunci</li>
            <li>Lock unit + isi data customer + perusahaan</li>
            <li>Bayar deposit 1-2 bulan + bulan pertama</li>
            <li>Kontrak sewa jangka panjang otomatis terbuat</li>
            <li>Invoice bulanan auto-generate setiap tanggal 1</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Pengembalian Unit</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Buka booking → klik <b>Return</b> atau Create Inspection (akhir)</li>
            <li>Input KM akhir + BBM akhir</li>
            <li>Perbandingan kondisi awal vs akhir otomatis terlihat</li>
            <li>Denda BBM dihitung otomatis jika tidak full</li>
            <li>Kerusakan parah → klik <b>Create Insurance Claim</b></li>
            <li>Settlement: kembalikan jaminan + invoicelunasan</li>
          </ol>
        </div>

        <div class="ax-alert ax-alert--info" role="note" style="margin:0;">
          <span class="ax-alert__icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9h.01"/><path d="M11 12h1v4h1"/><path d="M12 3a9 9 0 1 0 0 18a9 9 0 0 0 0 -18"/></svg></span>
          <div class="ax-alert__content"><p class="ax-alert__title">Fuel Policy: Full-to-Full</p><p class="ax-alert__message">Unit diserahterimakan full tank. Saat kembali, BBM harus full. Kalau kurang, hitung denda otomatis.</p></div>
        </div>

      </div>
    </section>
  </div>

  {{-- 2 · VEHICLE & FLEET --}}
  <div class="ax-col--4" id="guide-fleet" data-section="fleet">
    <section class="ax-card h-full" role="region" aria-label="Armada & Supir">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Layer A</span>
          <h2 class="ax-card__title">Armada &amp; Supir</h2>
          <p class="ax-card__subtitle">Kelola unit kendaraan dan data pengemudi</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Tambah Unit Baru</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Buka menu Armada → klik <b>Tambah Unit</b></li>
            <li>Isi: merk, model, tahun, plat nomor, warna, harga perolehan</li>
            <li>Pilih metode beli: cash atau kredit</li>
            <li>Tipe kepemilikan: Owned (perusahaan) atau Vendor (rent-to-rent)</li>
            <li>Status awal: Available</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Maintenance</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Buka menu Armada → pilih unit → tab <b>Maintenance</b></li>
            <li>Klik <b>Tambah Maintenance</b>, isi tipe + KM + biaya + bengkel</li>
            <li>Status unit otomatis jadi Maintenance</li>
            <li>Setelah selesai, ubah status kembali ke Available</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Tambah Supir</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Buka menu Supir → <b>Tambah Supir</b></li>
            <li>Isi: nama, no. SIM, telp, alamat, shift (pagi/malam/flexible)</li>
            <li>Tarif harian dan tarif lembur</li>
            <li>SIM akan terdeteksi kadaluarsa otomatis di Driver Conflict</li>
          </ol>
        </div>

      </div>
    </section>
  </div>

  {{-- 3 · CUSTOMER --}}
  <div class="ax-col--4" id="guide-customer" data-section="customer">
    <section class="ax-card h-full" role="region" aria-label="Customer">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Layer A</span>
          <h2 class="ax-card__title">Customer</h2>
          <p class="ax-card__subtitle">Data pelanggan dan skor risiko otomatis</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Tambah Customer</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Customer → <b>Tambah Customer</b></li>
            <li>Isi: nama, KTP, SIM (jika perlu), telp, alamat</li>
            <li>Tipe: Individu atau Perusahaan</li>
            <li>Blacklist check otomatis saat booking</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Skor Risiko</h3>
          <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:8px;font-size:var(--ax-text-xs);">
            <div style="border:1px solid var(--ax-viz-emerald);border-radius:var(--ax-radius-md);padding:8px;text-align:center;"><b style="color:var(--ax-viz-emerald);">GOOD</b><br>Normal, booking approved</div>
            <div style="border:1px solid var(--ax-viz-amber);border-radius:var(--ax-radius-md);padding:8px;text-align:center;"><b style="color:var(--ax-viz-amber);">FLAGGED</b><br>Telat bayar, deposit lebih besar</div>
            <div style="border:1px solid var(--ax-danger-500);border-radius:var(--ax-radius-md);padding:8px;text-align:center;"><b style="color:var(--ax-danger-500);">BLACKLIST</b><br>Booking ditolak otomatis</div>
          </div>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Kapan berubah status?</h3>
          <ul style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Telat bayar 2x → <b>FLAGGED</b></li>
            <li>Kerusakan &gt; Rp1jt → <b>FLAGGED</b></li>
            <li>Unit tidak kembali / fraud → <b>BLACKLIST</b></li>
            <li>Semua perubahan tercatat di <b>Risk Log</b></li>
          </ul>
        </div>

      </div>
    </section>
  </div>

  {{-- 4 · PAYMENT & INVOICE --}}
  <div class="ax-col--4" id="guide-finance" data-section="finance">
    <section class="ax-card h-full" role="region" aria-label="Keuangan">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Keuangan</span>
          <h2 class="ax-card__title">Pembayaran &amp; Invoice</h2>
          <p class="ax-card__subtitle">Catat pembayaran, buat invoice, dan laporan keuangan</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Pembayaran</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Keuangan → Pembayaran → <b>Tambah Pembayaran</b></li>
            <li>Pilih booking, tipe: DP atau Pelunasan</li>
            <li>Masukkan jumlah dan metode: Transfer, Tunai, E-wallet</li>
            <li>Konfirmasi → status booking otomatis update ke Confirmed</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Invoice &amp; PPN</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Invoice otomatis dibuat saat booking dikonfirmasi</li>
            <li>PPN 11% dihitung otomatis pada setiap invoice</li>
            <li>Menu Keuangan → Invoice untuk melihat semua tagihan</li>
            <li>Export invoice ke PDF dari tombol Export di atas tabel</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Laporan Keuangan</h3>
          <ul style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Laporan → Revenue Analytics: grafik pendapatan</li>
            <li>Menu Laporan → PPN: summary PPN keluar vs masuk</li>
            <li>Export semua laporan ke Excel/CSV/PDF</li>
            <li>Menu Laporan → Tax Reports: laporan pajak</li>
          </ul>
        </div>

      </div>
    </section>
  </div>

  {{-- 5 · QUOTATION & CONTRACT --}}
  <div class="ax-col--4" id="guide-sales" data-section="sales">
    <section class="ax-card h-full" role="region" aria-label="Penawaran & Kontrak">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Sales</span>
          <h2 class="ax-card__title">Penawaran &amp; Kontrak</h2>
          <p class="ax-card__subtitle">Buat penawaran harga dan kontrak sewa</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Buat Penawaran Harga</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Penawaran → <b>Tambah Penawaran</b></li>
            <li>Pilih customer + unit + paket harga</li>
            <li>Tanggal mulai dan selesai otomatis hitung durasi dan total</li>
            <li>PPN otomatis ditambahkan</li>
            <li>Kirim ke customer via WhatsApp/email</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Buat Kontrak</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Set booking dikonfirmasi → buat Kontrak</li>
            <li>Pilih tipe jaminan: KTP, SIM, atau Jaminan Bank</li>
            <li>Nomor jaminan dan scan dokumen upload</li>
            <li>Kontrak PDF otomatis ter-generate</li>
            <li>Print / kirim ke customer</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Kontrak Tahunan (Corporate)</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Kontrak Tahunan → <b>Buat Kontrak</b></li>
            <li>Upload PDF kontrak asli</li>
            <li>Sistem generate ammortization schedule otomatis</li>
            <li>AR aging report terlihat langsung</li>
            <li>Termin pembayaran bisa diatur per bulan</li>
          </ol>
        </div>

      </div>
    </section>
  </div>

  {{-- 6 · INSURANCE & CLAIM --}}
  <div class="ax-col--4" id="guide-insurance" data-section="insurance">
    <section class="ax-card h-full" role="region" aria-label="Asuransi & Klaim">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Layer B</span>
          <h2 class="ax-card__title">Asuransi &amp; Klaim</h2>
          <p class="ax-card__subtitle">Kelola polis dan proses klaim kerusakan</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Polis Asuransi</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Asuransi → Polis → <b>Tambah Polis</b></li>
            <li>Pilih unit + jenis: All Risk atau TLO</li>
            <li>Input premi, masa berlaku, perusahaan asuransi</li>
            <li>Upload scan polis</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Buat Klaim</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Asuransi → Klaim → <b>Buat Klaim</b></li>
            <li>Pilih booking/unit yang rusak</li>
            <li>Upload foto kerusakan + dokumen polis</li>
            <li>Isi estimasi biaya perbaikan</li>
            <li>Kirim ke asuransi + track status klaim</li>
          </ol>
        </div>

      </div>
    </section>
  </div>

  {{-- 7 · VENDOR --}}
  <div class="ax-col--4" id="guide-vendor" data-section="vendor">
    <section class="ax-card h-full" role="region" aria-label="Vendor">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Vendor</span>
          <h2 class="ax-card__title">Vendor (Rent-to-Rent)</h2>
          <p class="ax-card__subtitle">Sewa unit dari vendor untuk penutup stok</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Tambah Vendor</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Vendor → <b>Tambah Vendor</b></li>
            <li>Isi: nama perusahaan, PIC, telp, email, alamat</li>
            <li>Upload dokumen: NPWP, SIUP, kontrak kerja sama</li>
            <li>Save → vendor siap dipilih di booking vendor unit</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Booking Vendor Unit</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Saat booking, pilih unit dengan status <b>Vendor</b></li>
            <li>Pilih vendor + tarif sewa dari vendor</li>
            <li>Booking created → status menjadi Booked</li>
            <li>Vendor cost = COGS di laporan keuangan</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Settlement</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Vendor → Settlements → <b>Buat Settlement</b></li>
            <li>Pilih vendor + periode tanggal</li>
            <li>Sistem hitung total vendor cost + margin</li>
            <li>Bayar ke vendor sesuai invoice yang di-upload</li>
          </ol>
        </div>

      </div>
    </section>
  </div>

  {{-- 8 · PAYROLL & HR --}}
  <div class="ax-col--4" id="guide-payroll" data-section="payroll">
    <section class="ax-card h-full" role="region" aria-label="Payroll & HR">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">HR</span>
          <h2 class="ax-card__title">Payroll &amp; HR</h2>
          <p class="ax-card__subtitle">Gaji karyawan, supir, dan mekanik</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Setup Karyawan</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Payroll → Employees → <b>Tambah Karyawan</b></li>
            <li>Isi: nama, jabatan, gaji pokok, tunangan, BPJS</li>
            <li>Tipe: Staff, Supir, atau Mekanik</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Buat Payroll</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Payroll → Periode Payroll → <b>Tambah Periode</b></li>
            <li>Sistem hitung gaji semua karyawan sesuai tipe</li>
            <li>Supir: tambah komisi lembur per booking</li>
            <li>Export payroll slip ke PDF</li>
            <li>Proses pembayaran → catat di laporan keuangan</li>
          </ol>
        </div>

      </div>
    </section>
  </div>

  {{-- 9 · CRM & SALES PIPELINE --}}
  <div class="ax-col--4" id="guide-crm" data-section="crm">
    <section class="ax-card h-full" role="region" aria-label="CRM & Pipeline">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Marketing</span>
          <h2 class="ax-card__title">CRM &amp; Sales Pipeline</h2>
          <p class="ax-card__subtitle">Lacak prospek dari inquiry sampai deal</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Pipeline 6 Tahap</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Prospect: lead baru masuk dari campaign/walk-in</li>
            <li>Qualified: sudah dihubungi, tertarik</li>
            <li>Quotation Sent: penawaran harga terkirim</li>
            <li>Negotiation: sedang nego harga</li>
            <li>Deal: closing berhasil → convert ke booking</li>
            <li>Lost: tidak jadi, catat alasan</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Pakai Pipeline Board</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu CRM → Pipeline → lihat board 6 kolom</li>
            <li>Drag lead antar tahap untuk update status</li>
            <li>Klik lead untuk lihat detail + timeline aktivitas</li>
            <li>Tambahkan followup: telepon, email, visit</li>
            <li>Link quotation atau booking ke lead</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Follow-up</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Kembali ke tahap sebelumnya untuk log follow-up</li>
            <li>Atur tanggal follow-up berikutnya</li>
            <li>Hasil follow-up: positif, negatif, atau perlu follow-up lagi</li>
          </ol>
        </div>

      </div>
    </section>
  </div>

  {{-- 10 · CAMPAIGN --}}
  <div class="ax-col--4" id="guide-campaign" data-section="campaign">
    <section class="ax-card h-full" role="region" aria-label="Campaign">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Marketing</span>
          <h2 class="ax-card__title">Campaign</h2>
          <p class="ax-card__subtitle">Kelola kampanye pemasaran dan sumber leads</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Buat Campaign</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu CRM → Campaigns → <b>Tambah Campaign</b></li>
            <li>Isi: nama, tipe (instagram, whatsapp, telepon, walk-in)</li>
            <li>Atur anggaran dan target leads</li>
            <li>Set periode mulai dan selesai</li>
            <li>Track leads terkumpul dan deal secara otomatis</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Follow-up Sumber Lead</h3>
          <ul style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Setiap lead punya kolom "Sumber" (walk-in, ig, wa, telpon, referral)</li>
            <li>Filter leads by sumber di index CRM Leads</li>
            <li>Lihat mana kampanye yang paling hasil deal</li>
          </ul>
        </div>

      </div>
    </section>
  </div>

  {{-- 11 · PAYMENT GATEWAY & INTEGRATION --}}
  <div class="ax-col--4" id="guide-integration" data-section="integration">
    <section class="ax-card h-full" role="region" aria-label="Integrasi">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Sistem</span>
          <h2 class="ax-card__title">Integrasi &amp; Pengaturan</h2>
          <p class="ax-card__subtitle">Gateway pembayaran, WhatsApp, dan akunting</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Midtrans (Pembayaran)</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Pengaturan → Payment Gateway (Midtrans)</li>
            <li>Isi: Server Key, Client Key, Environment (sandbox/production)</li>
            <li>Test transaksi di mode sandbox sebelum live</li>
            <li>Status pembayaran update otomatis via webhook</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Fonnte (WhatsApp)</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Pengaturan → WhatsApp (Fonnte)</li>
            <li>Isi: API Key, Nomor Pengirim (device ID)</li>
            <li>Template pesan di Notifikasi → Templates</li>
            <li>Kirim invoice, penawaran, reminder via WA otomatis</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Kledo (Akunting)</h3>
          <p style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.7;">Butuh subdomain terpisah. Hubungi admin untuk setup. Data invoice dan pembayaran akan tersinkronisasi otomatis.</p>
        </div>

      </div>
    </section>
  </div>

  {{-- 12 · REPORT & SETTINGS --}}
  <div class="ax-col--4" id="guide-reports" data-section="reports">
    <section class="ax-card h-full" role="region" aria-label="Laporan & Pengaturan">
      <div class="ax-card__header">
        <div class="ax-card__titles">
          <span class="ax-badge ax-badge--soft ax-badge--accent ax-badge--pill" style="align-self:flex-start;">Sistem</span>
          <h2 class="ax-card__title">Laporan &amp; Pengaturan</h2>
          <p class="ax-card__subtitle">Export data dan kelola konfigurasi sistem</p>
        </div>
      </div>
      <div class="ax-card__body" style="display:flex;flex-direction:column;gap:var(--ax-space-3);padding-top:0;">

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Export Data</h3>
          <p style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.7;margin:0 0 var(--ax-space-2) 0;">Semua halaman tabel punya tombol <b>Export</b> (CSV/Excel/PDF) di pojok kanan atas.</p>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Pilih halaman: Booking, Pembayaran, Invoice, dll</li>
            <li>Filter data sesuai kebutuhan (tanggal, status, unit)</li>
            <li>Klik Export → pilih format</li>
            <li>File otomatis ter-download</li>
          </ol>
        </div>

        <div>
          <h3 style="font-size:var(--ax-text-sm);font-weight:600;color:var(--ax-text-strong);margin-bottom:var(--ax-space-2);">Pengaturan Sistem</h3>
          <ol style="font-size:var(--ax-text-sm);color:var(--ax-text-muted);line-height:1.8;padding-left:16px;margin:0;">
            <li>Menu Pengaturan untuk ubah profil perusahaan</li>
            <li>Atur tarif default, kebijakan operasional</li>
            <li>Kelola pengguna dan role di Manajemen Pengguna</li>
            <li>Notifikasi: channel email/WA dan template pesan</li>
          </ol>
        </div>

      </div>
    </section>
  </div>

</div>

<style>
#guideSearch:focus { outline:2px solid var(--ax-accent); outline-offset:2px; }
.guide-card { transition: box-shadow var(--ax-motion-fast) var(--ax-ease-standard); }
</style>

<script>
function filterGuides() {
  const q = document.getElementById('guideSearch').value.toLowerCase();
  document.querySelectorAll('[data-section]').forEach(function(card) {
    const text = card.textContent.toLowerCase();
    card.parentElement.style.display = text.includes(q) ? '' : 'none';
  });
}
</script>
@endsection
