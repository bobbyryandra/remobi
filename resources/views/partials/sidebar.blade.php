<aside class="ax-sidebar" role="navigation" aria-label="Primary" x-data="axSidebar()" :data-collapsed="collapsed">
  <!-- ===== BRAND ===== -->
  <div class="ax-sidebar__brand">
    <a class="ax-sidebar__logo" href="{{ url('/') }}" aria-label="Remobi home">
      <span class="ax-sidebar__mark" aria-hidden="true">
        <img src="/src/assets/remobi-logo.png" alt="Remobi" width="28" height="28" style="border-radius:6px;object-fit:contain;" />
      </span>
      <span class="ax-sidebar__wordmark">Remobi</span>
    </a>
  </div>

  <!-- ===== MENU FILTER ===== -->
  <div class="ax-sidebar__search">
    <svg class="ax-icon ax-sidebar__search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
      <path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" />
    </svg>
    <input type="search" class="ax-sidebar__filter" placeholder="Filter menu&hellip;" aria-label="Filter menu"
           @input.debounce.120ms="filter($event.target.value)" @keydown.escape="clearFilter()" x-ref="filter" />
    <button type="button" class="ax-sidebar__filter-clear" x-show="q" @click="clearFilter()" aria-label="Clear filter">
      <svg class="ax-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg>
    </button>
  </div>

  <!-- ===== NAV TREE ===== -->
  <nav class="ax-sidebar__nav" role="tree" aria-label="Main menu" @keydown="onTreeKey($event)" x-ref="tree" id="ax-sidebar-nav">

    <!-- ====================== OPERASIONAL ====================== -->
    <p class="ax-sidebar__section" role="presentation">Operasional</p>

    <!-- Dashboard -->
    <a class="ax-nav__item" role="treeitem" aria-level="1" href="{{ url('/') }}" tabindex="0">
      <span class="ax-nav__bar" aria-hidden="true"></span>
      <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
        <path d="M5 4h4a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1v-6a1 1 0 0 1 1 -1" /><path d="M5 16h4a1 1 0 0 1 1 1v2a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1v-2a1 1 0 0 1 1 -1" /><path d="M15 12h4a1 1 0 0 1 1 1v6a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1v-6a1 1 0 0 1 1 -1" /><path d="M15 4h4a1 1 0 0 1 1 1v2a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1v-2a1 1 0 0 1 1 -1" />
      </svg>
      <span class="ax-nav__label">Dashboard</span>
    </a>

    <!-- Booking -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.booking" @click="toggle('grp.booking')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M4 5a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4" /><path d="M4 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4" /><path d="M14 15a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1l0 -4" /><path d="M14 7l6 0" /><path d="M17 4l0 6" />
        </svg>
        <span class="ax-nav__label">Booking</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('bookings.create') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Booking Baru</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('bookings.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Daftar Booking</span></a>
      </div>
    </div>

    <!-- Serah Terima -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.serahterima" @click="toggle('grp.serahterima')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M9 12l2 2l4 -4" /><path d="M12 3a9 9 0 1 0 0 18a9 9 0 0 0 0 -18" />
        </svg>
        <span class="ax-nav__label">Serah Terima</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('inspections.create') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Inspeksi Awal</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('inspections.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Inspeksi Akhir</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('contracts.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Kontrak</span></a>
      </div>
    </div>

    <!-- Armada -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.armada" @click="toggle('grp.armada')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <rect x="4" y="8" width="16" height="10" rx="2" /><circle cx="8" cy="16" r="2" /><circle cx="16" cy="16" r="2" /><path d="M4 12h16" /><path d="M8 8V6a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2" />
        </svg>
        <span class="ax-nav__label">Armada</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('units.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Daftar Unit</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('gps-tracks.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">GPS Tracking</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('maintenances.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Maintenance</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('gps-devices.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">GPS Devices</span></a>
      </div>
    </div>

    <!-- Supir -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.supir" @click="toggle('grp.supir')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M5 7a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
        </svg>
        <span class="ax-nav__label">Supir</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('drivers.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Daftar Supir</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('driver-conflicts.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Konflik Jadwal</span></a>
      </div>
    </div>

    <!-- Customer -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.customer" @click="toggle('grp.customer')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M9 7a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
        </svg>
        <span class="ax-nav__label">Customer</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('customers.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Daftar Customer</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('blacklist-references.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Blacklist &amp; Risk</span></a>
      </div>
    </div>

    <!-- ====================== VENDOR & KEUANGAN ====================== -->
    <p class="ax-sidebar__section" role="presentation">Vendor &amp; Keuangan</p>

    <!-- Vendor -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.vendor" @click="toggle('grp.vendor')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M6.331 8h11.339a2 2 0 0 1 1.977 2.304l-1.255 8.152a3 3 0 0 1 -2.966 2.544h-6.852a3 3 0 0 1 -2.965 -2.544l-1.255 -8.152a2 2 0 0 1 1.977 -2.304" /><path d="M9 11v-5a3 3 0 0 1 6 0v5" />
        </svg>
        <span class="ax-nav__label">Vendor</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('vendors.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Daftar Vendor</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('vendor-contracts.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Kontrak</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('vendor-settlements.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Settlement</span></a>
      </div>
    </div>

    <!-- Keuangan -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.keuangan" @click="toggle('grp.keuangan')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2" /><path d="M12 3v3m0 12v3" />
        </svg>
        <span class="ax-nav__label">Keuangan</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('payments.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Pembayaran</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('invoices.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Invoice</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('tax-reports.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">PPN</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('revenue-analytics.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Revenue Analitik</span></a>
      </div>
    </div>

    <!-- Asuransi -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.asuransi" @click="toggle('grp.asuransi')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M12 3a9 9 0 0 1 9 9v7a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-7a9 9 0 0 1 9 -9" /><path d="M9 12l2 2l4 -4" />
        </svg>
        <span class="ax-nav__label">Asuransi</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('insurance-policies.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Polis</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('insurance-claims.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Klaim</span></a>
      </div>
    </div>

    <!-- ====================== HR & MARKETING ====================== -->
    <p class="ax-sidebar__section" role="presentation">HR &amp; Marketing</p>

    <!-- Payroll -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.payroll" @click="toggle('grp.payroll')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M16.7 8a3 3 0 0 0 -2.7 -2h-4a3 3 0 0 0 0 6h4a3 3 0 0 1 0 6h-4a3 3 0 0 1 -2.7 -2" /><path d="M12 3v3m0 12v3" />
        </svg>
        <span class="ax-nav__label">Payroll</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('employees.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Karyawan</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('payroll-periods.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Periode Payroll</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('payroll-items.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Item Payroll</span></a>
      </div>
    </div>

    <!-- CRM -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.crm" @click="toggle('grp.crm')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M10 13a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M8 21v-1a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v1" /><path d="M15 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M17 10h2a2 2 0 0 1 2 2v1" /><path d="M5 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0" /><path d="M3 13v-1a2 2 0 0 1 2 -2h2" />
        </svg>
        <span class="ax-nav__label">CRM</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('crm-leads.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Leads</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('crm-campaigns.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Campaigns</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('crm-followups.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Followups</span></a>
      </div>
    </div>

    <!-- ====================== PENGATURAN ====================== -->
    <p class="ax-sidebar__section" role="presentation">Pengaturan</p>

    <!-- Harga & Promo -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.harga" @click="toggle('grp.harga')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M9 7h-3a2 2 0 0 0 -2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2 -2v-3" /><path d="M9 15h3l8.5 -8.5a1.5 1.5 0 0 0 -3 -3l-8.5 8.5v3" /><path d="M16 5l3 3" />
        </svg>
        <span class="ax-nav__label">Harga &amp; Promo</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('packages.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Paket Sewa</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('pricing-seasons.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Harga Musiman</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('promo-codes.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Promo</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('corporate-rates.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Corporate Rate</span></a>
      </div>
    </div>

    <!-- Laporan -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.laporan" @click="toggle('grp.laporan')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M3 3v18h18" /><path d="M20 18v-13" /><path d="M16 18v-7" /><path d="M12 18v-10" /><path d="M8 18v-4" />
        </svg>
        <span class="ax-nav__label">Laporan</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('reports.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Laporan Keuangan</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('utilization-reports.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Utilisasi Unit</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('revenue-analytics.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Revenue Analitik</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('advanced-analytics.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Metrik Lanjutan</span></a>
      </div>
    </div>

    <!-- ====================== SISTEM ====================== -->
    <p class="ax-sidebar__section" role="presentation">Sistem</p>

    <!-- Users -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.users" @click="toggle('grp.users')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M9 7a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
        </svg>
        <span class="ax-nav__label">Manajemen Pengguna</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('users.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Daftar Pengguna</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('users.create') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Tambah Pengguna</span></a>
      </div>
    </div>

    <!-- Notifications -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.notif" @click="toggle('grp.notif')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" /><path d="M9 17v1a3 3 0 0 0 6 0v-1" />
        </svg>
        <span class="ax-nav__label">Notifikasi</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('notifications.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Notifikasi</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('notification-channels.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Channel</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('notification-templates.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Template</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('notification-logs.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Log Kirim</span></a>
      </div>
    </div>

    <!-- Reports -->
    <div class="ax-nav__group" data-ax-collapse>
      <button type="button" class="ax-nav__item ax-nav__item--parent" role="treeitem" aria-level="1" aria-expanded="false" data-ax-group="grp.reports" @click="toggle('grp.reports')" tabindex="-1">
        <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
          <path d="M3 3v18h18" /><path d="M20 18v-13" /><path d="M16 18v-7" /><path d="M12 18v-10" /><path d="M8 18v-4" />
        </svg>
        <span class="ax-nav__label">Laporan Sistem</span>
        <svg class="ax-nav__caret ax-icon--directional" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M9 6l6 6l-6 6" /></svg>
      </button>
      <div class="ax-nav__children" role="group" data-ax-collapse-panel hidden>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('reports.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Daftar Laporan</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('report-schedules.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Jadwal Laporan</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('daily-analytics.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Analitik Harian</span></a>
        <a class="ax-nav__item ax-nav__item--child" role="treeitem" aria-level="2" href="{{ route('audit-logs.index') }}" tabindex="-1"><span class="ax-nav__bar" aria-hidden="true"></span><span class="ax-nav__label">Audit Log</span></a>
      </div>
    </div>

    <!-- ====================== DOKUMENTASI ====================== -->
    <p class="ax-sidebar__section" role="presentation">Dokumentasi</p>

    <!-- Settings -->
    <a class="ax-nav__item" role="treeitem" aria-level="1" href="{{ route('settings.index') }}" tabindex="-1">
      <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M10.325 4.317c.426 -1.756 2.924 -1.756 3.35 0a1.724 1.724 0 0 0 2.573 1.066c1.543 -.94 3.31 .826 2.37 2.37a1.724 1.724 0 0 0 1.065 2.572c1.756 .426 1.756 2.924 0 3.35a1.724 1.724 0 0 0 -1.066 2.573c.94 1.543 -.826 3.31 -2.37 2.37a1.724 1.724 0 0 0 -2.572 1.065c-.426 1.756 -2.924 1.756 -3.35 0a1.724 1.724 0 0 0 -2.573 -1.066c-1.543 .94 -3.31 -.826 -2.37 -2.37a1.724 1.724 0 0 0 -1.065 -2.572c-1.756 -.426 -1.756 -2.924 0 -3.35a1.724 1.724 0 0 0 1.066 -2.573c-.94 -1.543 .826 -3.31 2.37 -2.37c1 .608 2.296 .07 2.572 -1.065z" /><path d="M9 12a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /></svg>
      <span class="ax-nav__label">Pengaturan</span>
    </a>

    <!-- Playbook -->
    <a class="ax-nav__item" role="treeitem" aria-level="1" href="{{ route('docs.playbook') }}" tabindex="-1">
      <span class="ax-nav__bar" aria-hidden="true"></span>
      <svg class="ax-nav__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true">
        <path d="M15 3v4a1 1 0 0 0 1 1h4" /><path d="M18 17h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h4l5 5v7a2 2 0 0 1 -2 2" /><path d="M16 17v2a2 2 0 0 1 -2 2h-7a2 2 0 0 1 -2 -2v-10a2 2 0 0 1 2 -2h2" />
      </svg>
      <span class="ax-nav__label">Playbook</span>
    </a>

    <!-- Filter empty-state -->
    <p class="ax-sidebar__nav-empty" role="presentation" hidden>No menu items match your filter.</p>
  </nav>

  <!-- ===== FOOT: mini user card ===== -->
  <div class="ax-sidebar__foot">
    <div class="ax-sidebar__user">
      <a href="{{ route('profile.show') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:inherit;flex:1;min-width:0;">
        @php $sidebarUser = \App\Models\User::first(); @endphp
        @if($sidebarUser && $sidebarUser->avatar)
          <img class="ax-avatar ax-sidebar__user-avatar" src="{{ asset('storage/' . $sidebarUser->avatar) }}" alt="" width="36" height="36" style="object-fit:cover;" />
        @else
          <span class="ax-avatar ax-sidebar__user-avatar" style="width:36px;height:36px;display:flex;align-items:center;justify-content:center;background:color-mix(in oklab,var(--ax-accent) 16%,transparent);color:var(--ax-accent);font-weight:700;font-size:14px;border-radius:50%;">{{ $sidebarUser ? strtoupper(substr($sidebarUser->name, 0, 1)) : 'A' }}</span>
        @endif
        <span class="ax-sidebar__user-meta">
          <b class="ax-sidebar__user-name">{{ $sidebarUser->name ?? 'Admin Rental' }}</b>
          <small class="ax-sidebar__user-mail">{{ $sidebarUser->email ?? 'admin@remobi.id' }}</small>
        </span>
      </a>
      <form method="POST" action="{{ route('logout') }}" style="display:inline;">@csrf<button type="submit" class="ax-sidebar__logout" aria-label="Log out" style="border:none;background:none;cursor:pointer;padding:0;color:inherit;">
        <svg class="ax-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="24" height="24" aria-hidden="true"><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" /><path d="M9 12h12l-3 -3" /><path d="M18 15l3 -3" /></svg>
      </button></form>
    </div>
  </div>
</aside>
