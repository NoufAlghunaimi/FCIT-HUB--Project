// Team A5 — Resource library: search + category filter via fetch()/JSON.
(() => {
  const searchInput = document.getElementById('search');
  const chipsBox = document.getElementById('category-chips');
  const results = document.getElementById('results');
  const status = document.getElementById('status');

  const params = new URLSearchParams(location.search);
  let activeCategory = params.get('category') || '';
  searchInput.value = params.get('q') || '';
  let requestId = 0;

  function renderChips() {
    chipsBox.replaceChildren();
    const options = [['', 'All'], ...Object.entries(CATEGORY_LABELS)];
    for (const [value, label] of options) {
      const chip = el('button', { type: 'button', class: 'res-chip', 'aria-pressed': String(value === activeCategory) }, label);
      chip.addEventListener('click', () => { activeCategory = value; renderChips(); load(); });
      chipsBox.append(chip);
    }
  }

  function card(item) {
    const article = el('article', { class: 'res-card' });
    article.append(el('span', { class: `res-badge res-cat-${item.category}` }, CATEGORY_LABELS[item.category] || item.category));
    const h3 = el('h3');
    h3.append(el('a', { href: `detail.html?id=${encodeURIComponent(item.id)}` }, item.title));
    article.append(h3, el('p', {}, item.summary));
    const meta = el('div', { class: 'res-card-meta' });
    meta.append(el('span', {}, item.resource_url ? 'Includes external link' : 'Written guide'));
    meta.append(el('span', {}, `Updated ${formatDate(item.updated_at)}`));
    article.append(meta);
    return article;
  }

  function render(items) {
    results.replaceChildren();
    if (items.length === 0) {
      results.append(el('div', { class: 'res-empty' }, 'No resources match your search. Try another keyword or category.'));
      return;
    }
    const groups = new Map();
    for (const item of items) {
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

  async function load() {
    const q = searchInput.value.trim();
    const query = {};
    if (q) query.q = q;
    if (activeCategory) query.category = activeCategory;
    history.replaceState(null, '', `?${new URLSearchParams(query)}`);

    const id = ++requestId;
    status.textContent = 'Loading resources…';
    try {
      const result = await apiGet('list', query);
      if (id !== requestId) return; // a newer search finished first
      render(result.data);
      status.textContent = result.message;
    } catch (error) {
      if (id !== requestId) return;
      results.replaceChildren();
      status.textContent = `Could not load resources: ${error.message}`;
    }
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

  renderChips();
  load();
})();
