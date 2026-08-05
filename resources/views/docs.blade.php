<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panduan Pengguna Remobi — Direction for Use</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Montserrat:wght@500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap');
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --navy: #0f172a; --navy-light: #1e293b; --teal: #00c896; --teal-dark: #00a67a;
      --teal-wash: rgba(0,200,150,0.08); --white: #ffffff; --gray-50: #f8fafc;
      --gray-100: #f1f5f9; --gray-200: #e2e8f0; --gray-300: #cbd5e1;
      --gray-400: #94a3b8; --gray-500: #64748b; --gray-600: #475569;
      --gray-700: #334155; --gray-800: #1e293b; --gray-900: #0f172a;
      --amber: #f59e0b; --violet: #8b5cf6; --rose: #ef4444; --blue: #3b82f6;
      --radius: 8px; --radius-lg: 12px; --radius-xl: 16px;
      --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
      --shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
      --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1);
      --font-mono: 'JetBrains Mono', ui-monospace, monospace;
    }
    html { scroll-behavior: smooth; }
    body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; color: var(--gray-700); line-height: 1.7; background: var(--white); -webkit-font-smoothing: antialiased; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .docs-layout { display: grid; grid-template-columns: 260px 1fr; gap: 0; min-height: 100vh; }

    /* SIDEBAR */
    .sidebar { background: var(--navy); color: var(--gray-300); padding: 24px 0; position: sticky; top: 0; height: 100vh; overflow-y: auto; border-right: 1px solid rgba(255,255,255,0.06); }
    .sidebar-logo { display: flex; align-items: center; gap: 10px; padding: 0 20px 24px; border-bottom: 1px solid rgba(255,255,255,0.06); margin-bottom: 16px; }
    .sidebar-logo-icon { width: 28px; height: 28px; background: var(--teal); border-radius: 6px; display: flex; align-items: center; justify-content: center; color: white; font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 14px; }
    .sidebar-logo-text { font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 16px; color: white; }
    .sidebar-badge { font-size: 10px; font-weight: 600; padding: 2px 6px; background: rgba(0,200,150,0.2); color: var(--teal); border-radius: 100px; margin-left: auto; }
    .sidebar-section { padding: 0 16px; margin-bottom: 20px; }
    .sidebar-label { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.1em; color: var(--gray-500); margin-bottom: 8px; padding-left: 8px; }
    .sidebar-link { display: flex; align-items: center; gap: 8px; padding: 7px 12px; border-radius: var(--radius); font-size: 13px; font-weight: 500; color: var(--gray-400); text-decoration: none; transition: all 0.15s; }
    .sidebar-link:hover { background: rgba(255,255,255,0.06); color: white; }
    .sidebar-link.active { background: rgba(0,200,150,0.12); color: var(--teal); }
    .sidebar-link svg { width: 16px; height: 16px; flex-shrink: 0; }

    /* MAIN */
    .main { padding: 48px 56px; max-width: 880px; }
    .main h1 { font-family: 'Montserrat', sans-serif; font-size: 36px; font-weight: 800; color: var(--navy); margin-bottom: 12px; letter-spacing: -0.02em; }
    .main h2 { font-family: 'Montserrat', sans-serif; font-size: 24px; font-weight: 700; color: var(--navy); margin-top: 48px; margin-bottom: 16px; padding-bottom: 12px; border-bottom: 2px solid var(--gray-100); }
    .main h3 { font-family: 'Montserrat', sans-serif; font-size: 18px; font-weight: 700; color: var(--navy); margin-top: 32px; margin-bottom: 12px; }
    .main p { margin-bottom: 16px; color: var(--gray-600); font-size: 15px; line-height: 1.8; }
    .main ul, .main ol { margin-bottom: 16px; padding-left: 24px; }
    .main li { margin-bottom: 6px; font-size: 14px; color: var(--gray-600); line-height: 1.7; }
    .main code { font-family: var(--font-mono); font-size: 12px; background: var(--gray-100); padding: 2px 6px; border-radius: 4px; }

    /* BADGES */
    .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 100px; font-size: 11px; font-weight: 600; }
    .badge-teal { background: rgba(0,200,150,0.1); color: var(--teal-dark); }
    .badge-amber { background: rgba(245,158,11,0.1); color: #b45309; }
    .badge-violet { background: rgba(139,92,246,0.1); color: #7c3aed; }
    .badge-rose { background: rgba(239,68,68,0.1); color: #dc2626; }
    .badge-blue { background: rgba(59,130,246,0.1); color: #2563eb; }
    .badge-navy { background: rgba(15,23,42,0.06); color: var(--navy); }

    /* STEP BOX */
    .step-box { border: 1px solid var(--gray-200); border-radius: var(--radius-lg); padding: 20px 24px; margin-bottom: 16px; }
    .step-title { font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 700; color: var(--navy); margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
    .step-num { width: 24px; height: 24px; background: var(--teal); color: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; flex-shrink: 0; }

    /* ALERT */
    .alert { display: flex; gap: 12px; padding: 14px 16px; border-radius: var(--radius); margin-bottom: 16px; border: 1px solid; }
    .alert-info { background: rgba(59,130,246,0.06); border-color: rgba(59,130,246,0.2); color: var(--blue); }
    .alert-warn { background: rgba(245,158,11,0.06); border-color: rgba(245,158,11,0.2); color: #b45309; }
    .alert-icon { flex-shrink: 0; width: 20px; height: 20px; }

    @media (max-width: 900px) {
      .docs-layout { grid-template-columns: 1fr; }
      .sidebar { display: none; }
      .main { padding: 24px; }
    }
  </style>
</head>
<body>
<div class="docs-layout">
  <!-- SIDEBAR -->
  <nav class="sidebar" role="navigation" aria-label="Dokumentasi">
    <div class="sidebar-logo">
      <div class="sidebar-logo-icon">R</div>
      <span class="sidebar-logo-text">Remobi</span>
      <span class="sidebar-badge">DFU</span>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-label">Mulai</div>
      <a href="#overview" class="sidebar-link active">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
        Overview
      </a>
      <a href="#booking" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
        Booking &amp; Rental
      </a>
      <a href="#fleet" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/><path d="M5 17H3v-6l2-5h9l4 5h1a2 2 0 0 1 2 2v4h-2"/></svg>
        Armada &amp; Supir
      </a>
      <a href="#customer" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg>
        Customer
      </a>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-label">Operasional</div>
      <a href="#inspection" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M9 11l3 3l8 -8"/><path d="M20 12v6a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h9"/></svg>
        Inspeksi / Serah Terima
      </a>
      <a href="#finance" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M16 7h6v6"/><path d="M3 9h14l-3 7h10a2 2 0 0 1 2 2v6H5a2 2 0 0 1 -2 -2V9z"/></svg>
        Keuangan &amp; Pembayaran
      </a>
      <a href="#invoice" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M14 3v4a1 1 0 0 0 1 1h4"/><path d="M17 21H7a2 2 0 0 1 -2 -2V5a2 2 0 0 1 2 -2h7l5 5v11a2 2 0 0 1 -2 2z"/></svg>
        Invoice &amp; PPN
      </a>
      <a href="#quotation" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M9 12h6"/><path d="M9 16h6"/><path d="M5 4h14a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1H5a1 1 0 0 1 -1 -1V5a1 1 0 0 1 1 -1z"/></svg>
        Penawaran &amp; Kontrak
      </a>
      <a href="#insurance" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M12 22s8 -4.5 8 -10V5l-8 -3l-8 3v7c0 5.5 8 10 8 10z"/></svg>
        Asuransi &amp; Klaim
      </a>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-label">Vendor &amp; HR</div>
      <a href="#vendor" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v0"/><path d="M9 15v0"/></svg>
        Vendor (Rent-to-Rent)
      </a>
      <a href="#payroll" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0 -2 -2h-4a2 2 0 0 0 -2 2v2"/><path d="M12 14v4"/><path d="M10 16h4"/></svg>
        Payroll &amp; HR
      </a>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-label">Sales &amp; Marketing</div>
      <a href="#crm" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2 -2V9a2 2 0 0 0 -2 -2H5a2 2 0 0 0 -2 2Z"/><path d="M8 11h8"/><path d="M8 15h5"/></svg>
        CRM &amp; Pipeline
      </a>
      <a href="#campaign" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M3 12h4l3 8l4-16l3 8h4"/></svg>
        Campaign
      </a>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-label">Sistem</div>
      <a href="#integration" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M12 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"/><path d="M12 2v4"/><path d="M12 18v4"/><path d="M4.93 4.93l2.83 2.83"/><path d="M16.24 16.24l2.83 2.83"/><path d="M2 12h4"/><path d="M18 12h4"/><path d="M4.93 19.07l2.83-2.83"/><path d="M16.24 7.76l2.83-2.83"/></svg>
        Integrasi (Midtrans, WA, Kledo)
      </a>
      <a href="#reports" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M7 12h10"/><path d="M7 8h10"/><path d="M7 16h10"/><path d="M3 6h.01"/><path d="M3 12h.01"/><path d="M3 18h.01"/></svg>
        Laporan &amp; Export
      </a>
      <a href="#settings" class="sidebar-link">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M12 15a3 3 0 1 0 6 0a3 3 0 0 0 -6 0"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 -2.83 2.83l-.06 -.06a1.65 1.65 0 0 0 -1.82 -.33l-1.48 .78a.65 .65 0 0 1 -1.04 -.52l-.09 -1.2a2 2 0 0 1 1.72 -1.98l1.2 -.09a.65 .65 0 0 1 .52 1.04l-.78 1.48a1.65 1.65 0 0 0 .33 1.82l.06 .06a2 2 0 0 1 2.83 -2.83l.06 -.06a1.65 1.65 0 0 0 1.82 -.33l1.48 -.78a.65 .65 0 0 1 1.04 .52l.09 1.2a2 2 0 0 1 -1.72 1.98l-1.2 .09a.65 .65 0 0 1 -.52 -1.04l.78 -1.48a1.65 1.65 0 0 0 -.33 -1.82l-.06 -.06a2 2 0 0 1 -2.83 -2.83l.06 -.06a1.65 1.65 0 0 0 .33 -1.82l-.78 -1.48a.65 .65 0 0 1 -.52 -1.04l.09 -1.2a2 2 0 0 1 1.72 -1.98l1.2 -.09a.65 .65 0 0 1 .52 1.04l-.78 -1.48z"/></svg>
        Pengaturan Sistem
      </a>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <main class="main">

    <!-- HERO -->
    <h1>Panduan Pengguna Remobi</h1>
    <p style="font-size:17px;color:var(--gray-500);max-width:640px;margin-bottom:8px;">
      Direction for Use — cara menggunakan sistem rental mobil Remobi, langkah demi langkah untuk setiap modul. Pilih topik dari menu kiri atau cari di bawah.
    </p>

    <div class="alert alert-info" style="margin-top:20px;">
      <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
      <div><b>Catatan penting:</b> semua harga dalam Rupiah (Rp). PPN 11% otomatis dihitung di setiap transaksi. Kode booking dan nomor invoice digenerate otomatis, tidak perlu diisi manual.</div>
    </div>

    <!-- OVERVIEW -->
    <h2 id="overview">Overview — 4 Layer Bisnis</h2>
    <p>Remobi dirancang dengan 4 mesin bisnis yang jalan bersamaan:</p>

    <div class="step-box">
      <div class="step-title"><span class="step-num">A</span>Layer A — Daily Rental (Core Engine)</div>
      <p>Uang masuk tiap hari. Inquiry → Booking → Kontrak → Serah Terima → Sewa → Kembali → Settlement. Ini adalah alur utama yang menghidupkan bisnis.</p>
    </div>
    <div class="step-box">
      <div class="step-title"><span class="step-num">B</span>Layer B — Fleet &amp; Finance (Parallel)</div>
      <p>Jaga armada dan keuangan. Maintenance, service, pajak, finance harian sampai bulanan. Berjalan di belakang layar, mendukung Layer A agar tidak mogok.</p>
    </div>
    <div class="step-box">
      <div class="step-title"><span class="step-num">C</span>Layer C — Procurement (Periodik)</div>
      <p>Investasi armada. Evaluasi → Survey → Beli (cash/kredit) → Disposal. Jalur ini tidak tiap hari, tapi penting untuk pertumbuhan jangka panjang.</p>
    </div>
    <div class="step-box">
      <div class="step-title"><span class="step-num">V</span>Vendor — Rent-to-Rent (Cross-Cutting)</div>
      <p>Bukan layer terpisah, tapi dimensi yang memotong semua layer. Sewa unit dari vendor untuk memenuhi permintaan pelanggan tanpa stok sendiri.</p>
    </div>

    <!-- BOOKING -->
    <h2 id="booking">Booking &amp; Rental</h2>
    <p>Inti bisnis. Catat penyewaan mobil dari inquiry sampai selesai.</p>

    <h3>Alur Booking</h3>
    <ol>
      <li>Customer tanya harga via chat/telp/walk-in</li>
      <li>Cek ketersediaan tanggal di menu <b>Booking → Calendar</b></li>
      <li>Pilih paket: harian/mingguan/bulanan, lepas kunci atau dengan supir</li>
      <li>Klik <b>Create Booking</b>, isi data customer + unit + durasi</li>
      <li>Bayar DP 30-50% atau lunas via Midtrans</li>
      <li>Invoice dan kontrak otomatis ter-generate</li>
      <li>Serah terima unit: input KM + BBM + foto kondisi di <b>Serah Terima</b></li>
    </ol>

    <h3>Short-Term vs Long-Term</h3>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
      <div class="step-box">
        <div class="step-title">Short-Term (Harian/Mingguan)</div>
        <ul>
          <li>Customer inquiry via chat/telp/walk-in</li>
          <li>Blacklist check otomatis</li>
          <li>Cek ketersediaan tanggal</li>
          <li>Pilih paket: lepas kunci / dengan supir</li>
          <li>Unit bisa OWNED atau VENDOR — auto-detect</li>
          <li>Bayar DP 30-50% atau lunas</li>
          <li>PPN 11% auto-calc di invoice</li>
        </ul>
      </div>
      <div class="step-box">
        <div class="step-title">Long-Term (Bulanan/Tahunan)</div>
        <ul>
          <li>Paket subscription dengan tarif khusus</li>
          <li>Pilih supir dedicated / lepas kunci kontrak</li>
          <li>Lock unit + data customer + data perusahaan</li>
          <li>Bayar deposit 1-2 bulan + bulan pertama</li>
          <li>Kontrak sewa jangka panjang</li>
          <li>PPN 11% per invoice bulanan</li>
          <li>Tagihan auto-generate tiap tanggal 1</li>
        </ul>
      </div>
    </div>

    <h3>Pengembalian Unit</h3>
    <ol>
      <li>Buka booking → klik <b>Return</b> atau buat Inspection (akhir)</li>
      <li>Input KM akhir + BBM akhir</li>
      <li>Perbandingan kondisi awal vs akhir otomatis terlihat</li>
      <li>Denda BBM dihitung otomatis jika tidak full</li>
      <li>Kerusakan parah → klik <b>Create Insurance Claim</b></li>
      <li>Settlement: kembalikan jaminan + invoicelunasan</li>
    </ol>

    <div class="alert alert-info">
      <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
      <div><b>Fuel Policy: Full-to-Full</b> — Unit diserahterimakan full tank. Saat kembali, BBM harus full. Kalau kurang, hitung denda otomatis berdasarkan harga BBM x liter kurang + biaya admin.</div>
    </div>

    <!-- FLEET -->
    <h2 id="fleet">Armada &amp; Supir</h2>
    <p>Kelola unit kendaraan dan data pengemudi.</p>

    <h3>Tambah Unit Baru</h3>
    <ol>
      <li>Menu <b>Armada</b> → klik <b>Tambah Unit</b></li>
      <li>Isi: merk, model, tahun, plat nomor, warna, harga perolehan</li>
      <li>Pilih metode beli: <b>cash</b> atau <b>kredit</b></li>
      <li>Tipe kepemilikan: <b>Owned</b> (perusahaan) atau <b>Vendor</b> (rent-to-rent)</li>
      <li>Status awal: <b>Available</b></li>
    </ol>

    <h3>Maintenance</h3>
    <ol>
      <li>Menu <b>Armada</b> → pilih unit → tab <b>Maintenance</b></li>
      <li>Klik <b>Tambah Maintenance</b>, isi tipe + KM + biaya + bengkel</li>
      <li>Status unit otomatis jadi <b>Maintenance</b></li>
      <li>Setelah selesai, ubah status kembali ke <b>Available</b></li>
    </ol>

    <h3>Tambah Supir</h3>
    <ol>
      <li>Menu <b>Supir</b> → <b>Tambah Supir</b></li>
      <li>Isi: nama, no. SIM, telp, alamat, shift (pagi/malam/flexible)</li>
      <li>Tarif harian dan tarif lembur</li>
      <li>SIM akan terdeteksi kadaluarsa otomatis di <b>Driver Conflict</b></li>
    </ol>

    <!-- CUSTOMER -->
    <h2 id="customer">Customer</h2>
    <p>Data pelanggan dan skor risiko otomatis. Mendukung customer individu dan perusahaan.</p>

    <h3>Tambah Customer</h3>
    <ol>
      <li>Menu <b>Customer</b> → <b>Tambah Customer</b></li>
      <li>Isi: nama, KTP, SIM (jika perlu), telp, alamat</li>
      <li>Tipe: <b>Individu</b> atau <b>Perusahaan</b></li>
      <li>Blacklist check otomatis saat booking</li>
    </ol>

    <h3>Skor Risiko Customer</h3>
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:16px;">
      <div style="border:2px solid var(--teal);border-radius:var(--radius);padding:16px;text-align:center;">
        <b style="color:var(--teal-dark);font-size:15px;">GOOD</b>
        <p style="font-size:12px;color:var(--gray-600);margin:6px 0 0;">Riwayat bersih. Booking otomatis approved.</p>
      </div>
      <div style="border:2px solid var(--amber);border-radius:var(--radius);padding:16px;text-align:center;">
        <b style="color:#b45309;font-size:15px;">FLAGGED</b>
        <p style="font-size:12px;color:var(--gray-600);margin:6px 0 0;">Pernah telat bayar/rusak. Butuh deposit lebih besar.</p>
      </div>
      <div style="border:2px solid var(--rose);border-radius:var(--radius);padding:16px;text-align:center;">
        <b style="color:var(--rose);font-size:15px;">BLACKLIST</b>
        <p style="font-size:12px;color:var(--gray-600);margin:6px 0 0;">Fraud/bawa kabur. Booking DITOLAK otomatis.</p>
      </div>
    </div>
    <p><b>Trigger otomatis:</b></p>
    <ul>
      <li>Telat bayar 2x+ → <b>FLAGGED</b></li>
      <li>Kerusakan &gt; Rp1jt → <b>FLAGGED</b></li>
      <li>Unit tidak kembali / fraud → <b>BLACKLIST</b></li>
      <li>Semua perubahan tercatat di <b>Risk Log</b></li>
    </ul>

    <!-- INSPECTION -->
    <h2 id="inspection">Inspeksi / Serah Terima</h2>
    <p>Catat kondisi unit saat diserahkan (awal) dan dikembalikan (akhir).</p>
    <ol>
      <li>Buka booking → klik <b>Create Inspection</b></li>
      <li>Pilih tipe: <b>Awal</b> (serah ke customer) atau <b>Akhir</b> (terima kembali)</li>
      <li>Input KM + BBM + catatan kondisi</li>
      <li>Upload foto kondisi unit (bisa lebih dari 1 foto)</li>
      <li>Hasil inspeksi: <b>Lulus</b> / <b>Perlu Perbaikan</b> / <b>Gagal</b></li>
      <li>Fuel policy: default <b>full-to-full</b>, isi BBM saat serah</li>
    </ol>

    <!-- FINANCE -->
    <h2 id="finance">Keuangan &amp; Pembayaran</h2>
    <p>Catat semua pembayaran dari customer dan pengeluaran operasional.</p>

    <h3>Catat Pembayaran</h3>
    <ol>
      <li>Menu <b>Keuangan → Pembayaran</b> → <b>Tambah Pembayaran</b></li>
      <li>Pilih booking yang dibayar</li>
      <li>Tipe: <b>DP</b>, <b>Pelunasan</b>, <b>Denda</b>, <b>Extra</b>, atau <b>Refund</b></li>
      <li>Masukkan jumlah dan metode: Transfer, Tunai, E-wallet</li>
      <li>Konfirmasi → status booking otomatis update ke <b>Confirmed</b></li>
    </ol>

    <h3>Laporan Keuangan</h3>
    <ul>
      <li><b>Revenue Analytics</b> (menu Laporan): grafik pendapatan per periode</li>
      <li><b>PPN Summary</b>: PPN keluar vs PPN masuk</li>
      <li><b>Tax Reports</b>: laporan pajak untuk pelaporan ke tax office</li>
      <li><b>Export</b>: semua laporan bisa di-export ke Excel/CSV/PDF</li>
    </ul>

    <!-- INVOICE -->
    <h2 id="invoice">Invoice &amp; PPN</h2>
    <p>Generate invoice/faktur untuk customer dengan PPN 11% otomatis.</p>

    <h3>Buat Invoice</h3>
    <ol>
      <li>Invoice otomatis dibuat saat booking dikonfirmasi DP</li>
      <li>PPN 11% dihitung otomatis: <code>DPP x 11%</code></li>
      <li>Menu <b>Keuangan → Invoice</b> untuk melihat semua tagihan</li>
      <li>Klik <b>Export</b> untuk download PDF invoice</li>
      <li>Status invoice: Draft → Sent → Paid → Cancelled</li>
    </ol>
    <p><b>Contoh:</b> Tarif Rp500.000/hari × 3 hari = Rp1.500.000 (DPP). PPN 11% = Rp165.000. Total tagihan = <b>Rp1.665.000</b>.</p>

    <!-- QUOTATION -->
    <h2 id="quotation">Penawaran &amp; Kontrak</h2>
    <p>Buat penawaran harga profesional dan kontrak sewa resmi.</p>

    <h3>Penawaran Harga (Quotation)</h3>
    <ol>
      <li>Menu <b>Penawaran</b> → <b>Tambah Penawaran</b></li>
      <li>Pilih customer + unit + paket harga</li>
      <li>Tanggal mulai dan selesai otomatis hitung durasi dan total</li>
      <li>PPN otomatis ditambahkan</li>
      <li>Kirim ke customer via WhatsApp/email</li>
      <li>Status: Draft → Sent → Accepted → Rejected → Expired</li>
    </ol>

    <h3>Kontrak Sewa</h3>
    <ol>
      <li>Set booking dikonfirmasi → buat Kontrak</li>
      <li>Pilih tipe jaminan: <b>KTP</b>, <b>SIM</b>, atau <b>Jaminan Bank</b></li>
      <li>Nomor jaminan dan scan dokumen upload</li>
      <li>Kontrak PDF otomatis ter-generate dengan format standar</li>
      <li>Print atau kirim ke customer</li>
    </ol>

    <h3>Kontrak Tahunan (Corporate)</h3>
    <ol>
      <li>Menu <b>Kontrak Tahunan</b> → <b>Buat Kontrak</b></li>
      <li>Upload PDF kontrak asli</li>
      <li>Sistem generate ammortization schedule otomatis</li>
      <li>AR aging report terlihat langsung di halaman kontrak</li>
      <li>Termin pembayaran bisa diatur per bulan</li>
    </ol>

    <!-- INSURANCE -->
    <h2 id="insurance">Asuransi &amp; Klaim</h2>
    <p>Kelola polis asuransi unit dan proses klaim kerusakan.</p>

    <h3>Tambah Polis Asuransi</h3>
    <ol>
      <li>Menu <b>Asuransi → Polis</b> → <b>Tambah Polis</b></li>
      <li>Pilih unit + jenis: <b>All Risk</b> atau <b>TLO</b></li>
      <li>Input premi, masa berlaku, perusahaan asuransi</li>
      <li>Upload scan polis sebagai lampiran</li>
    </ol>

    <h3>Buat Klaim</h3>
    <ol>
      <li>Menu <b>Asuransi → Klaim</b> → <b>Buat Klaim</b></li>
      <li>Pilih booking/unit yang rusak</li>
      <li>Upload foto kerusakan + dokumen polis</li>
      <li>Isi estimasi biaya perbaikan</li>
      <li>Kirim ke asuransi + track status klaim</li>
    </ol>

    <!-- VENDOR -->
    <h2 id="vendor">Vendor (Rent-to-Rent)</h2>
    <p>Sewa unit dari vendor untuk memenuhi permintaan tanpa stok sendiri. Bukan layer terpisah — cross-cutting ke semua layer.</p>

    <h3>Tambah Vendor</h3>
    <ol>
      <li>Menu <b>Vendor</b> → <b>Tambah Vendor</b></li>
      <li>Isi: nama perusahaan, PIC, telp, email, alamat</li>
      <li>Upload dokumen: NPWP, SIUP, kontrak kerja sama</li>
      <li>Save → vendor siap dipilih saat booking</li>
    </ol>

    <h3>Booking Vendor Unit</h3>
    <ol>
      <li>Saat booking baru, pilih unit dengan status <b>Vendor</b></li>
      <li>Pilih vendor + tarif sewa dari vendor</li>
      <li>Booking created → status menjadi <b>Booked</b></li>
      <li>Vendor cost = COGS di laporan keuangan</li>
    </ol>

    <h3>Settlement ke Vendor</h3>
    <ol>
      <li>Menu <b>Vendor → Settlements</b> → <b>Buat Settlement</b></li>
      <li>Pilih vendor + periode tanggal</li>
      <li>Sistem hitung total vendor cost + margin Remobi</li>
      <li>Bayar ke vendor sesuai invoice yang di-upload</li>
      <li>Status: <b>Outstanding → Partial → Paid</b></li>
    </ol>

    <!-- PAYROLL -->
    <h2 id="payroll">Payroll &amp; HR</h2>
    <p>Kelola gaji karyawan, supir, dan mekanik.</p>

    <h3>Setup Karyawan</h3>
    <ol>
      <li>Menu <b>Payroll → Employees</b> → <b>Tambah Karyawan</b></li>
      <li>Isi: nama, jabatan, gaji pokok, tunangan, BPJS</li>
      <li>Tipe: <b>Staff</b>, <b>Supir</b>, atau <b>Mekanik</b></li>
    </ol>

    <h3>Buat Payroll</h3>
    <ol>
      <li>Menu <b>Payroll → Periode Payroll</b> → <b>Tambah Periode</b></li>
      <li>Sistem hitung gaji semua karyawan sesuai tipe</li>
      <li>Supir: tambah komisi lembur per booking</li>
      <li>Export payroll slip ke PDF</li>
      <li>Proses pembayaran → catat di laporan keuangan</li>
    </ol>

    <!-- CRM -->
    <h2 id="crm">CRM &amp; Sales Pipeline</h2>
    <p>Lacak prospek dari inquiry sampai deal dengan pipeline 6 tahap.</p>

    <h3>6 Tahap Pipeline</h3>
    <ol>
      <li><b>Prospect</b> — Lead baru masuk dari campaign/walk-in/referral</li>
      <li><b>Qualified</b> — Sudah dihubungi, tertarik</li>
      <li><b>Quotation Sent</b> — Penawaran harga terkirim</li>
      <li><b>Negotiation</b> — Sedang nego harga</li>
      <li><b>Deal</b> — Closing berhasil, convert ke booking</li>
      <li><b>Lost</b> — Tidak jadi, catat alasan</li>
    </ol>

    <h3>Pakai Pipeline Board</h3>
    <ol>
      <li>Menu <b>CRM → Pipeline</b> → lihat board 6 kolom</li>
      <li>Klik lead untuk lihat detail + timeline aktivitas</li>
      <li>Tambahkan follow-up: telepon, email, visit</li>
      <li>Link quotation atau booking ke lead</li>
      <li>Advance lead ke tahap berikutnya atau tandai Lost</li>
    </ol>

    <h3>Campaign</h3>
    <ol>
      <li>Menu <b>CRM → Campaigns</b> → <b>Tambah Campaign</b></li>
      <li>Isi: nama, tipe (instagram, whatsapp, telepon, walk-in)</li>
      <li>Atur anggaran dan target leads</li>
      <li>Track leads terkumpul dan deal secara otomatis</li>
    </ol>

    <!-- INTEGRATION -->
    <h2 id="integration">Integrasi (Midtrans, WhatsApp, Kledo)</h2>
    <p>Gateway pembayaran, notifikasi WhatsApp, dan sinkronisasi akunting.</p>

    <h3>Midtrans (Pembayaran)</h3>
    <ol>
      <li>Menu <b>Pengaturan → Payment Gateway (Midtrans)</b></li>
      <li>Isi: <b>Server Key</b>, <b>Client Key</b>, Environment (sandbox/production)</li>
      <li>Test transaksi di mode sandbox sebelum live</li>
      <li>Status pembayaran update otomatis via webhook</li>
    </ol>

    <h3>Fonnte (WhatsApp)</h3>
    <ol>
      <li>Menu <b>Pengaturan → WhatsApp (Fonnte)</b></li>
      <li>Isi: <b>API Key</b>, <b>Nomor Pengirim</b> (device ID)</li>
      <li>Template pesan di <b>Notifikasi → Templates</b></li>
      <li>Kirim invoice, penawaran, reminder via WA otomatis</li>
    </ol>

    <h3>Kledo (Akunting)</h3>
    <div class="alert alert-warn">
      <svg class="alert-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71 -3l-8.47 -14.14a2 2 0 0 0 -3.42 0z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
      <div>Butuh subdomain terpisah. Hubungi admin untuk setup. Data invoice dan pembayaran akan tersinkronisasi otomatis setelah setup selesai.</div>
    </div>

    <!-- REPORTS -->
    <h2 id="reports">Laporan &amp; Export Data</h2>
    <p>Semua halaman tabel punya tombol <b>Export</b> di pojok kanan atas. Pilih format CSV, Excel, atau PDF.</p>

    <ol>
      <li>Pilih halaman: Booking, Pembayaran, Invoice, dll</li>
      <li>Filter data sesuai kebutuhan (tanggal, status, unit)</li>
      <li>Klik <b>Export</b> → pilih format</li>
      <li>File otomatis ter-download</li>
    </ol>

    <h3>Laporan yang Tersedia</h3>
    <ul>
      <li><b>Revenue Analytics</b> — Grafik pendapatan harian/bulanan</li>
      <li><b>PPN Summary</b> — PPN keluar vs masuk</li>
      <li><b>Tax Reports</b> — Laporan pajak untuk pelaporan ke tax office</li>
      <li><b>Utilization Report</b> — Tingkat utilisasi unit</li>
      <li><b>Daily Analytics</b> — Ringkasan aktivitas harian</li>
    </ul>

    <!-- SETTINGS -->
    <h2 id="settings">Pengaturan Sistem</h2>
    <p>Kelola konfigurasi perusahaan dan pengaturan operasional.</p>

    <ol>
      <li>Menu <b>Pengaturan</b> untuk ubah profil perusahaan</li>
      <li>Atur tarif default dan kebijakan operasional</li>
      <li>Kelola pengguna dan role di <b>Manajemen Pengguna</b></li>
      <li>Atur notifikasi: channel email/WA dan template pesan di <b>Notifikasi</b></li>
      <li>Lihat laporan sistem di <b>Laporan Sistem</b></li>
    </ol>

    <!-- QUICK REFERENCE -->
    <h2 id="quickref">Quick Reference</h2>
    <p style="margin-bottom:20px;color:var(--gray-500);">Cepat akses: aksi apa saja, di menu mana, dan catatan penting.</p>

    <!-- FILTER / SEARCH FOR QUICKREF -->
    <div style="position:relative;margin-bottom:16px;">
      <input type="search" id="quickrefSearch" placeholder="Filter aksi atau menu…" style="width:100%;padding:10px 14px 10px 38px;border:1px solid var(--gray-200);border-radius:var(--radius);font-size:14px;" aria-label="Filter quick reference">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:absolute;inset-inline-start:12px;top:50%;transform:translateY(-50%);width:16px;height:16px;color:var(--gray-400);"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"/><path d="M21 21l-6 -6"/></svg>
    </div>

    <div id="quickrefContainer" style="display:flex;flex-direction:column;gap:8px;">

      <!-- GROUP: BOOKING -->
      <div class="qr-group" data-category="booking">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;padding:0 4px;">
          <span class="badge badge-teal">Booking &amp; Rental</span>
        </div>
        <div class="qr-table-wrap" style="overflow-x:auto;">
          <table class="db-table" style="margin:0;">
            <thead>
              <tr>
                <th style="width:30px;">#</th>
                <th>Aksi</th>
                <th>Menu</th>
                <th>Catatan</th>
              </tr>
            </thead>
            <tbody>
              <tr data-action="buat booking" data-menu="booking tambah">
                <td style="text-align:center;color:var(--teal-dark);font-weight:700;">1</td>
                <td style="font-weight:500;">Buat booking baru</td>
                <td><code>Booking → Tambah Booking</code></td>
                <td style="color:var(--gray-500);">DP minimal 30%</td>
              </tr>
              <tr data-action="kirim penawaran" data-menu="penawaran tambah">
                <td style="text-align:center;color:var(--teal-dark);font-weight:700;">2</td>
                <td style="font-weight:500;">Kirim penawaran harga</td>
                <td><code>Penawaran → Tambah Penawaran</code></td>
                <td style="color:var(--gray-500);">PPN otomatis</td>
              </tr>
              <tr data-action="buat kontrak" data-menu="kontrak tambah">
                <td style="text-align:center;color:var(--teal-dark);font-weight:700;">3</td>
                <td style="font-weight:500;">Buat kontrak sewa</td>
                <td><code>Kontrak → Tambah Kontrak</code></td>
                <td style="color:var(--gray-500);">Setelah booking confirmed</td>
              </tr>
              <tr data-action="serah terima" data-menu="serah terima tambah">
                <td style="text-align:center;color:var(--teal-dark);font-weight:700;">4</td>
                <td style="font-weight:500;">Serah terima unit</td>
                <td><code>Serah Terima → Tambah</code></td>
                <td style="color:var(--gray-500);">Awal (serah) / Akhir (terima)</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- GROUP: FLEET & CUSTOMER -->
      <div class="qr-group" data-category="fleet">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;padding:0 4px;">
          <span class="badge badge-violet">Armada &amp; Supir</span>
          <span class="badge badge-blue">Customer</span>
        </div>
        <div class="qr-table-wrap" style="overflow-x:auto;">
          <table class="db-table" style="margin:0;">
            <thead>
              <tr>
                <th style="width:30px;">#</th>
                <th>Aksi</th>
                <th>Menu</th>
                <th>Catatan</th>
              </tr>
            </thead>
            <tbody>
              <tr data-action="tambah unit" data-menu="armada tambah">
                <td style="text-align:center;color:var(--violet);font-weight:700;">5</td>
                <td style="font-weight:500;">Tambah unit baru</td>
                <td><code>Armada → Tambah Unit</code></td>
                <td style="color:var(--gray-500);">Pilih Owned atau Vendor</td>
              </tr>
              <tr data-action="maintenance" data-menu="armada maintenance">
                <td style="text-align:center;color:var(--violet);font-weight:700;">6</td>
                <td style="font-weight:500;">Input maintenance</td>
                <td><code>Armada → pilih unit → Maintenance</code></td>
                <td style="color:var(--gray-500);">Status unit otomatis Maintenance</td>
              </tr>
              <tr data-action="tambah supir" data-menu="supir tambah">
                <td style="text-align:center;color:var(--violet);font-weight:700;">7</td>
                <td style="font-weight:500;">Tambah supir</td>
                <td><code>Supir → Tambah Supir</code></td>
                <td style="color:var(--gray-500);">Shift: pagi / malam / flexible</td>
              </tr>
              <tr data-action="tambah customer" data-menu="customer tambah">
                <td style="text-align:center;color:var(--blue);font-weight:700;">8</td>
                <td style="font-weight:500;">Tambah customer</td>
                <td><code>Customer → Tambah Customer</code></td>
                <td style="color:var(--gray-500);">Blacklist check otomatis</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- GROUP: FINANCE -->
      <div class="qr-group" data-category="finance">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;padding:0 4px;">
          <span class="badge badge-amber">Keuangan &amp; Invoice</span>
        </div>
        <div class="qr-table-wrap" style="overflow-x:auto;">
          <table class="db-table" style="margin:0;">
            <thead>
              <tr>
                <th style="width:30px;">#</th>
                <th>Aksi</th>
                <th>Menu</th>
                <th>Catatan</th>
              </tr>
            </thead>
            <tbody>
              <tr data-action="catat pembayaran" data-menu="keuangan pembayaran">
                <td style="text-align:center;color:#b45309;font-weight:700;">9</td>
                <td style="font-weight:500;">Catat pembayaran</td>
                <td><code>Keuangan → Pembayaran → Tambah</code></td>
                <td style="color:var(--gray-500);">Tipe: DP / Pelunasan / Denda</td>
              </tr>
              <tr data-action="export laporan" data-menu="laporan export">
                <td style="text-align:center;color:#b45309;font-weight:700;">10</td>
                <td style="font-weight:500;">Export laporan</td>
                <td><code>Laporan → pilih modul → Export</code></td>
                <td style="color:var(--gray-500);">CSV / Excel / PDF</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- GROUP: SALES & CRM -->
      <div class="qr-group" data-category="sales">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;padding:0 4px;">
          <span class="badge badge-rose">Sales &amp; CRM</span>
        </div>
        <div class="qr-table-wrap" style="overflow-x:auto;">
          <table class="db-table" style="margin:0;">
            <thead>
              <tr>
                <th style="width:30px;">#</th>
                <th>Aksi</th>
                <th>Menu</th>
                <th>Catatan</th>
              </tr>
            </thead>
            <tbody>
              <tr data-action="tambah lead" data-menu="crm leads tambah">
                <td style="text-align:center;color:var(--rose);font-weight:700;">11</td>
                <td style="font-weight:500;">Tambah lead CRM</td>
                <td><code>CRM → Leads → Tambah Lead</code></td>
                <td style="color:var(--gray-500);">Pipeline 6 tahap</td>
              </tr>
              <tr data-action="buat campaign" data-menu="crm campaigns tambah">
                <td style="text-align:center;color:var(--rose);font-weight:700;">12</td>
                <td style="font-weight:500;">Buat campaign</td>
                <td><code>CRM → Campaigns → Tambah</code></td>
                <td style="color:var(--gray-500);">Track leads &amp; deal otomatis</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- GROUP: VENDOR & PAYROLL -->
      <div class="qr-group" data-category="vendor">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;padding:0 4px;">
          <span class="badge" style="background:rgba(139,92,246,.1);color:#7c3aed;">Vendor</span>
          <span class="badge" style="background:rgba(59,130,246,.1);color:#2563eb;">Payroll</span>
        </div>
        <div class="qr-table-wrap" style="overflow-x:auto;">
          <table class="db-table" style="margin:0;">
            <thead>
              <tr>
                <th style="width:30px;">#</th>
                <th>Aksi</th>
                <th>Menu</th>
                <th>Catatan</th>
              </tr>
            </thead>
            <tbody>
              <tr data-action="tambah vendor" data-menu="vendor tambah">
                <td style="text-align:center;color:#7c3aed;font-weight:700;">13</td>
                <td style="font-weight:500;">Tambah vendor</td>
                <td><code>Vendor → Tambah Vendor</code></td>
                <td style="color:var(--gray-500);">Upload NPWP + SIUP</td>
              </tr>
              <tr data-action="settlement vendor" data-menu="vendor settlements">
                <td style="text-align:center;color:#7c3aed;font-weight:700;">14</td>
                <td style="font-weight:500;">Settlement vendor</td>
                <td><code>Vendor → Settlements → Buat</code></td>
                <td style="color:var(--gray-500);">Pilih periode + vendor</td>
              </tr>
              <tr data-action="buat payroll" data-menu="payroll periode">
                <td style="text-align:center;color:#2563eb;font-weight:700;">15</td>
                <td style="font-weight:500;">Buat payroll</td>
                <td><code>Payroll → Periode Payroll</code></td>
                <td style="color:var(--gray-500);">Hitung otomatis semua karyawan</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- GROUP: SETTINGS -->
      <div class="qr-group" data-category="settings">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;padding:0 4px;">
          <span class="badge badge-navy">Sistem &amp; Pengaturan</span>
        </div>
        <div class="qr-table-wrap" style="overflow-x:auto;">
          <table class="db-table" style="margin:0;">
            <thead>
              <tr>
                <th style="width:30px;">#</th>
                <th>Aksi</th>
                <th>Menu</th>
                <th>Catatan</th>
              </tr>
            </thead>
            <tbody>
              <tr data-action="ubah pengaturan" data-menu="pengaturan">
                <td style="text-align:center;color:var(--navy);font-weight:700;">16</td>
                <td style="font-weight:500;">Ubah pengaturan</td>
                <td><code>Pengaturan</code></td>
                <td style="color:var(--gray-500);">Profil, Midtrans, Fonnte, Kledo</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

    </div><!-- /quickrefContainer -->

    <p style="margin-top:16px;font-size:var(--ax-text-xs);color:var(--ax-text-subtle);">💡 Klik pada baris untuk menandai aksi yang sering digunakan (disimpan di localStorage).</p>

  </main>
</div>

<script>
// ── Quick Reference: filter + row highlight ────────────────────────────────
(function() {
  const search = document.getElementById('quickrefSearch');
  if (!search) return;

  // Restore saved highlights from localStorage
  try {
    const saved = JSON.parse(localStorage.getItem('remobi-quickref-fav') || '[]');
    saved.forEach(function(action) {
      document.querySelectorAll('tr[data-action="' + action + '"]').forEach(function(row) {
        row.style.background = 'rgba(0,200,150,0.08)';
        row.style.borderLeft = '3px solid #00c896';
      });
    });
  } catch(e) {}

  // Filter on input
  search.addEventListener('input', function() {
    const q = this.value.toLowerCase().trim();
    document.querySelectorAll('.qr-group').forEach(function(group) {
      const rows = group.querySelectorAll('tbody tr');
      let groupVisible = false;
      rows.forEach(function(row) {
        const text = (row.getAttribute('data-action') + ' ' + row.getAttribute('data-menu') + ' ' + row.textContent).toLowerCase();
        const match = text.includes(q);
        row.style.display = match ? '' : 'none';
        if (match) groupVisible = true;
      });
      group.style.display = groupVisible ? '' : 'none';
    });
  });

  // Row click → toggle highlight
  document.querySelectorAll('#quickrefContainer tbody tr').forEach(function(row) {
    row.style.cursor = 'pointer';
    row.addEventListener('click', function() {
      const action = this.getAttribute('data-action');
      if (!action) return;
      const isActive = this.style.borderLeft === '3px solid #00c896';
      // Reset all rows for this action first
      document.querySelectorAll('tr[data-action="' + action + '"]').forEach(function(r) {
        r.style.background = '';
        r.style.borderLeft = '';
      });
      if (!isActive) {
        this.style.background = 'rgba(0,200,150,0.08)';
        this.style.borderLeft = '3px solid #00c896';
        // Save
        try {
          var saved = JSON.parse(localStorage.getItem('remobi-quickref-fav') || '[]');
          if (!saved.includes(action)) saved.push(action);
          localStorage.setItem('remobi-quickref-fav', JSON.stringify(saved));
        } catch(e) {}
      } else {
        // Remove from saved
        try {
          var saved = JSON.parse(localStorage.getItem('remobi-quickref-fav') || '[]');
          saved = saved.filter(function(a) { return a !== action; });
          localStorage.setItem('remobi-quickref-fav', JSON.stringify(saved));
        } catch(e) {}
      }
    });
  });
})();
</script>

</body>
</html>
