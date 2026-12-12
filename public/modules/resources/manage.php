<?php
declare(strict_types=1);
// Team A5 — Publisher/Admin editor. Permission is enforced here in PHP, not only in JavaScript.
require_once __DIR__ . '/../../../app/bootstrap.php';
$user = require_permission('resources.manage');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="FCIT Student Hub — CPIT405 academic starter website.">
  <title>Manage Resources | FCIT Student Hub</title>
  <meta name="csrf-token" content="<?= escape_html(csrf_token()) ?>">
  <link rel="stylesheet" href="../../assets/css/common.css">
  <link rel="stylesheet" href="resources.css">
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>
  <div class="demo-banner">ACADEMIC DEMO · SHARED AUTH READY · MODULE UNDER DEVELOPMENT</div>
  <header class="site-header">
    <div class="container nav-wrap">
      <a href="../../index.html" class="brand" aria-label="FCIT Student Hub — home"><span class="brand-mark">FCIT</span><span><strong>Student Hub</strong><small>Connect · Discover · Participate · Grow</small></span></a>
      <nav class="desktop-nav" aria-label="Primary navigation"><a href="../../index.html">Home</a><a href="../../modules/announcements/index.html">Announcements</a><a href="../../modules/events/index.html">Events</a><a href="../../modules/clubs/index.html">Clubs</a><a href="../../modules/opportunities/index.html">Opportunities</a><a href="../../modules/questions/index.html">Q&amp;A</a><a href="../../index.html#modules" class="nav-more">All Modules</a></nav>
      <details class="mobile-menu"><summary>☰ Menu</summary><nav aria-label="Mobile navigation"><a href="../../index.html">Home</a><a href="../../modules/announcements/index.html">Announcements</a><a href="../../modules/events/index.html">Events</a><a href="../../modules/clubs/index.html">Clubs</a><a href="../../modules/opportunities/index.html">Opportunities</a><a href="../../modules/questions/index.html">Q&amp;A</a><a href="../../index.html#modules">All modules</a></nav></details>
    </div>
  </header>
  <div class="module-intro"><div class="container"><div class="crumb"><a href="../../index.html">Home</a> / <a href="index.html">Resources &amp; Guides</a> / Manage</div><div class="label">Team A5 · Editor</div><h1>Manage resources</h1><p class="intro-text">Signed in as <strong><?= escape_html($user['display_name']) ?></strong>. Publish, edit and archive guides.</p></div></div>
<main id="main" class="container res-main res-manage">
  <section class="panel" aria-labelledby="form-heading">
    <h2 id="form-heading">Add a resource</h2>
    <form id="resource-form" novalidate>
      <input type="hidden" name="id" id="f-id">
      <div class="res-field">
        <label for="f-title">Title <span aria-hidden="true">*</span></label>
        <input id="f-title" name="title" required minlength="3" maxlength="150">
        <small class="res-error" id="e-title"></small>
      </div>
      <div class="res-field">
        <label for="f-category">Category <span aria-hidden="true">*</span></label>
        <select id="f-category" name="category" required><option value="">Choose a category…</option></select>
        <small class="res-error" id="e-category"></small>
      </div>
      <div class="res-field">
        <label for="f-summary">Summary <span aria-hidden="true">*</span></label>
        <textarea id="f-summary" name="summary" rows="2" required minlength="10" maxlength="500"></textarea>
        <small class="res-hint">10–500 characters. Shown in the library and used by search.</small>
        <small class="res-error" id="e-summary"></small>
      </div>
      <div class="res-field">
        <label for="f-url">Resource link</label>
        <input id="f-url" name="resource_url" type="url" maxlength="500" placeholder="https://…">
        <small class="res-hint">Optional. Must start with http:// or https://.</small>
        <small class="res-error" id="e-resource_url"></small>
      </div>
      <div class="res-field">
        <label for="f-content">Guide text</label>
        <textarea id="f-content" name="content" rows="8" maxlength="20000"></textarea>
        <small class="res-hint">Optional, but provide a link, guide text, or both.</small>
        <small class="res-error" id="e-content"></small>
      </div>
      <div class="res-actions">
        <button type="submit" class="button res-btn-primary" id="submit-btn">Publish resource</button>
        <button type="button" class="button res-btn-ghost" id="cancel-edit" hidden>Cancel editing</button>
      </div>
      <p class="res-status" id="form-status" role="status" aria-live="polite"></p>
    </form>
  </section>
  <section aria-labelledby="list-heading">
    <div class="section-heading"><div><div class="small-note">All records</div><h2 id="list-heading">Library contents</h2><p>Archived resources stay in the database but are hidden from students.</p></div></div>
    <p class="res-status" id="list-status" role="status" aria-live="polite">Loading…</p>
    <div class="res-table-wrap"><table class="res-table"><thead><tr><th scope="col">Title</th><th scope="col">Category</th><th scope="col">Status</th><th scope="col">Updated</th><th scope="col"><span class="sr-only">Actions</span></th></tr></thead><tbody id="manage-rows"></tbody></table></div>
  </section>
  <p><a href="index.html" class="res-back">← Back to the public library</a></p>
</main>
  <footer class="footer"><div class="container footer-inner"><div><strong>FCIT Student Hub</strong><small>Student-built academic prototype · CPIT405</small></div><div><small>No official announcements, student data, or services are provided in this starter.</small></div></div></footer>
  <script src="api.js"></script>
  <script src="manage.js"></script>
</body>
</html>
