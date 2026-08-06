{{-- Command Palette (⌘K) - Remobi custom search --}}
<div id="ax-command" class="ax-command" role="dialog" aria-modal="true" aria-label="Command palette" hidden x-data="{
  query: '',
  open: false,
  active: 0,
  results: [],
  init() {
    document.addEventListener('ax-command-open', () => this.show());
    window.addEventListener('keydown', (e) => {
      if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        this.show();
      }
    });
    this.$refs.input?.addEventListener('input', () => this.search());
  },
  show() {
    this.open = true;
    this.query = '';
    this.results = this.defaultResults();
    this.active = 0;
    document.body.style.overflow = 'hidden';
    this.$nextTick(() => this.$refs.input?.focus());
  },
  hide() {
    this.open = false;
    document.body.style.overflow = '';
  },
  defaultResults() {
    return this.allItems.filter(i => i.group !== 'Actions').slice(0, 7);
  },
  search() {
    const q = this.query.trim().toLowerCase();
    if (!q) { this.results = this.defaultResults(); this.active = 0; return; }
    const scored = this.allItems
      .filter(i => {
        const hay = (i.title + ' ' + (i.keywords || '')).toLowerCase();
        return i.title.toLowerCase().includes(q) || hay.includes(q);
      })
      .sort((a, b) => a.title.localeCompare(b.title));
    this.results = scored;
    this.active = 0;
  },
  select(i) {
    const item = this.results[i];
    if (!item) return;
    if (item.href) window.location.href = item.href;
    this.hide();
  },
  onKey(e) {
    if (e.key === 'Escape') { e.preventDefault(); this.hide(); }
    else if (e.key === 'ArrowDown') { e.preventDefault(); this.active = Math.min(this.active + 1, this.results.length - 1); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); this.active = Math.max(this.active - 1, 0); }
    else if (e.key === 'Enter') { e.preventDefault(); this.select(this.active); }
  },
  get allItems() {
    return [
      @foreach(config('remobi.menu', []) as $item)
        { title: '{{ $item['title'] }}', href: '{{ $item['url'] }}', group: 'Menu', keywords: '{{ $item['title'] }}' },
      @endforeach
    ];
  }
}" @keydown="onKey($event)" :class="{ 'is-open': open }" x-cloak>
  <div class="ax-command__backdrop" @click="hide()"></div>
  <div class="ax-command__panel">
    <div class="ax-command__input">
      <svg class="ax-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" width="20" height="20" aria-hidden="true"><path d="M3 10a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
      <input type="text" x-ref="input" x-model="query" placeholder="Cari halaman..." aria-label="Search" autocomplete="off">
      <kbd class="ax-search__keycap">ESC</kbd>
    </div>
    <div class="ax-command__results">
      <template x-for="(item, i) in results" :key="i">
        <button type="button" class="ax-command__row" :class="{ 'is-active': active === i }" @click="select(i)" @mouseenter="active = i">
          <span class="ax-command__row-title" x-text="item.title"></span>
          <span class="ax-command__crumb" x-text="item.group"></span>
        </button>
      </template>
      <template x-if="results.length === 0">
        <p class="ax-command__empty">Tidak ada hasil untuk "<span x-text="query"></span>"</p>
      </template>
    </div>
  </div>
</div>
