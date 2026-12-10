// Team A5 — Resource detail view: loads one published resource by id.
(async () => {
  const status = document.getElementById('status');
  const id = new URLSearchParams(location.search).get('id');

  if (!id || !/^\d+$/.test(id)) {
    document.getElementById('res-title').textContent = 'Resource not found';
    status.textContent = 'No valid resource id was given.';
    return;
  }

  try {
    const { data } = await apiGet('detail', { id });
    document.title = `${data.title} | FCIT Student Hub`;
    document.getElementById('res-title').textContent = data.title;
    document.getElementById('crumb-title').textContent = data.title;
    document.getElementById('res-summary').textContent = data.summary;

    const badge = document.getElementById('res-category');
    badge.textContent = CATEGORY_LABELS[data.category] || data.category;
    badge.classList.add(`res-cat-${data.category}`);
    document.getElementById('res-meta').textContent = `By ${data.author} · Updated ${formatDate(data.updated_at)}`;

    // The server only stores http(s) URLs; check again before creating a link.
    if (data.resource_url && /^https?:\/\//i.test(data.resource_url)) {
      const link = document.getElementById('res-link');
      link.href = data.resource_url;
      document.getElementById('res-url').textContent = data.resource_url;
      document.getElementById('res-link-box').hidden = false;

      const copyButton = document.getElementById('copy-link');
      copyButton.addEventListener('click', async () => {
        try {
          await navigator.clipboard.writeText(data.resource_url);
          copyButton.textContent = 'Copied ✓';
        } catch {
          copyButton.textContent = 'Copy failed';
        }
        setTimeout(() => { copyButton.textContent = 'Copy link'; }, 2000);
      });
    }

    document.getElementById('fav-slot').append(favoriteButton(data.id));
    recordView(data.id);

    if (data.content) {
      // textContent + CSS white-space keeps line breaks without rendering HTML.
      document.getElementById('res-content').textContent = data.content;
      document.getElementById('res-content-box').hidden = false;
    }

    document.getElementById('detail').hidden = false;
  } catch (error) {
    document.getElementById('res-title').textContent = 'Resource not found';
    status.textContent = error.status === 404
      ? 'This resource does not exist or has been archived.'
      : `Could not load the resource: ${error.message}`;
  }
})();
