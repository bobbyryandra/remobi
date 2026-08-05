<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dokumentasi Remobi - Panduan Lengkap Sistem Rental Mobil</title>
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

    /* BADGES */
    .badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 100px; font-size: 11px; font-weight: 600; }
    .badge-teal { background: rgba(0,200,150,0.1); color: var(--teal-dark); }
    .badge-amber { background: rgba(245,158,11,0.1); color: #b45309; }
    .badge-violet { background: rgba(139,92,246,0.1); color: #7c3aed; }
    .badge-rose { background: rgba(239,68,68,0.1); color: #dc2626; }
    .badge-blue { background: rgba(59,130,246,0.1); color: #2563eb; }
    .badge-navy { background: rgba(15,23,42,0.06); color: var(--navy); }

    /* CARDS */
    .card { background: var(--white); border: 1px solid var(--gray-200); border-radius: var(--radius-lg); padding: 24px; margin-bottom: 20px; }
    .card-header { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
    .card-icon { width: 40px; height: 40px; border-radius: var(--radius); display: flex; align-items: center; justify-content: center; }
    .card-icon svg { width: 20px; height: 20px; }
    .card-icon-teal { background: var(--teal-wash); color: var(--teal-dark); }
    .card-icon-navy { background: rgba(15,23,42,0.06); color: var(--navy); }
    .card-icon-amber { background: rgba(245,158,11,0.1); color: #b45309; }
    .card-icon-violet { background: rgba(139,92,246,0.1); color: #7c3aed; }
    .card-icon-rose { background: rgba(239,68,68,0.1); color: #dc2626; }
    .card-icon-blue { background: rgba(59,130,246,0.1); color: #2563eb; }
    .card-title { font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--navy); }
    .card-subtitle { font-size: 13px; color: var(--gray-400); }

    /* DB TABLE */
    .db-table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 16px; }
    .db-table th { background: var(--gray-50); text-align: left; padding: 10px 14px; font-weight: 600; color: var(--gray-700); border-bottom: 2px solid var(--gray-200); font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em; }
    .db-table td { padding: 8px 14px; border-bottom: 1px solid var(--gray-100); color: var(--gray-600); }
    .db-table td:first-child { font-weight: 600; color: var(--navy); font-family: var(--font-mono); font-size: 12px; }
    .db-table tr:hover td { background: var(--gray-50); }
    .db-type { font-family: var(--font-mono); font-size: 11px; color: var(--teal-dark); background: var(--teal-wash); padding: 1px 6px; border-radius: 4px; }
    .db-enum { font-family: var(--font-mono); font-size: 11px; color: #7c3aed; background: rgba(139,92,246,0.08); padding: 1px 6px; border-radius: 4px; }
    .db-fk { font-family: var(--font-mono); font-size: 11px; color: #2563eb; background: rgba(59,130,246,0.08); padding: 1px 6px; border-radius: 4px; }

    /* FLOW */
    .flow { display: flex; align-items: center; gap: 0; margin-bottom: 24px; overflow-x: auto; }
    .flow-step { display: flex; align-items: center; gap: 10px; padding: 12px 18px; background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: var(--radius); white-space: nowrap; }
    .flow-step-num { font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 800; color: var(--teal); }
    .flow-step-label { font-size: 13px; font-weight: 600; color: var(--navy); }
    .flow-arrow { font-size: 18px; color: var(--gray-300); margin: 0 4px; flex-shrink: 0; }

    /* ALERT */
    .alert { padding: 16px 20px; border-radius: var(--radius); border-left: 3px solid; margin-bottom: 20px; }
    .alert-info { background: rgba(59,130,246,0.06); border-color: var(--blue); }
    .alert-warning { background: rgba(245,158,11,0.06); border-color: var(--amber); }
    .alert-tip { background: var(--teal-wash); border-color: var(--teal); }
    .alert-title { font-weight: 700; font-size: 14px; color: var(--navy); margin-bottom: 4px; }
    .alert-text { font-size: 13px; color: var(--gray-600); line-height: 1.6; }

    /* GRID */
    .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 20px; }
    .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px; }
    .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }

    .stat-card { background: var(--gray-50); border: 1px solid var(--gray-200); border-radius: var(--radius); padding: 16px; text-align: center; }
    .stat-num { font-family: 'Montserrat', sans-serif; font-size: 28px; font-weight: 800; color: var(--navy); }
    .stat-label { font-size: 12px; color: var(--gray-400); font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; }

    @media (max-width: 1024px) { .docs-layout { grid-template-columns: 1fr; } .sidebar { display: none; } .main { padding: 24px; } .grid-2, .grid-3, .grid-4 { grid-template-columns: 1fr; } }
  </style>
</head>
<body>
<div class="docs-layout">
  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="sidebar-logo-icon">R</div>
      <div class="sidebar-logo-text">Remobi</div>
      <span class="sidebar-badge">Docs</span>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Mulai</div>
      <a href="#overview" class="sidebar-link active"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Overview</a>
      <a href="#architecture" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>Arsitektur</a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Modul Utama</div>
      <a href="#booking" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>Booking</a>
      <a href="#unit" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 17h2v4H5z"/><path d="M17 17h2v4h-2z"/><rect x="3" y="11" width="18" height="6" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>Armada / Unit</a>
      <a href="#customer" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>Customer</a>
      <a href="#driver" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>Supir / Driver</a>
      <a href="#inspection" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>Inspeksi</a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Keuangan</div>
      <a href="#payment" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>Pembayaran</a>
      <a href="#invoice" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>Invoice & PPN</a>
      <a href="#vendor-settlement" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>Vendor Settlement</a>
      <a href="#revenue" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>Revenue Analitik</a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Operasional</div>
      <a href="#vendor" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>Vendor</a>
      <a href="#insurance" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>Asuransi</a>
      <a href="#pricing" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>Pricing & Promo</a>
      <a href="#contract" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>Kontrak</a>
      <a href="#blacklist" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>Blacklist</a>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Teknis</div>
      <a href="#database" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>Database</a>
      <a href="#tech-stack" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>Tech Stack</a>
      <a href="#roadmap" class="sidebar-link"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>Roadmap</a>
    </div>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="main">

    <h1>Dokumentasi Remobi</h1>
    <p style="font-size:18px;color:var(--gray-500);margin-bottom:32px;">Panduan lengkap sistem manajemen rental mobil. Dari arsitektur bisnis sampai detail setiap modul dan tabel database.</p>

    <div class="grid-4" style="margin-bottom:48px;">
      <div class="stat-card"><div class="stat-num">56</div><div class="stat-label">Tabel Database</div></div>
      <div class="stat-card"><div class="stat-num">22+</div><div class="stat-label">Modul Bisnis</div></div>
      <div class="stat-card"><div class="stat-num">151+</div><div class="stat-label">Routes</div></div>
      <div class="stat-card"><div class="stat-num" style="color:var(--teal);">PPN 11%</div><div class="stat-label">Tax Compliant</div></div>
    </div>

    <!-- OVERVIEW -->
    <h2 id="overview">Overview</h2>
    <p>Remobi adalah sistem manajemen rental mobil single-tenant. Dirancang untuk satu perusahaan rental yang mengelola armada sendiri dan/atau unit vendor. Semua proses bisnis, dari booking pertama sampai settlement akhir, berjalan dalam satu dashboard.</p>

    <div class="alert alert-tip">
      <div class="alert-title">4 Core Layer Bisnis</div>
      <div class="alert-text">Bisnis rental mobil punya 4 mesin yang jalan bersamaan. Tiap layer punya frekuensi, tujuan, dan output berbeda.</div>
    </div>

    <div class="grid-4">
      <div class="card" style="border-color:var(--teal);">
        <div class="card-header"><div class="card-icon card-icon-teal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div><div><div class="card-title">Layer A: Daily</div><div class="card-subtitle">Core engine</div></div></div>
        <p style="font-size:13px;color:var(--gray-500);">Uang masuk tiap hari. Inquiry -> Booking -> Kontrak -> Serah Terima -> Sewa -> Kembali -> Settlement.</p>
      </div>
      <div class="card" style="border-color:var(--violet);">
        <div class="card-header"><div class="card-icon card-icon-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg></div><div><div class="card-title">Layer B: Parallel</div><div class="card-subtitle">Jaga armada</div></div></div>
        <p style="font-size:13px;color:var(--gray-500);">Maintenance, service, pajak, finance harian -> bulanan. Jalan di belakang layar.</p>
      </div>
      <div class="card" style="border-color:var(--amber);">
        <div class="card-header"><div class="card-icon card-icon-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><div><div class="card-title">Layer C: Periodik</div><div class="card-subtitle">Investasi armada</div></div></div>
        <p style="font-size:13px;color:var(--gray-500);">Beli baru atau ganti lama. Evaluasi -> Survey -> Beli (cash/kredit) -> Disposal.</p>
      </div>
      <div class="card" style="border-color:#2563eb;">
        <div class="card-header"><div class="card-icon card-icon-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><div><div class="card-title">Vendor: Cross-cut</div><div class="card-subtitle">Rent-to-rent</div></div></div>
        <p style="font-size:13px;color:var(--gray-500);">Booking vendor unit -> Vendor cost = COGS -> Settlement dual mode. Mempengaruhi semua layer.</p>
      </div>
    </div>

    <!-- ARCHITECTURE -->
    <h2 id="architecture">Arsitektur Sistem</h2>
    <p>Alur data utama dari inquiry customer sampai settlement keuangan:</p>

    <div class="flow">
      <div class="flow-step"><span class="flow-step-num">01</span><span class="flow-step-label">Inquiry</span></div>
      <span class="flow-arrow">-></span>
      <div class="flow-step"><span class="flow-step-num">02</span><span class="flow-step-label">Blacklist Check</span></div>
      <span class="flow-arrow">-></span>
      <div class="flow-step"><span class="flow-step-num">03</span><span class="flow-step-label">Cek Tanggal</span></div>
      <span class="flow-arrow">-></span>
      <div class="flow-step"><span class="flow-step-num">04</span><span class="flow-step-label">Pilih Paket</span></div>
      <span class="flow-arrow">-></span>
      <div class="flow-step"><span class="flow-step-num">05</span><span class="flow-step-label">Lock Unit</span></div>
      <span class="flow-arrow">-></span>
      <div class="flow-step"><span class="flow-step-num">06</span><span class="flow-step-label">Bayar DP</span></div>
      <span class="flow-arrow">-></span>
      <div class="flow-step"><span class="flow-step-num">07</span><span class="flow-step-label">Kontrak + PPN</span></div>
      <span class="flow-arrow">-></span>
      <div class="flow-step"><span class="flow-step-num">08</span><span class="flow-step-label">Serah Terima</span></div>
    </div>

    <!-- BOOKING -->
    <h2 id="booking">Booking</h2>
    <p>Inti bisnis. Catat penyewaan mobil dari inquiry sampai selesai.</p>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-teal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></div><div><div class="card-title">Modul Booking</div><div class="card-subtitle">22 kolom data, 8 status transaksi</div></div></div>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>no_booking</td><td><span class="db-type">varchar</span></td><td>Kode unik booking (auto-generate)</td></tr>
          <tr><td>customer_id</td><td><span class="db-fk">FK</span></td><td>Customer yang sewa</td></tr>
          <tr><td>unit_id</td><td><span class="db-fk">FK</span></td><td>Mobil yang disewa</td></tr>
          <tr><td>driver_id</td><td><span class="db-fk">FK</span></td><td>Supir (opsional, kalau paket "dengan supir")</td></tr>
          <tr><td>package_id</td><td><span class="db-fk">FK</span></td><td>Paket harga yang dipilih</td></tr>
          <tr><td>tipe</td><td><span class="db-enum">short_term | long_term</span></td><td>Jenis sewa</td></tr>
          <tr><td>tgl_mulai / tgl_selesai</td><td><span class="db-type">date</span></td><td>Periode sewa</td></tr>
          <tr><td>tarif_per_hari</td><td><span class="db-type">numeric</span></td><td>Harga per hari</td></tr>
          <tr><td>subtotal / ppn_rate / ppn_amount / total</td><td><span class="db-type">numeric</span></td><td>Perhitungan harga</td></tr>
          <tr><td>dp / denda / extra_charge</td><td><span class="db-type">numeric</span></td><td>Uang muka, denda, biaya tambahan</td></tr>
          <tr><td>vendor_cost / vendor_margin</td><td><span class="db-type">numeric</span></td><td>Biaya dan margin vendor (kalau unit vendor)</td></tr>
          <tr><td>is_vendor_unit</td><td><span class="db-type">boolean</span></td><td>Apakah mobil milik vendor</td></tr>
          <tr><td>status</td><td><span class="db-enum">inquiry | confirmed | active | completed | cancelled</span></td><td>Status booking</td></tr>
        </tbody>
      </table>
      <div class="alert alert-info">
        <div class="alert-title">Alur Status Booking</div>
        <div class="alert-text">Inquiry (baru) -> Confirmed (DP dibayar) -> Active (unit diserah terima) -> Completed (unit dikembalikan) -> Cancelled (batal)</div>
      </div>
    </div>

    <!-- UNIT -->
    <h2 id="unit">Armada / Unit</h2>
    <p>Database seluruh kendaraan. Mendukung unit milik sendiri dan unit vendor.</p>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-navy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 17h2v4H5z"/><path d="M17 17h2v4h-2z"/><rect x="3" y="11" width="18" height="6" rx="2"/></svg></div><div><div class="card-title">Modul Armada</div><div class="card-subtitle">Milik sendiri + vendor</div></div></div>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>plat_nomor</td><td><span class="db-type">varchar</span></td><td>Nomor polisi (unique)</td></tr>
          <tr><td>merk / model / tahun / warna</td><td><span class="db-type">varchar</span></td><td>Spesifikasi kendaraan</td></tr>
          <tr><td>harga_perolehan</td><td><span class="db-type">numeric</span></td><td>Harga beli mobil</td></tr>
          <tr><td>ownership_type</td><td><span class="db-enum">owned | vendor</span></td><td>Milik sendiri atau vendor</td></tr>
          <tr><td>vendor_contract_id</td><td><span class="db-fk">FK</span></td><td>Kontrak vendor (kalau unit vendor)</td></tr>
          <tr><td>status</td><td><span class="db-enum">available | rented | maintenance</span></td><td>Status ketersediaan</td></tr>
          <tr><td>km_sekarang</td><td><span class="db-type">integer</span></td><td>Kilometer terakhir</td></tr>
        </tbody>
      </table>
    </div>

    <!-- CUSTOMER -->
    <h2 id="customer">Customer</h2>
    <p>Database penyewa dengan risk scoring otomatis. Mendukung individual dan perusahaan.</p>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div><div><div class="card-title">Modul Customer</div><div class="card-subtitle">Risk scoring & blacklist cross-check</div></div></div>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>nama / no_ktp / no_sim</td><td><span class="db-type">varchar</span></td><td>Identitas customer</td></tr>
          <tr><td>tipe</td><td><span class="db-enum">individual | perusahaan</span></td><td>Orang atau PT</td></tr>
          <tr><td>risk_score</td><td><span class="db-enum">good | flagged | blacklist</span></td><td>Penilaian risiko</td></tr>
          <tr><td>risk_notes</td><td><span class="db-type">text</span></td><td>Catatan kenapa flagged/blacklist</td></tr>
        </tbody>
      </table>
      <div class="grid-3">
        <div style="border:2px solid var(--teal);border-radius:var(--radius);padding:14px;text-align:center;">
          <div style="font-family:'Montserrat';font-size:18px;font-weight:700;color:var(--teal);">GOOD</div>
          <div style="font-size:12px;color:var(--gray-500);margin-top:4px;">Riwayat bersih. Booking otomatis approved.</div>
        </div>
        <div style="border:2px solid var(--amber);border-radius:var(--radius);padding:14px;text-align:center;">
          <div style="font-family:'Montserrat';font-size:18px;font-weight:700;color:#b45309;">FLAGGED</div>
          <div style="font-size:12px;color:var(--gray-500);margin-top:4px;">Pernah telat/rusak. Butuh deposit lebih besar.</div>
        </div>
        <div style="border:2px solid var(--rose);border-radius:var(--radius);padding:14px;text-align:center;">
          <div style="font-family:'Montserrat';font-size:18px;font-weight:700;color:#dc2626;">BLACKLIST</div>
          <div style="font-size:12px;color:var(--gray-500);margin-top:4px;">Fraud/bawa kabur. Booking DITOLAK otomatis.</div>
        </div>
      </div>
    </div>

    <!-- DRIVER -->
    <h2 id="driver">Supir / Driver</h2>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-violet"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div><div><div class="card-title">Modul Driver</div><div class="card-subtitle">Shift, tarif, dan conflict tracking</div></div></div>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>nama / no_sim / telp / alamat</td><td><span class="db-type">varchar/text</span></td><td>Identitas supir</td></tr>
          <tr><td>shift</td><td><span class="db-enum">pagi | malam | flexible</span></td><td>Shift kerja</td></tr>
          <tr><td>tarif_harian / tarif_overtime</td><td><span class="db-type">numeric</span></td><td>Biaya supir per hari dan lembur</td></tr>
          <tr><td>status</td><td><span class="db-enum">aktif | cuti | nonaktif</span></td><td>Status ketersediaan</td></tr>
        </tbody>
      </table>
      <p><span class="badge badge-rose">Driver Conflict</span> Catat masalah supir: double booking, SIM expired, blacklisted, unavailable. Status: pending/resolved.</p>
    </div>

    <!-- INSPECTION -->
    <h2 id="inspection">Inspeksi / Serah Terima</h2>
    <p>Catat kondisi unit saat diserahkan (awal) dan dikembalikan (akhir).</p>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-teal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg></div><div><div class="card-title">Modul Inspeksi</div><div class="card-subtitle">Awal (serah) dan akhir (terima)</div></div></div>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>booking_id</td><td><span class="db-fk">FK</span></td><td>Booking terkait</td></tr>
          <tr><td>tipe</td><td><span class="db-enum">awal | akhir</span></td><td>Serah atau terima</td></tr>
          <tr><td>status</td><td><span class="db-enum">lulus | perlu_perbaikan | gagal</span></td><td>Hasil inspeksi</td></tr>
          <tr><td>km / bbm_liter</td><td><span class="db-type">integer/numeric</span></td><td>Kilometer dan bahan bakar</td></tr>
          <tr><td>fuel_policy</td><td><span class="db-enum">full_to_full | bayar_pemakaian</span></td><td>Kebijakan BBM</td></tr>
          <tr><td>kondisi_notes</td><td><span class="db-type">text</span></td><td>Catatan kondisi (penyok, lecet)</td></tr>
        </tbody>
      </table>
    </div>

    <!-- PAYMENT -->
    <h2 id="payment">Pembayaran</h2>
    <p>Catat semua pembayaran dari customer ke Remobi.</p>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><div><div class="card-title">Modul Pembayaran</div><div class="card-subtitle">DP, pelunasan, denda, extra, refund</div></div></div>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>booking_id</td><td><span class="db-fk">FK</span></td><td>Booking yang dibayar</td></tr>
          <tr><td>tipe</td><td><span class="db-enum">dp | pelunasan | denda | extra | refund</span></td><td>Jenis pembayaran</td></tr>
          <tr><td>jumlah</td><td><span class="db-type">numeric</span></td><td>Nominal bayar (Rp)</td></tr>
          <tr><td>ppn_amount / dasar_pengenaan_pajak</td><td><span class="db-type">numeric</span></td><td>PPN dan dasar pengenaan pajak</td></tr>
          <tr><td>metode</td><td><span class="db-enum">tunai | transfer | kartu | qris</span></td><td>Cara bayar</td></tr>
          <tr><td>tgl_bayar / referensi</td><td><span class="db-type">date/varchar</span></td><td>Tanggal dan no. referensi</td></tr>
        </tbody>
      </table>
      <div class="alert alert-warning">
        <div class="alert-title">Contoh Alur Pembayaran</div>
        <div class="alert-text">Customer bayar DP Rp1.000.000 via transfer (tipe=dp, metode=transfer). Nanti bayar pelunasan Rp4.000.000 via QRIS (tipe=pelunasan, metode=qris). Kalau ada denda keterlambatan, catat lagi (tipe=denda).</div>
      </div>
    </div>

    <!-- INVOICE -->
    <h2 id="invoice">Invoice & PPN</h2>
    <p>Generate invoice/faktur untuk customer perusahaan dengan PPN 11% otomatis.</p>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-navy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg></div><div><div class="card-title">Modul Invoice</div><div class="card-subtitle">Faktur resmi dengan PPN 11%</div></div></div>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>no_invoice</td><td><span class="db-type">varchar</span></td><td>Nomor invoice unik (auto-generate)</td></tr>
          <tr><td>dpp</td><td><span class="db-type">numeric</span></td><td>Dasar Pengenaan Pajak (harga sebelum PPN)</td></tr>
          <tr><td>ppn_rate</td><td><span class="db-type">numeric</span></td><td>Tarif PPN (default 11%)</td></tr>
          <tr><td>ppn_amount</td><td><span class="db-type">numeric</span></td><td>Jumlah PPN = DPP x rate</td></tr>
          <tr><td>total</td><td><span class="db-type">numeric</span></td><td>Total = DPP + PPN</td></tr>
          <tr><td>status</td><td><span class="db-enum">draft | sent | paid | cancelled</span></td><td>Status invoice</td></tr>
          <tr><td>due_date</td><td><span class="db-type">date</span></td><td>Tanggal jatuh tempo</td></tr>
        </tbody>
      </table>
      <div class="alert alert-tip">
        <div class="alert-title">Contoh Perhitungan</div>
        <div class="alert-text">Tarif sewa Rp500.000/hari x 3 hari = Rp1.500.000 (DPP). PPN 11% = Rp165.000. Total tagihan = Rp1.665.000.</div>
      </div>
    </div>

    <!-- VENDOR SETTLEMENT -->
    <h2 id="vendor-settlement">Vendor Settlement</h2>
    <p>Pembayaran ke vendor (pemilik mobil yang dititipkan ke Remobi). Dual mode: per booking atau bulanan.</p>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg></div><div><div class="card-title">Vendor Settlement</div><div class="card-subtitle">Bagi hasil dengan pemilik mobil</div></div></div>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>vendor_id</td><td><span class="db-fk">FK</span></td><td>Vendor yang dibayar</td></tr>
          <tr><td>periode_type</td><td><span class="db-enum">booking | bulanan</span></td><td>Mode settlement</td></tr>
          <tr><td>total_hari / total_revenue</td><td><span class="db-type">integer/numeric</span></td><td>Total hari sewa dan pendapatan</td></tr>
          <tr><td>total_vendor_cost / total_margin</td><td><span class="db-type">numeric</span></td><td>Biaya vendor dan margin Remobi</td></tr>
          <tr><td>status</td><td><span class="db-enum">outstanding | partial | paid</span></td><td>Status pembayaran</td></tr>
        </tbody>
      </table>
      <div class="alert alert-info">
        <div class="alert-title">Contoh Alur Vendor</div>
        <div class="alert-text">Mobil Toyota Innova milik PT Sejahtera disewa 5 hari. Revenue Rp5.000.000. Kontrak bagi hasil 70:30. Vendor cost = Rp3.500.000, margin Remobi = Rp1.500.000. Buat settlement status "outstanding". Pas dibayar, ganti ke "paid".</div>
      </div>
    </div>

    <!-- REVENUE -->
    <h2 id="revenue">Revenue Analitik</h2>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-teal"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div><div><div class="card-title">Revenue Analitik</div><div class="card-subtitle">Rekap pendapatan bulanan</div></div></div>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>period</td><td><span class="db-type">varchar</span></td><td>Periode (contoh: "2026-08")</td></tr>
          <tr><td>gross_revenue / ppn_total</td><td><span class="db-type">numeric</span></td><td>Pendapatan kotor dan total PPN</td></tr>
          <tr><td>vendor_costs / payroll_costs / maintenance_costs</td><td><span class="db-type">numeric</span></td><td>Biaya vendor, gaji, dan maintenance</td></tr>
          <tr><td>net_revenue / margin_percent</td><td><span class="db-type">numeric</span></td><td>Pendapatan bersih dan persentase margin</td></tr>
        </tbody>
      </table>
      <p><strong>Rumus:</strong> net_revenue = gross_revenue - ppn_total - vendor_costs - payroll_costs - maintenance_costs. margin_percent = (net_revenue / gross_revenue) x 100%.</p>
    </div>

    <!-- VENDOR -->
    <h2 id="vendor">Vendor</h2>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-blue"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div><div><div class="card-title">Modul Vendor</div><div class="card-subtitle">Pemilik mobil titipan</div></div></div>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>nama_perusahaan / npwp</td><td><span class="db-type">varchar</span></td><td>Identitas vendor</td></tr>
          <tr><td>kontak_person / telepon / email</td><td><span class="db-type">varchar</span></td><td>Kontak vendor</td></tr>
          <tr><td>bank_nama / bank_rekening</td><td><span class="db-type">varchar</span></td><td>Rekening untuk settlement</td></tr>
          <tr><td>status</td><td><span class="db-enum">aktif | nonaktif</span></td><td>Status vendor</td></tr>
        </tbody>
      </table>
    </div>

    <!-- INSURANCE -->
    <h2 id="insurance">Asuransi</h2>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-rose"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div><div><div class="card-title">Polis & Klaim Asuransi</div><div class="card-subtitle">Comprehensive, third party, fire & theft</div></div></div>
      <div class="grid-2">
        <div>
          <h3 style="font-size:14px;font-weight:600;margin-bottom:8px;">Polis (Insurance Policy)</h3>
          <ul style="font-size:13px;"><li>coverage_type: comprehensive / third_party / fire_theft</li><li>coverage_amount: nilai pertanggungan</li><li>deductible: biaya self-risk</li><li>valid_from / valid_until: masa berlaku</li><li>status: active / expired / cancelled</li></ul>
        </div>
        <div>
          <h3 style="font-size:14px;font-weight:600;margin-bottom:8px;">Klaim (Insurance Claim)</h3>
          <ul style="font-size:13px;"><li>policy_id: polis yang digunakan</li><li>tgl_kejadian / deskripsi / lokasi</li><li>status: draft -> submitted -> survey -> approved/rejected -> paid</li><li>Claim Payment: amount, paid_at, metode</li></ul>
        </div>
      </div>
    </div>

    <!-- PRICING -->
    <h2 id="pricing">Pricing & Promo</h2>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-amber"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div><div><div class="card-title">Dynamic Pricing</div><div class="card-subtitle">Seasonal, promo, corporate rate</div></div></div>
      <div class="grid-3">
        <div style="border:1px solid var(--gray-200);border-radius:var(--radius);padding:16px;">
          <h4 style="font-size:14px;font-weight:600;margin-bottom:6px;">Pricing Season</h4>
          <p style="font-size:12px;color:var(--gray-500);line-height:1.5;">Atur multiplier tarif. High season Lebaran +50%, low season weekday -20%. Auto-apply ke booking.</p>
        </div>
        <div style="border:1px solid var(--gray-200);border-radius:var(--radius);padding:16px;">
          <h4 style="font-size:14px;font-weight:600;margin-bottom:6px;">Promo Code</h4>
          <p style="font-size:12px;color:var(--gray-500);line-height:1.5;">Kode diskon: persentase atau nominal. Min booking, max discount, kuota pemakaian, periode berlaku.</p>
        </div>
        <div style="border:1px solid var(--gray-200);border-radius:var(--radius);padding:16px;">
          <h4 style="font-size:14px;font-weight:600;margin-bottom:6px;">Corporate Rate</h4>
          <p style="font-size:12px;color:var(--gray-500);line-height:1.5;">Tarif khusus per perusahaan. Volume discount 10+ booking/bulan. Credit term net 30.</p>
        </div>
      </div>
    </div>

    <!-- CONTRACT -->
    <h2 id="contract">Kontrak</h2>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-navy"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div><div><div class="card-title">Kontrak Sewa</div><div class="card-subtitle">Jaminan: KTP, BPKB, atau deposit tunai</div></div></div>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>no_kontrak</td><td><span class="db-type">varchar</span></td><td>Nomor kontrak unik</td></tr>
          <tr><td>tgl_mulai / tgl_akhir</td><td><span class="db-type">date</span></td><td>Periode kontrak</td></tr>
          <tr><td>jenis_jaminan</td><td><span class="db-enum">ktp | bpkb | deposit_tunai</span></td><td>Jenis jaminan</td></tr>
          <tr><td>nomor_jaminan</td><td><span class="db-type">varchar</span></td><td>Nomor dokumen jaminan</td></tr>
          <tr><td>syarat</td><td><span class="db-type">text</span></td><td>Syarat dan ketentuan</td></tr>
          <tr><td>file_url</td><td><span class="db-type">varchar</span></td><td>File kontrak (PDF)</td></tr>
        </tbody>
      </table>
    </div>

    <!-- BLACKLIST -->
    <h2 id="blacklist">Blacklist</h2>
    <div class="card">
      <div class="card-header"><div class="card-icon card-icon-rose"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg></div><div><div class="card-title">Blacklist Reference</div><div class="card-subtitle">Cross-check customer bermasalah</div></div></div>
      <p>Daftar hitam berdasarkan KTP/SIM. Saat customer baru booking, sistem otomatis cek apakah KTP/SIM-nya ada di daftar blacklist. Kalau ada, booking ditolak.</p>
      <table class="db-table">
        <thead><tr><th>Kolom</th><th>Tipe</th><th>Keterangan</th></tr></thead>
        <tbody>
          <tr><td>no_ktp</td><td><span class="db-type">varchar</span></td><td>KTP yang di-blacklist</td></tr>
          <tr><td>no_sim</td><td><span class="db-type">varchar</span></td><td>SIM (opsional)</td></tr>
          <tr><td>nama</td><td><span class="db-type">varchar</span></td><td>Nama lengkap</td></tr>
          <tr><td>reason</td><td><span class="db-type">text</span></td><td>Alasan blacklist</td></tr>
        </tbody>
      </table>
    </div>

    <!-- DATABASE -->
    <h2 id="database">Database Schema</h2>
    <p>Remobi menggunakan 56 tabel yang terbagi dalam beberapa kelompok:</p>
    <div class="grid-4">
      <div class="stat-card"><div class="stat-num" style="font-size:20px;color:var(--teal);">Layer A</div><div class="stat-label">bookings, payments, contracts, inspections, documents</div></div>
      <div class="stat-card"><div class="stat-num" style="font-size:20px;color:var(--violet);">Layer B</div><div class="stat-label">maintenances, payroll, employees, fuel_logs</div></div>
      <div class="stat-card"><div class="stat-num" style="font-size:20px;color:#b45309;">Layer C</div><div class="stat-label">insurance_policies, units, documents</div></div>
      <div class="stat-card"><div class="stat-num" style="font-size:20px;color:#2563eb;">Vendor</div><div class="stat-label">vendors, vendor_contracts, vendor_settlements, vendor_settlement_items</div></div>
    </div>
    <div class="grid-4">
      <div class="stat-card"><div class="stat-num" style="font-size:20px;color:var(--amber);">PPN</div><div class="stat-label">invoices, tax_reports</div></div>
      <div class="stat-card"><div class="stat-num" style="font-size:20px;color:var(--rose);">Risk</div><div class="stat-label">customer_risk_logs, blacklist_references</div></div>
      <div class="stat-card"><div class="stat-num" style="font-size:20px;color:#2563eb;">GPS</div><div class="stat-label">gps_devices, gps_tracking_logs, gps_geofences, gps_alerts</div></div>
      <div class="stat-card"><div class="stat-num" style="font-size:20px;color:var(--violet);">Pricing</div><div class="stat-label">pricing_seasons, promo_codes, corporate_rates, booking_pricing</div></div>
    </div>

    <!-- TECH STACK -->
    <h2 id="tech-stack">Tech Stack</h2>
    <div class="grid-3">
      <div class="card">
        <h3 style="font-size:15px;font-weight:700;color:var(--navy);margin-bottom:12px;">Backend</h3>
        <ul style="font-size:13px;"><li>Laravel 13</li><li>PHP 8.5</li><li>MySQL (prod) / SQLite (dev)</li><li>52+ controllers, 49+ models</li><li>151+ routes</li></ul>
      </div>
      <div class="card">
        <h3 style="font-size:15px;font-weight:700;color:var(--navy);margin-bottom:12px;">Frontend</h3>
        <ul style="font-size:13px;"><li>Blade + Tailwind CSS v4</li><li>Vireo Admin Template</li><li>Alpine.js (interactivity)</li><li>ApexCharts / Chart.js</li><li>385+ views</li></ul>
      </div>
      <div class="card">
        <h3 style="font-size:15px;font-weight:700;color:var(--navy);margin-bottom:12px;">Integrasi</h3>
        <ul style="font-size:13px;"><li>Midtrans (payment gateway)</li><li>Fonnte API (WhatsApp)</li><li>Cloudflare R2 (storage)</li><li>Kledo (double-entry accounting)</li><li>GPS: third-party API</li></ul>
      </div>
    </div>

    <!-- ROADMAP -->
    <h2 id="roadmap">Roadmap</h2>
    <div class="grid-3">
      <div class="card" style="border-color:var(--teal);">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;"><span class="badge badge-teal">SELESAI</span></div>
        <h3 style="font-size:15px;font-weight:700;margin-bottom:8px;">Phase 1-4</h3>
        <ul style="font-size:13px;"><li>P1: Core (Booking, Unit, Customer, Driver)</li><li>P2: Operasional (Inspection, Payment, Contract)</li><li>P3: Payroll + CRM</li><li>P4: Notifikasi + Report</li></ul>
      </div>
      <div class="card" style="border-color:var(--amber);">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;"><span class="badge badge-amber">ANTRIAN</span></div>
        <h3 style="font-size:15px;font-weight:700;margin-bottom:8px;">Phase 5: Vendor</h3>
        <ul style="font-size:13px;"><li>Vendor master + kontrak CRUD</li><li>Unit ownership_type flag</li><li>Vendor cost auto-calc di booking</li><li>Settlement dual mode</li><li>Vendor payable + aging report</li></ul>
      </div>
      <div class="card" style="border-color:var(--blue);">
        <div style="display:flex;align-items:center;gap:8px;margin-bottom:12px;"><span class="badge badge-blue">RENCANA</span></div>
        <h3 style="font-size:15px;font-weight:700;margin-bottom:8px;">Phase 6: v3</h3>
        <ul style="font-size:13px;"><li>PPN 11% auto-calc + faktur pajak</li><li>Customer Risk scoring + blacklist</li><li>Dynamic Pricing (seasonal, promo)</li><li>Fuel Policy (full-to-full)</li><li>Driver Conflict detection</li><li>Insurance Claim workflow</li><li>GPS Tracking integration</li><li>Online Portal (customer web)</li></ul>
      </div>
    </div>

    <div style="margin-top:64px;padding-top:24px;border-top:2px solid var(--gray-100);text-align:center;">
      <p style="font-size:13px;color:var(--gray-400);">&copy; 2026 Remobi. Dokumentasi ini selalu diupdate sesuai perkembangan sistem.</p>
    </div>

  </main>
</div>
</body>
</html>