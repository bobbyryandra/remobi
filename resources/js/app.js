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

/* --- select "create new" option (value="__new__" + data-new-url) ---
 *
 * Any <select> can include a top option:
 *   <option value="__new__" data-new-url="{{ route('x.create') }}">➕ Buat Baru…</option>
 * Picking it acts as a hyperlink to that create page. The half-filled form is
 * saved to sessionStorage as a draft and restored when the user returns, so
 * booking data is not lost while creating the missing record.
 */

const AX_NEW_OPTION = '__new__';
const axDraftKey = () => `ax-form-draft:${window.location.pathname}`;

const axFormatNumberValue = (el) => {
  const raw = el.value.replace(/[^0-9]/g, '');
  el.value = raw ? new Intl.NumberFormat('id-ID').format(raw) : '';
};

document.addEventListener('change', (e) => {
  const el = e.target;
  if (!(el instanceof HTMLSelectElement) || el.value !== AX_NEW_OPTION) return;
  const url = el.selectedOptions[0]?.dataset.newUrl;
  if (!url) return;

  const form = el.closest('form');
  if (form) {
    try {
      const draft = Object.fromEntries(new FormData(form).entries());
      sessionStorage.setItem(axDraftKey(), JSON.stringify(draft));
    } catch (_) { /* storage unavailable — just navigate */ }
  }

  el.value = ''; // never let "__new__" reach the server
  window.location.assign(url);
});

// Restore a draft saved before navigating to a create page (draft = one-shot)
document.addEventListener('DOMContentLoaded', () => {
  let draft = null;
  try { draft = JSON.parse(sessionStorage.getItem(axDraftKey()) || 'null'); } catch (_) { draft = null; }
  if (!draft) return;
  sessionStorage.removeItem(axDraftKey());

  document.querySelectorAll('form').forEach((form) => {
    form.querySelectorAll('select, input, textarea').forEach((field) => {
      if (['hidden', 'submit', 'button', 'file'].includes(field.type)) return;
      if (!(field.name in draft)) return;

      if (field instanceof HTMLSelectElement) {
        // only restore values that still exist as options (e.g. record kept)
        if (!field.querySelector(`option[value="${CSS.escape(draft[field.name])}"]`)) return;
      }

      field.value = draft[field.name];
      if (field.hasAttribute('x-format-number')) axFormatNumberValue(field);
    });
  });
});

/* --- Vireo runtime (Alpine + shell) --- */

import './vireo/vireo.js';
