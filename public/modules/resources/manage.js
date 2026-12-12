// Team A5 — Editor: create / update / archive / restore via fetch()/JSON.
(() => {
  const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
  const form = document.getElementById('resource-form');
  const formStatus = document.getElementById('form-status');
  const listStatus = document.getElementById('list-status');
  const rows = document.getElementById('manage-rows');
  const submitBtn = document.getElementById('submit-btn');
  const cancelBtn = document.getElementById('cancel-edit');
  const heading = document.getElementById('form-heading');
  const categorySelect = document.getElementById('f-category');
  let resources = [];

  for (const [value, label] of Object.entries(CATEGORY_LABELS)) {
    categorySelect.append(el('option', { value }, label));
  }

  // Client-side validation mirrors validate_resource() in public/api/resources.php.
  function isSafeUrl(value) {
    if (value.length > 500 || /[\s<>"']/.test(value)) return false;
    try {
      const url = new URL(value);
      return (url.protocol === 'http:' || url.protocol === 'https:') && url.hostname !== '' && !url.username && !url.password;
    } catch {
      return false;
    }
  }

  function validate(data) {
    const errors = {};
    if (data.title.length < 3 || data.title.length > 150) errors.title = 'Title must be 3–150 characters.';
    if (!CATEGORY_LABELS[data.category]) errors.category = 'Choose a category.';
    if (data.summary.length < 10 || data.summary.length > 500) errors.summary = 'Summary must be 10–500 characters.';
    if (!data.resource_url && !data.content) errors.content = 'Provide a resource link, guide text, or both.';
    if (data.resource_url && !isSafeUrl(data.resource_url)) errors.resource_url = 'Enter a valid http:// or https:// link.';
    if (data.content.length > 20000) errors.content = 'Guide text is too long.';
    return errors;
  }

  function showErrors(errors) {
    for (const name of ['title', 'category', 'summary', 'resource_url', 'content']) {
      const box = document.getElementById(`e-${name}`);
      const input = form.elements[name];
      box.textContent = errors[name] || '';
      input.setAttribute('aria-invalid', errors[name] ? 'true' : 'false');
    }
  }

  function readForm() {
    const value = name => form.elements[name].value.trim();
    return {
      title: value('title'), category: value('category'), summary: value('summary'),
      resource_url: value('resource_url'), content: value('content'),
    };
  }

  function resetForm() {
    form.reset();
    form.elements.id.value = '';
    heading.textContent = 'Add a resource';
    submitBtn.textContent = 'Publish resource';
    cancelBtn.hidden = true;
    showErrors({});
  }

  function startEdit(item) {
    form.elements.id.value = item.id;
    form.elements.title.value = item.title;
    form.elements.category.value = item.category;
    form.elements.summary.value = item.summary;
    form.elements.resource_url.value = item.resource_url || '';
    form.elements.content.value = item.content || '';
    heading.textContent = `Edit: ${item.title}`;
    submitBtn.textContent = 'Save changes';
    cancelBtn.hidden = false;
    formStatus.textContent = '';
    showErrors({});
    form.scrollIntoView({ behavior: 'smooth' });
    form.elements.title.focus();
  }

  function actionButton(label, className, handler) {
    const button = el('button', { type: 'button', class: `res-row-btn ${className}` }, label);
    button.addEventListener('click', handler);
    return button;
  }

  function renderRows() {
    rows.replaceChildren();
    for (const item of resources) {
      const tr = el('tr', item.status === 'archived' ? { class: 'is-archived' } : {});
      const titleCell = el('td');
      if (item.status === 'published') {
        titleCell.append(el('a', { href: `detail.html?id=${item.id}` }, item.title));
      } else {
        titleCell.textContent = item.title;
      }
      const statusCell = el('td');
      statusCell.append(el('span', { class: `res-pill res-pill-${item.status}` }, item.status));
      const actions = el('td', { class: 'res-row-actions' });
      actions.append(actionButton('Edit', 'edit', () => startEdit(item)));
      if (item.status === 'archived') {
        actions.append(actionButton('Restore', 'restore', () => changeStatus('restore', item)));
      } else {
        actions.append(actionButton('Archive', 'archive', () => changeStatus('archive', item)));
      }
      tr.append(titleCell, el('td', {}, CATEGORY_LABELS[item.category] || item.category), statusCell, el('td', {}, formatDate(item.updated_at)), actions);
      rows.append(tr);
    }
    listStatus.textContent = `${resources.length} resource(s) in the database.`;
  }

  async function loadRows() {
    try {
      resources = (await apiGet('manage_list')).data;
      renderRows();
    } catch (error) {
      listStatus.textContent = `Could not load resources: ${error.message}`;
    }
  }

  async function changeStatus(action, item) {
    if (action === 'archive' && !confirm(`Archive "${item.title}"? Students will no longer see it.`)) return;
    try {
      const result = await apiPost(action, { id: item.id }, csrfToken);
      listStatus.textContent = result.message;
      await loadRows();
    } catch (error) {
      listStatus.textContent = `Error: ${error.message}`;
    }
  }

  form.addEventListener('submit', async event => {
    event.preventDefault();
    const data = readForm();
    const errors = validate(data);
    showErrors(errors);
    if (Object.keys(errors).length) {
      formStatus.textContent = 'Please fix the highlighted fields.';
      return;
    }
    const id = form.elements.id.value;
    submitBtn.disabled = true;
    try {
      const result = id
        ? await apiPost('update', { id: Number(id), ...data }, csrfToken)
        : await apiPost('create', data, csrfToken);
      formStatus.textContent = result.message;
      resetForm();
      await loadRows();
    } catch (error) {
      formStatus.textContent = `Error: ${error.message}`; // server validation message (422/403…)
    } finally {
      submitBtn.disabled = false;
    }
  });

  cancelBtn.addEventListener('click', () => { resetForm(); formStatus.textContent = ''; });

  loadRows();
})();
