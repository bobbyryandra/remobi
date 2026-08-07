/*
 * Vireo — Laravel edition · JS entry (Vite input `resources/js/app.js`).
 *
 * Delegates to the SHARED Alpine runtime copied verbatim from the HTML
 * reference (`resources/js/vireo/vireo.js`). That module boots Alpine +
 * @alpinejs/collapse + @alpinejs/focus, registers the shell components
 * (axSidebar / axHeader / axDropdown / axCustomizer …), runs the core behaviour
 * modules (theme-restore, nav, topnav, command-palette), inits the ApexCharts
 * auto-scanner, and hides the loader.
 *
 * Edition-specific: vanilla JS event delegation for x-format-number (thousand
 * separator on currency/number inputs). Applied via capture-phase listeners
 * so it works for all inputs regardless of when Alpine finishes init.
 */

/* --- x-format-number: vanilla event delegation --- */

const stripFormat = (val) => val.replace(/[^0-9]/g, '');

const formatNumber = (el) => {
  const raw = stripFormat(el.value);
  if (!raw) { el.value = ''; return; }
  el.value = new Intl.NumberFormat('id-ID').format(raw);
};

// Blur: format on leave
document.addEventListener('blur', (e) => {
  if (!e.target.hasAttribute('x-format-number')) return;
  formatNumber(e.target);
}, true); // capture phase

// Focus: strip formatting so user edits raw number
document.addEventListener('focus', (e) => {
  if (!e.target.hasAttribute('x-format-number')) return;
  const raw = stripFormat(e.target.value);
  if (raw) e.target.value = raw;
}, true);

// Format pre-filled values (old() from validation, model values)
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[x-format-number]').forEach((el) => {
    if (el.value) formatNumber(el);
  });
});

// Strip formatting before form submit so Laravel receives raw numbers
document.addEventListener('submit', (e) => {
  e.target.querySelectorAll('[x-format-number]').forEach((el) => {
    el.value = stripFormat(el.value);
  });
});

/* --- Vireo runtime (Alpine + shell) --- */

import './vireo/vireo.js';
