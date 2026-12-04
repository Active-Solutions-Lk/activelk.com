<?php
use App\Models\CareerPost;

$title          = 'Careers Management';
$posts          = $posts ?? [];
$departments    = $departments ?? [];
$selectedStatus = $selectedStatus ?? 'all';
$selectedDept   = $selectedDept ?? 'all';
$searchQuery    = $searchQuery ?? '';

$typeLabels = CareerPost::EMPLOYMENT_TYPES;
$modeLabels = CareerPost::WORK_MODES;

ob_start();
?>
<style>
  .ac-wrap {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
  }
  .ac-filter-form {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 1rem;
  }
  .ac-filter-left {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 0.75rem;
  }
  .ac-filter-right {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.65rem;
  }
  .ac-field {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
  }
  .ac-label {
    font-size: 0.72rem;
    font-weight: 700;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.04em;
  }
  .ac-input,
  .ac-select {
    height: 38px;
    padding: 0 0.8rem;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    font-size: 0.82rem;
    font-weight: 600;
    color: #0f172a;
    background: #ffffff;
    font-family: inherit;
    outline: none;
  }
  .ac-input:focus,
  .ac-select:focus {
    border-color: #0a5cff;
    box-shadow: 0 0 0 3px rgba(10, 92, 255, 0.12);
  }
  .ac-input--search {
    width: 220px;
    font-weight: 500;
  }
  .ac-btn-outline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 38px;
    padding: 0 0.95rem;
    border-radius: 10px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    font-size: 0.78rem;
    font-weight: 700;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
  }
  .ac-btn-outline:hover {
    background: #f8fafc;
    border-color: #94a3b8;
  }
  .ac-toolbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    margin-bottom: 1rem;
    padding-bottom: 0.85rem;
    border-bottom: 1px solid #f1f5f9;
  }
  .ac-toolbar-info {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0;
  }
  .ac-table-wrap {
    overflow-x: auto;
  }
  .ac-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 10px;
    text-align: left;
  }
  .ac-table thead th {
    padding: 0.35rem 0.85rem;
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    white-space: nowrap;
  }
  .ac-row td {
    background: #ffffff;
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
    padding: 0.85rem;
    vertical-align: middle;
    font-size: 0.82rem;
  }
  .ac-row td:first-child {
    border-left: 1px solid #e2e8f0;
    border-radius: 12px 0 0 12px;
  }
  .ac-row td:last-child {
    border-right: 1px solid #e2e8f0;
    border-radius: 0 12px 12px 0;
  }
  .ac-row:hover td {
    background: #f8fbff;
    border-color: rgba(10, 92, 255, 0.25);
  }
  .ac-order-input {
    width: 56px;
    height: 34px;
    text-align: center;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 0.82rem;
    font-weight: 700;
    color: #0f172a;
    background: #ffffff;
  }
  .ac-role-cell {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    min-width: 240px;
  }
  .ac-thumb {
    width: 52px;
    height: 42px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    object-fit: cover;
    flex-shrink: 0;
  }
  .ac-role-title {
    font-size: 0.92rem;
    font-weight: 700;
    color: #0f172a;
    text-decoration: none;
  }
  .ac-role-title:hover {
    color: #0a5cff;
  }
  .ac-role-sub {
    font-size: 0.74rem;
    color: #64748b;
    margin-top: 0.2rem;
  }
  .ac-pill {
    display: inline-flex;
    align-items: center;
    padding: 0.3rem 0.75rem;
    border-radius: 999px;
    font-size: 0.74rem;
    font-weight: 700;
    white-space: nowrap;
  }
  .ac-pill--dept {
    background: #eff6ff;
    color: #0a5cff;
    border: 1px solid #dbeafe;
  }
  .ac-pill--featured {
    background: #fef3c7;
    color: #b45309;
    font-size: 0.68rem;
    padding: 0.18rem 0.55rem;
  }
  .ac-status-btn {
    display: inline-flex;
    align-items: center;
    padding: 0.32rem 0.8rem;
    border-radius: 999px;
    font-size: 0.74rem;
    font-weight: 700;
    border: none;
    cursor: pointer;
    transition: background-color 0.15s ease;
  }
  .ac-status-btn--active {
    background: #dcfce7;
    color: #15803d;
  }
  .ac-status-btn--active:hover {
    background: #bbf7d0;
  }
  .ac-status-btn--draft {
    background: #e2e8f0;
    color: #475569;
  }
  .ac-status-btn--draft:hover {
    background: #cbd5e1;
  }
  .ac-actions {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 0.45rem;
  }
  .ac-act-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 32px;
    padding: 0 0.75rem;
    border-radius: 8px;
    font-size: 0.76rem;
    font-weight: 700;
    text-decoration: none;
    border: 1px solid transparent;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .ac-act-btn--view {
    background: #ffffff;
    border-color: #cbd5e1;
    color: #334155;
  }
  .ac-act-btn--view:hover {
    background: #f1f5f9;
  }
  .ac-act-btn--edit {
    background: #eff6ff;
    border-color: #bfdbfe;
    color: #0a5cff;
  }
  .ac-act-btn--edit:hover {
    background: #dbeafe;
  }
  .ac-act-btn--delete {
    background: #fef2f2;
    border-color: #fecaca;
    color: #dc2626;
  }
  .ac-act-btn--delete:hover {
    background: #fee2e2;
  }
</style>

<div class="ac-wrap">
  <!-- Filters & Actions -->
  <div class="admin-card">
    <form method="GET" action="<?= url('/admin/careers') ?>" class="ac-filter-form">
      <div class="ac-filter-left">
        <div class="ac-field">
          <label class="ac-label">Status</label>
          <select name="status" class="ac-select">
            <option value="all" <?= $selectedStatus === 'all' ? 'selected' : '' ?>>All Statuses</option>
            <option value="active" <?= $selectedStatus === 'active' ? 'selected' : '' ?>>Published</option>
            <option value="draft" <?= $selectedStatus === 'draft' ? 'selected' : '' ?>>Draft / Hidden</option>
          </select>
        </div>

        <div class="ac-field">
          <label class="ac-label">Department</label>
          <select name="department" class="ac-select">
            <option value="all" <?= $selectedDept === 'all' ? 'selected' : '' ?>>All Departments</option>
            <?php foreach ($departments as $dept): ?>
              <option value="<?= e($dept) ?>" <?= strtolower($selectedDept) === strtolower($dept) ? 'selected' : '' ?>>
                <?= e($dept) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="ac-field">
          <label class="ac-label">Search</label>
          <input
            type="text"
            name="q"
            value="<?= e($searchQuery) ?>"
            placeholder="Title, department, location..."
            class="ac-input ac-input--search"
          >
        </div>

        <button type="submit" class="btn" style="height:38px; padding:0 1.1rem; font-size:0.8rem; border:none; cursor:pointer;">Filter</button>
        <?php if ($selectedStatus !== 'all' || $selectedDept !== 'all' || $searchQuery !== ''): ?>
          <a href="<?= url('/admin/careers') ?>" class="ac-btn-outline">Reset</a>
        <?php endif; ?>
      </div>

      <div class="ac-filter-right">
        <a href="<?= url('/careers') ?>" target="_blank" class="ac-btn-outline">
          View Public Careers ↗
        </a>
        <a href="<?= url('/admin/careers/create') ?>" class="btn" style="height:38px; padding:0 1.15rem; font-size:0.8rem; text-decoration:none;">
          + Post Career Opening
        </a>
      </div>
    </form>
  </div>

  <!-- Career Posts List -->
  <div class="admin-card">
    <?php if (empty($posts)): ?>
      <div style="text-align:center; padding:3rem 1.5rem;">
        <h3 style="font-size:1.05rem; font-weight:700; color:#0f172a; margin:0 0 0.4rem;">No career posts found</h3>
        <p style="font-size:0.84rem; color:#64748b; margin:0 0 1.25rem;">Create your first job opening to display it on the public Careers page.</p>
        <a href="<?= url('/admin/careers/create') ?>" class="btn" style="height:40px; padding:0 1.25rem; font-size:0.82rem; text-decoration:none;">+ Post Career Opening</a>
      </div>
    <?php else: ?>
      <form id="reorder-careers-form" method="POST" action="<?= url('/admin/careers/reorder') ?>">
        <div class="ac-toolbar">
          <p class="ac-toolbar-info">
            Showing <strong><?= count($posts) ?></strong> career <?= count($posts) === 1 ? 'post' : 'posts' ?>. Adjust sort order numbers and click <strong>Save Order</strong> to reorder.
          </p>
          <button type="submit" class="ac-btn-outline">
            Save Order
          </button>
        </div>

        <div class="ac-table-wrap">
          <table class="ac-table">
            <thead>
              <tr>
                <th style="width:82px;">Order</th>
                <th>Role &amp; Slug</th>
                <th>Department</th>
                <th>Type / Mode</th>
                <th>Deadline</th>
                <th>Status</th>
                <th style="text-align:right;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($posts as $post): ?>
                <?php
                  $id         = (int) $post['id'];
                  $isActive   = !empty($post['is_active']);
                  $isFeatured = !empty($post['is_featured']);
                  $empLabel   = $typeLabels[$post['employment_type'] ?? 'full_time'] ?? 'Full-Time';
                  $modeLabel  = $modeLabels[$post['work_mode'] ?? 'onsite'] ?? 'Onsite';
                ?>
                <tr class="ac-row">
                  <td>
                    <input
                      type="number"
                      name="orders[<?= $id ?>]"
                      value="<?= (int) ($post['sort_order'] ?? 0) ?>"
                      min="0"
                      class="ac-order-input"
                    >
                  </td>
                  <td>
                    <div class="ac-role-cell">
                      <?php if (!empty($post['image'])): ?>
                        <img src="<?= asset($post['image']) ?>" alt="<?= e($post['title']) ?>" class="ac-thumb">
                      <?php endif; ?>
                      <div>
                        <div style="display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;">
                          <a href="<?= url('/admin/careers/' . $id . '/edit') ?>" class="ac-role-title">
                            <?= e($post['title']) ?>
                          </a>
                          <?php if ($isFeatured): ?>
                            <span class="ac-pill ac-pill--featured">Featured</span>
                          <?php endif; ?>
                        </div>
                        <div class="ac-role-sub">
                          /careers/<?= e($post['slug']) ?> · 📍 <?= e($post['location'] ?: 'Colombo, Sri Lanka') ?>
                        </div>
                      </div>
                    </div>
                  </td>
                  <td>
                    <span class="ac-pill ac-pill--dept"><?= e($post['department']) ?></span>
                  </td>
                  <td>
                    <div style="font-weight:700; color:#0f172a;"><?= e($empLabel) ?></div>
                    <div style="font-size:0.74rem; color:#64748b; margin-top:0.15rem;"><?= e($modeLabel) ?></div>
                  </td>
                  <td style="white-space:nowrap; color:#475569; font-weight:600;">
                    <?php if (!empty($post['application_deadline'])): ?>
                      <?= e(date('M j, Y', strtotime($post['application_deadline']))) ?>
                    <?php else: ?>
                      <span style="color:#94a3b8; font-weight:500;">Open</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <button
                      type="submit"
                      form="toggle-form-<?= $id ?>"
                      class="ac-status-btn <?= $isActive ? 'ac-status-btn--active' : 'ac-status-btn--draft' ?>"
                      title="Click to toggle Published / Draft"
                    >
                      <?= $isActive ? 'Published' : 'Draft' ?>
                    </button>
                  </td>
                  <td style="text-align:right;">
                    <div class="ac-actions">
                      <?php if ($isActive): ?>
                        <a href="<?= url('/careers/' . urlencode($post['slug'])) ?>" target="_blank" class="ac-act-btn ac-act-btn--view">
                          View
                        </a>
                      <?php endif; ?>
                      <a href="<?= url('/admin/careers/' . $id . '/edit') ?>" class="ac-act-btn ac-act-btn--edit">
                        Edit
                      </a>
                      <button
                        type="submit"
                        form="delete-form-<?= $id ?>"
                        onclick="return confirm('Delete career post \'<?= e(addslashes($post['title'])) ?>\'? This cannot be undone.');"
                        class="ac-act-btn ac-act-btn--delete"
                      >
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </form>

      <?php foreach ($posts as $post): $id = (int) $post['id']; ?>
        <form id="toggle-form-<?= $id ?>" method="POST" action="<?= url('/admin/careers/' . $id . '/toggle') ?>" style="display:none;"></form>
        <form id="delete-form-<?= $id ?>" method="POST" action="<?= url('/admin/careers/' . $id . '/delete') ?>" style="display:none;"></form>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>
<?php
$content = ob_get_clean();
require dirname(__DIR__) . '/layout/base.php';
