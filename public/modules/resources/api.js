// Team A5 — small fetch() helpers shared by the Resources pages.
// Relative paths work both on `php -S` (base path "") and XAMPP subfolders.
const RES_API = '../../api/resources.php';
const ME_API = '../../api/auth/me.php';

const CATEGORY_LABELS = {
  study: 'Study Skills',
  career: 'Career',
  programming: 'Programming',
  tools: 'Tools',
  university: 'University Life',
};

async function readJson(response) {
  let body;
  try { body = await response.json(); } catch { body = null; }
  if (!body || !body.success) {
    const error = new Error(body?.message || `Request failed (${response.status}).`);
    error.status = response.status;
    throw error;
  }
  return body;
}

async function apiGet(action, params = {}) {
  const query = new URLSearchParams({ action, ...params });
  const response = await fetch(`${RES_API}?${query}`, { credentials: 'same-origin' });
  return readJson(response);
}

async function apiPost(action, body, csrfToken) {
  const response = await fetch(RES_API, {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
    body: JSON.stringify({ action, ...body }),
  });
  return readJson(response);
}

/** Returns the signed-in user (or null). Used only for cosmetic UI; the server enforces permissions. */
async function currentSession() {
  try {
    const response = await fetch(ME_API, { credentials: 'same-origin' });
    return (await readJson(response)).data;
  } catch {
    return null;
  }
}

function el(tag, attrs = {}, text) {
  const node = document.createElement(tag);
  for (const [key, value] of Object.entries(attrs)) node.setAttribute(key, value);
  if (text !== undefined) node.textContent = text; // never innerHTML for database text
  return node;
}

// Favorites and view counts are stored per browser (localStorage), not in the database.
function readStore(key, fallback) {
  try { return JSON.parse(localStorage.getItem(key)) ?? fallback; } catch { return fallback; }
}

function getFavorites() { return readStore('a5-favorites', []); }

function isFavorite(id) { return getFavorites().includes(Number(id)); }

function toggleFavorite(id) {
  id = Number(id);
  const favorites = getFavorites();
  const next = favorites.includes(id) ? favorites.filter(f => f !== id) : [...favorites, id];
  localStorage.setItem('a5-favorites', JSON.stringify(next));
  return next.includes(id);
}

function getViews() { return readStore('a5-views', {}); }

function recordView(id) {
  const views = getViews();
  views[id] = (views[id] || 0) + 1;
  localStorage.setItem('a5-views', JSON.stringify(views));
}

function favoriteButton(id, onChange) {
  const button = el('button', { type: 'button', class: 'res-fav' });
  const paint = () => {
    const saved = isFavorite(id);
    button.textContent = saved ? '★ Saved' : '☆ Save';
    button.setAttribute('aria-pressed', String(saved));
  };
  button.addEventListener('click', () => { toggleFavorite(id); paint(); onChange?.(); });
  paint();
  return button;
}

function formatDate(value) {
  const date = new Date(String(value).replace(' ', 'T'));
  return Number.isNaN(date.getTime()) ? '' : date.toLocaleDateString('en-GB', { day: 'numeric', month: 'short', year: 'numeric' });
}
