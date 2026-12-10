// Team A5 — Resource library: search via fetch()/JSON, category filter, favorites, most viewed.
(() => {
  const searchInput = document.getElementById('search');
  const chipsBox = document.getElementById('category-chips');
  const results = document.getElementById('results');
  const status = document.getElementById('status');
  const mostViewedBox = document.getElementById('most-viewed');

  const params = new URLSearchParams(location.search);
  let activeCategory = params.get('category') || '';
  searchInput.value = params.get('q') || '';
  let items = []; // all published results for the current search
  let requestId = 0;

  // '' = all, 'saved' = favorites, otherwise a category key.
  function matches(item, filter) {
    if (filter === 'saved') return isFavorite(item.id);
    return filter === '' || item.category === filter;
  }

  function renderChips() {
    chipsBox.replaceChildren();
    const options = [['', 'All'], ...Object.entries(CATEGORY_LABELS), ['saved', '★ Saved']];
    for (const [value, label] of options) {
      const count = items.filter(item => matches(item, value)).length;
      const chip = el('button', { type: 'button', class: 'res-chip', 'aria-pressed': String(value === activeCategory) }, `${label} (${count})`);
      chip.addEventListener('click', () => { activeCategory = value; updateUrl(); renderAll(); });
      chipsBox.append(chip);
    }
  }

  function card(item) {
    const article = el('article', { class: 'res-card' });
    const top = el('div', { class: 'res-card-top' });
    top.append(el('span', { class: `res-badge res-cat-${item.category}` }, CATEGORY_LABELS[item.category] || item.category));
    top.append(favoriteButton(item.id, renderAll));
    article.append(top);
    const h3 = el('h3');
    h3.append(el('a', { href: `detail.html?id=${encodeURIComponent(item.id)}` }, item.title));
    article.append(h3, el('p', {}, item.summary));
    const meta = el('div', { class: 'res-card-meta' });
    meta.append(el('span', {}, item.resource_url ? 'Includes external link' : 'Written guide'));
    meta.append(el('span', {}, `Updated ${formatDate(item.updated_at)}`));
    article.append(meta);
    return article;
  }

  function renderResults() {
    const visible = items.filter(item => matches(item, activeCategory));
    results.replaceChildren();
    if (visible.length === 0) {
      const message = activeCategory === 'saved'
        ? 'You have no saved resources yet. Use ☆ Save on any resource.'
        : 'No resources match your search. Try another keyword or category.';
      results.append(el('div', { class: 'res-empty' }, message));
      return;
    }
    const groups = new Map();
    for (const item of visible) {
      if (!groups.has(item.category)) groups.set(item.category, []);
      groups.get(item.category).push(item);
    }
    for (const [category, list] of groups) {
      const section = el('section', { class: 'res-group' });
      section.append(el('h3', { class: 'res-group-title' }, `${CATEGORY_LABELS[category] || category} (${list.length})`));
      const grid = el('div', { class: 'res-grid' });
      list.forEach(item => grid.append(card(item)));
      section.append(grid);
      results.append(section);
    }
  }

  // Most viewed is counted in this browser only, and is labelled as such on the page.
  function renderMostViewed() {
    const views = getViews();
    const top = items
      .filter(item => views[item.id] > 0)
      .sort((a, b) => views[b.id] - views[a.id])
      .slice(0, 3);
    const list = mostViewedBox.querySelector('ol');
    list.replaceChildren();
    for (const item of top) {
      const li = el('li');
      li.append(el('a', { href: `detail.html?id=${item.id}` }, item.title));
      li.append(el('span', { class: 'res-views' }, ` · ${views[item.id]} view${views[item.id] === 1 ? '' : 's'}`));
      list.append(li);
    }
    mostViewedBox.hidden = top.length === 0;
  }

  function renderAll() {
    renderChips();
    renderResults();
    renderMostViewed();
  }

  function updateUrl() {
    const query = {};
    const q = searchInput.value.trim();
    if (q) query.q = q;
    if (activeCategory) query.category = activeCategory;
    history.replaceState(null, '', `?${new URLSearchParams(query)}`);
  }

  async function load() {
    updateUrl();
    const q = searchInput.value.trim();
    const id = ++requestId;
    status.textContent = 'Loading resources…';
    try {
      // Fetch all categories for this search so each chip can show its count.
      const result = await apiGet('list', q ? { q } : {});
      if (id !== requestId) return; // a newer search finished first
      items = result.data;
      status.textContent = result.message;
    } catch (error) {
      if (id !== requestId) return;
      items = [];
      status.textContent = `Could not load resources: ${error.message}`;
    }
    renderAll();
  }

  let timer;
  searchInput.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(load, 300); });

  // Cosmetic only: show the manage link to publishers/admins. PHP still enforces permissions.
  currentSession().then(session => {
    if (!session) return;
    document.getElementById('signin-link').hidden = true;
    const roles = session.user.roles || [];
    if (roles.includes('publisher') || roles.includes('admin')) {
      document.getElementById('manage-link').hidden = false;
    }
  });

  load();
})();
