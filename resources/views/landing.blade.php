<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Remobi - Rental Mobil Management System</title>
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16.png">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Montserrat:wght@500;600;700;800&display=swap');
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --navy: #0f172a; --navy-light: #1e293b; --teal: #00c896; --teal-dark: #00a67a;
      --teal-wash: rgba(0,200,150,0.08); --white: #ffffff; --gray-50: #f8fafc;
      --gray-100: #f1f5f9; --gray-200: #e2e8f0; --gray-300: #cbd5e1;
      --gray-400: #94a3b8; --gray-500: #64748b; --gray-600: #475569;
      --gray-700: #334155; --gray-800: #1e293b; --gray-900: #0f172a;
      --radius: 8px; --radius-lg: 12px; --radius-xl: 16px;
      --shadow-sm: 0 1px 2px rgba(0,0,0,0.05);
      --shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
      --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -2px rgba(0,0,0,0.1);
      --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -4px rgba(0,0,0,0.1);
      --shadow-xl: 0 20px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1);
    }
    html { scroll-behavior: smooth; }
    body { font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif; color: var(--gray-700); line-height: 1.6; background: var(--white); -webkit-font-smoothing: antialiased; }
    .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }

    /* NAV */
    .nav { position: fixed; top: 0; left: 0; right: 0; z-index: 100; background: rgba(255,255,255,0.92); backdrop-filter: blur(12px); border-bottom: 1px solid var(--gray-200); transition: box-shadow 0.2s; }
    .nav.scrolled { box-shadow: var(--shadow-md); }
    .nav-inner { display: flex; align-items: center; justify-content: space-between; height: 64px; }
    .nav-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
    .nav-logo-icon { width: 32px; height: 32px; background: var(--teal); border-radius: 6px; display: flex; align-items: center; justify-content: center; color: white; font-family: 'Montserrat', sans-serif; font-weight: 800; font-size: 16px; }
    .nav-logo-text { font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 20px; color: var(--navy); }
    .nav-links { display: flex; align-items: center; gap: 32px; }
    .nav-links a { font-size: 14px; font-weight: 500; color: var(--gray-600); text-decoration: none; transition: color 0.15s; }
    .nav-links a:hover { color: var(--teal-dark); }
    .nav-cta { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: var(--teal); color: white; border-radius: var(--radius); font-size: 14px; font-weight: 600; text-decoration: none; transition: background 0.15s, transform 0.1s; }
    .nav-cta:hover { background: var(--teal-dark); transform: translateY(-1px); }

    /* HERO */
    .hero { padding: 140px 0 80px; background: linear-gradient(135deg, var(--gray-50) 0%, var(--teal-wash) 50%, var(--gray-50) 100%); }
    .hero-inner { display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center; }
    .hero-badge { display: inline-flex; align-items: center; gap: 8px; padding: 6px 14px; background: var(--teal-wash); border: 1px solid rgba(0,200,150,0.2); border-radius: 100px; font-size: 13px; font-weight: 500; color: var(--teal-dark); margin-bottom: 20px; }
    .hero-badge-dot { width: 6px; height: 6px; border-radius: 50%; background: var(--teal); animation: pulse 2s infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }
    .hero h1 { font-family: 'Montserrat', sans-serif; font-size: 48px; font-weight: 800; line-height: 1.1; color: var(--navy); margin-bottom: 20px; letter-spacing: -0.02em; }
    .hero h1 span { color: var(--teal); }
    .hero-desc { font-size: 18px; color: var(--gray-500); line-height: 1.7; margin-bottom: 32px; max-width: 520px; }
    .hero-actions { display: flex; gap: 12px; align-items: center; margin-bottom: 48px; }
    .btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 14px 28px; background: var(--teal); color: white; border-radius: var(--radius); font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.15s; box-shadow: 0 4px 14px rgba(0,200,150,0.25); }
    .btn-primary:hover { background: var(--teal-dark); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(0,200,150,0.35); }
    .btn-secondary { display: inline-flex; align-items: center; gap: 8px; padding: 14px 28px; background: white; color: var(--navy); border: 1px solid var(--gray-200); border-radius: var(--radius); font-size: 15px; font-weight: 500; text-decoration: none; transition: all 0.15s; }
    .btn-secondary:hover { border-color: var(--gray-300); box-shadow: var(--shadow); }
    .hero-stats { display: flex; gap: 40px; }
    .hero-stat-num { font-family: 'Montserrat', sans-serif; font-size: 28px; font-weight: 800; color: var(--navy); }
    .hero-stat-label { font-size: 13px; color: var(--gray-400); font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em; }
    .hero-visual { position: relative; }
    .hero-mockup { background: var(--white); border-radius: var(--radius-xl); box-shadow: var(--shadow-xl); overflow: hidden; border: 1px solid var(--gray-200); }
    .hero-mockup-bar { display: flex; align-items: center; gap: 6px; padding: 12px 16px; background: var(--gray-50); border-bottom: 1px solid var(--gray-200); }
    .hero-mockup-dot { width: 10px; height: 10px; border-radius: 50%; }
    .hero-mockup-dot:nth-child(1) { background: #ef4444; }
    .hero-mockup-dot:nth-child(2) { background: #f59e0b; }
    .hero-mockup-dot:nth-child(3) { background: #22c55e; }
    .hero-mockup-content { padding: 24px; }
    .mock-kpi-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 16px; }
    .mock-kpi { background: var(--gray-50); border-radius: var(--radius); padding: 12px; }
    .mock-kpi-label { font-size: 11px; color: var(--gray-400); margin-bottom: 4px; }
    .mock-kpi-value { font-family: 'Montserrat', sans-serif; font-size: 20px; font-weight: 700; color: var(--navy); }
    .mock-kpi-delta { font-size: 11px; font-weight: 600; }
    .mock-kpi-delta.up { color: var(--teal); }
    .mock-table { width: 100%; border-collapse: collapse; }
    .mock-table th { font-size: 10px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--gray-400); text-align: left; padding: 8px 0; border-bottom: 1px solid var(--gray-200); }
    .mock-table td { font-size: 12px; padding: 10px 0; border-bottom: 1px solid var(--gray-100); color: var(--gray-600); }
    .mock-badge { display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 100px; font-size: 10px; font-weight: 600; }
    .mock-badge-green { background: rgba(0,200,150,0.1); color: var(--teal-dark); }
    .mock-badge-yellow { background: rgba(245,158,11,0.1); color: #b45309; }
    .mock-badge-red { background: rgba(239,68,68,0.1); color: #dc2626; }

    /* FEATURES */
    .features { padding: 80px 0; }
    .section-header { text-align: center; margin-bottom: 56px; }
    .section-eyebrow { font-size: 13px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; color: var(--teal); margin-bottom: 12px; }
    .section-title { font-family: 'Montserrat', sans-serif; font-size: 36px; font-weight: 800; color: var(--navy); margin-bottom: 16px; letter-spacing: -0.02em; }
    .section-desc { font-size: 18px; color: var(--gray-500); max-width: 600px; margin: 0 auto; line-height: 1.7; }
    .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
    .feature-card { background: var(--white); border: 1px solid var(--gray-200); border-radius: var(--radius-lg); padding: 28px; transition: all 0.2s; }
    .feature-card:hover { border-color: var(--teal); box-shadow: 0 8px 24px rgba(0,200,150,0.12); transform: translateY(-2px); }
    .feature-icon { width: 44px; height: 44px; border-radius: var(--radius); display: flex; align-items: center; justify-content: center; margin-bottom: 16px; }
    .feature-icon svg { width: 22px; height: 22px; }
    .fi-teal { background: var(--teal-wash); color: var(--teal-dark); }
    .fi-navy { background: rgba(15,23,42,0.06); color: var(--navy); }
    .fi-amber { background: rgba(245,158,11,0.1); color: #b45309; }
    .fi-violet { background: rgba(139,92,246,0.1); color: #7c3aed; }
    .fi-rose { background: rgba(239,68,68,0.1); color: #dc2626; }
    .fi-blue { background: rgba(59,130,246,0.1); color: #2563eb; }
    .feature-card h3 { font-family: 'Montserrat', sans-serif; font-size: 16px; font-weight: 700; color: var(--navy); margin-bottom: 8px; }
    .feature-card p { font-size: 14px; color: var(--gray-500); line-height: 1.6; }

    /* MODULES */
    .modules { padding: 80px 0; background: var(--gray-50); }
    .modules-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .module-card { background: var(--white); border: 1px solid var(--gray-200); border-radius: var(--radius-lg); padding: 24px; transition: all 0.2s; }
    .module-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-2px); }
    .module-num { font-family: 'Montserrat', sans-serif; font-size: 11px; font-weight: 700; color: var(--teal); margin-bottom: 8px; letter-spacing: 0.05em; }
    .module-card h3 { font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
    .module-card p { font-size: 13px; color: var(--gray-400); line-height: 1.5; }
    .module-tags { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 12px; }
    .module-tag { padding: 2px 8px; border-radius: 100px; font-size: 10px; font-weight: 600; background: var(--gray-100); color: var(--gray-500); }

    /* WORKFLOW */
    .workflow { padding: 80px 0; }
    .workflow-steps { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; position: relative; }
    .workflow-step { text-align: center; position: relative; }
    .workflow-step-num { width: 48px; height: 48px; border-radius: 50%; background: var(--teal); color: white; display: flex; align-items: center; justify-content: center; font-family: 'Montserrat', sans-serif; font-size: 18px; font-weight: 800; margin: 0 auto 16px; }
    .workflow-step h3 { font-family: 'Montserrat', sans-serif; font-size: 15px; font-weight: 700; color: var(--navy); margin-bottom: 8px; }
    .workflow-step p { font-size: 13px; color: var(--gray-500); line-height: 1.6; }
    .workflow-connector { position: absolute; top: 24px; left: calc(50% + 32px); right: calc(-50% + 32px); height: 2px; background: var(--gray-200); }
    .workflow-step:last-child .workflow-connector { display: none; }

    /* CTA */
    .cta { padding: 80px 0; background: var(--navy); color: white; }
    .cta-inner { text-align: center; }
    .cta h2 { font-family: 'Montserrat', sans-serif; font-size: 36px; font-weight: 800; margin-bottom: 16px; letter-spacing: -0.02em; }
    .cta p { font-size: 18px; color: var(--gray-400); margin-bottom: 32px; max-width: 560px; margin-left: auto; margin-right: auto; }
    .cta-actions { display: flex; gap: 16px; justify-content: center; }

    /* FOOTER */
    .footer { padding: 48px 0 24px; border-top: 1px solid var(--gray-200); }
    .footer-inner { display: flex; justify-content: space-between; align-items: center; }
    .footer-copy { font-size: 13px; color: var(--gray-400); }
    .footer-links { display: flex; gap: 24px; }
    .footer-links a { font-size: 13px; color: var(--gray-400); text-decoration: none; }
    .footer-links a:hover { color: var(--teal); }

    @media (max-width: 1024px) {
      .hero-inner { grid-template-columns: 1fr; }
      .hero-visual { display: none; }
      .hero h1 { font-size: 36px; }
      .features-grid { grid-template-columns: repeat(2, 1fr); }
      .modules-grid { grid-template-columns: repeat(2, 1fr); }
      .workflow-steps { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
      .hero h1 { font-size: 28px; }
      .hero-actions { flex-direction: column; align-items: stretch; }
      .hero-stats { flex-direction: column; gap: 16px; }
      .features-grid { grid-template-columns: 1fr; }
      .modules-grid { grid-template-columns: 1fr; }
      .workflow-steps { grid-template-columns: 1fr; }
      .nav-links { display: none; }
    }
  </style>
</head>
<body>

<!-- NAV -->
<nav class="nav" id="nav">
  <div class="container">
    <div class="nav-inner">
      <a href="/landing" class="nav-logo">
        <div class="nav-logo-icon">R</div>
        <div class="nav-logo-text">Remobi</div>
      </a>
      <div class="nav-links">
        <a href="#features">Fitur</a>
        <a href="#modules">Modul</a>
        <a href="#workflow">Alur Kerja</a>
        <a href="/docs">Dokumentasi</a>
      </div>
      <a href="/login" class="nav-cta">Masuk ke App</a>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero" id="hero">
  <div class="container">
    <div class="hero-inner">
      <div>
        <div class="hero-badge">
          <span class="hero-badge-dot"></span>
          Sistem Manajemen Rental Mobil #1 Indonesia
        </div>
        <h1>Kelola Rental Mobil <span>Lebih Mudah</span>, Lebih Untung</h1>
        <p class="hero-desc">Dari booking sampai settlement, dari armada sampai keuangan. Semua dalam satu dashboard. Tidak perlu spreadsheet lagi.</p>
        <div class="hero-actions">
          <a href="/register" class="btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
            Mulai Gratis
          </a>
          <a href="/docs" class="btn-secondary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            Lihat Dokumentasi
          </a>
        </div>
        <div class="hero-stats">
          <div><div class="hero-stat-num">56</div><div class="hero-stat-label">Tabel Database</div></div>
          <div><div class="hero-stat-num">22+</div><div class="hero-stat-label">Modul Bisnis</div></div>
          <div><div class="hero-stat-num">PPN 11%</div><div class="hero-stat-label">Tax Compliant</div></div>
        </div>
      </div>
      <div class="hero-visual">
        <div class="hero-mockup">
          <div class="hero-mockup-bar">
            <span class="hero-mockup-dot"></span>
            <span class="hero-mockup-dot"></span>
            <span class="hero-mockup-dot"></span>
          </div>
          <div class="hero-mockup-content">
            <div class="mock-kpi-row">
              <div class="mock-kpi"><div class="mock-kpi-label">Booking Aktif</div><div class="mock-kpi-value">12</div><div class="mock-kpi-delta up">+8%</div></div>
              <div class="mock-kpi"><div class="mock-kpi-label">Revenue</div><div class="mock-kpi-value">Rp48jt</div><div class="mock-kpi-delta up">+23%</div></div>
              <div class="mock-kpi"><div class="mock-kpi-label">Unit Tersedia</div><div class="mock-kpi-value">8</div><div class="mock-kpi-delta" style="color:var(--gray-400);">67%</div></div>
            </div>
            <table class="mock-table">
              <thead><tr><th>Booking</th><th>Customer</th><th>Unit</th><th>Status</th></tr></thead>
              <tbody>
                <tr><td style="font-weight:600;">BK-20260804</td><td>PT Maju Jaya</td><td>Innova Reborn</td><td><span class="mock-badge mock-badge-green">Aktif</span></td></tr>
                <tr><td style="font-weight:600;">BK-20260805</td><td>Budi Santoso</td><td>CR-V Turbo</td><td><span class="mock-badge mock-badge-yellow">DP</span></td></tr>
                <tr><td style="font-weight:600;">BK-20260806</td><td>Andi Wijaya</td><td>Avanza</td><td><span class="mock-badge mock-badge-green">Aktif</span></td></tr>
                <tr><td style="font-weight:600;">BK-20260807</td><td>Sari Dewi</td><td>Xpander</td><td><span class="mock-badge mock-badge-red">Batal</span></td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="features" id="features">
  <div class="container">
    <div class="section-header">
      <div class="section-eyebrow">Kenapa Remobi?</div>
      <h2 class="section-title">Semua yang bisnis rental lu butuhin</h2>
      <p class="section-desc">Dari operasional harian sampai laporan keuangan. Dari 1 unit sampai 100+ unit. Remobi bisa handle semuanya.</p>
    </div>
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon fi-teal">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <h3>Booking & Operasional</h3>
        <p>Alur lengkap dari inquiry, booking, kontrak, serah terima, sampai pengembalian. PPN 11% otomatis dihitung.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon fi-navy">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
        </div>
        <h3>Armada & Vendor</h3>
        <p>Kelola unit milik sendiri dan unit vendor dalam satu sistem. Bagi hasil otomatis, settlement bulanan atau per booking.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon fi-amber">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <h3>Keuangan & PPN</h3>
        <p>Invoice otomatis, PPN 11% compliant, laporan pajak bulanan, revenue analytics real-time. Siap audit kapan aja.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon fi-violet">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <h3>Supir & Payroll</h3>
        <p>Manajemen shift supir, tarif harian, overtime, konflik driver. Integrasikan ke payroll bulanan tanpa ribet.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon fi-rose">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <h3>Customer Risk & Blacklist</h3>
        <p>Deteksi otomatis customer bermasalah. Risk scoring: good, flagged, blacklist. Cross-check antar cabang.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon fi-blue">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <h3>Dynamic Pricing</h3>
        <p>Tarif musiman (high season +50%), promo code, corporate rate, long-term discount. Optimalkan revenue tiap hari.</p>
      </div>
    </div>
  </div>
</section>

<!-- MODULES -->
<section class="modules" id="modules">
  <div class="container">
    <div class="section-header">
      <div class="section-eyebrow">Modul Lengkap</div>
      <h2 class="section-title">22+ Modul, Satu Dashboard</h2>
      <p class="section-desc">Setiap aspek bisnis rental mobil tertangani. Tidak ada lagi data tercecer.</p>
    </div>
    <div class="modules-grid">
      <div class="module-card"><div class="module-num">01</div><h3>Booking</h3><p>Short-term & long-term booking dengan status tracking lengkap.</p><div class="module-tags"><span class="module-tag">Inquiry</span><span class="module-tag">Confirmed</span><span class="module-tag">Active</span></div></div>
      <div class="module-card"><div class="module-num">02</div><h3>Armada / Unit</h3><p>Kelola mobil milik sendiri dan vendor. Status real-time: available, rented, maintenance.</p><div class="module-tags"><span class="module-tag">Owned</span><span class="module-tag">Vendor</span></div></div>
      <div class="module-card"><div class="module-num">03</div><h3>Customer</h3><p>Database customer dengan risk scoring: good, flagged, blacklist.</p><div class="module-tags"><span class="module-tag">Individual</span><span class="module-tag">Corporate</span></div></div>
      <div class="module-card"><div class="module-num">04</div><h3>Supir / Driver</h3><p>Shift management, tarif harian, overtime, dan conflict tracking.</p><div class="module-tags"><span class="module-tag">Pagi</span><span class="module-tag">Malam</span><span class="module-tag">Flexible</span></div></div>
      <div class="module-card"><div class="module-num">05</div><h3>Inspeksi</h3><p>Catat kondisi unit saat serah terima awal dan akhir. Fuel policy, denda BBM, kerusakan.</p><div class="module-tags"><span class="module-tag">Awal</span><span class="module-tag">Akhir</span></div></div>
      <div class="module-card"><div class="module-num">06</div><h3>Pembayaran</h3><p>DP, pelunasan, denda, extra, refund. Multi-metode: tunai, transfer, QRIS, kartu.</p><div class="module-tags"><span class="module-tag">DP</span><span class="module-tag">Pelunasan</span><span class="module-tag">Denda</span></div></div>
      <div class="module-card"><div class="module-num">07</div><h3>Invoice & PPN</h3><p>Auto-generate invoice dengan PPN 11%. Faktur pajak siap setor.</p><div class="module-tags"><span class="module-tag">DPP</span><span class="module-tag">PPN 11%</span><span class="module-tag">Faktur</span></div></div>
      <div class="module-card"><div class="module-num">08</div><h3>Vendor Settlement</h3><p>Bagi hasil dengan pemilik mobil. Per booking atau bulanan. Status: outstanding, partial, paid.</p><div class="module-tags"><span class="module-tag">Booking</span><span class="module-tag">Bulanan</span></div></div>
      <div class="module-card"><div class="module-num">09</div><h3>Asuransi</h3><p>Polis kendaraan dan klaim. Comprehensive, third party, fire & theft.</p><div class="module-tags"><span class="module-tag">All Risk</span><span class="module-tag">TJH</span></div></div>
      <div class="module-card"><div class="module-num">10</div><h3>Dynamic Pricing</h3><p>Seasonal multiplier, promo code, corporate rate. Revenue optimization.</p><div class="module-tags"><span class="module-tag">High Season</span><span class="module-tag">Promo</span></div></div>
      <div class="module-card"><div class="module-num">11</div><h3>Kontrak</h3><p>Kontrak sewa resmi. Jaminan KTP, BPKB, atau deposit tunai.</p><div class="module-tags"><span class="module-tag">KTP</span><span class="module-tag">BPKB</span><span class="module-tag">Deposit</span></div></div>
      <div class="module-card"><div class="module-num">12</div><h3>Blacklist</h3><p>Daftar hitam KTP/SIM. Cek otomatis saat booking. Lindungi bisnis dari fraud.</p><div class="module-tags"><span class="module-tag">Fraud</span><span class="module-tag">Cross-check</span></div></div>
    </div>
  </div>
</section>

<!-- WORKFLOW -->
<section class="workflow" id="workflow">
  <div class="container">
    <div class="section-header">
      <div class="section-eyebrow">Alur Kerja</div>
      <h2 class="section-title">Dari Inquiry sampai Settlement</h2>
      <p class="section-desc">Proses bisnis rental yang terstruktur. Tiap langkah tertangani sistem.</p>
    </div>
    <div class="workflow-steps">
      <div class="workflow-step">
        <div class="workflow-step-num">1</div>
        <h3>Inquiry & Booking</h3>
        <p>Customer tanya harga. Cek blacklist. Pilih paket. Lock unit. Bayar DP.</p>
      </div>
      <div class="workflow-step">
        <div class="workflow-step-num">2</div>
        <h3>Serah Terima</h3>
        <p>Inspeksi unit awal. Catat KM, BBM, kondisi. Buat kontrak. Serah kunci.</p>
      </div>
      <div class="workflow-step">
        <div class="workflow-step-num">3</div>
        <h3>Pengembalian</h3>
        <p>Inspeksi akhir. Hitung denda BBM/km lebih. Pelunasan. Kembalikan jaminan.</p>
      </div>
      <div class="workflow-step">
        <div class="workflow-step-num">4</div>
        <h3>Settlement</h3>
        <p>Invoice + PPN. Bayar vendor (kalau unit vendor). Laporan revenue bulanan.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta" id="cta">
  <div class="container">
    <div class="cta-inner">
      <h2>Siap Kelola Rental Lebih Efisien?</h2>
      <p>Mulai dari booking sampai keuangan. Semua dalam satu dashboard. Tidak perlu lagi spreadsheet kacau.</p>
      <div class="cta-actions">
        <a href="/register" class="btn-primary" style="background: var(--teal);">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
          Mulai Gratis Sekarang
        </a>
        <a href="/docs" class="btn-secondary" style="background: transparent; color: white; border-color: rgba(255,255,255,0.2);">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
          Baca Dokumentasi
        </a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="footer-inner">
      <div class="footer-copy">&copy; 2026 Remobi. All rights reserved.</div>
      <div class="footer-links">
        <a href="/docs">Dokumentasi</a>
        <a href="/landing#features">Fitur</a>
        <a href="/landing#modules">Modul</a>
      </div>
    </div>
  </div>
</footer>

<script>
  window.addEventListener('scroll', () => {
    document.getElementById('nav').classList.toggle('scrolled', window.scrollY > 10);
  });
</script>
</body>
</html>