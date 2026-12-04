<?php
use App\Models\CareerPost;

/**
 * Shared Add / Edit Career Post Form
 * @var bool   $isEdit
 * @var string $formAction
 * @var array  $post
 */
$post = $post ?? [];

$jobTitle        = $post['title'] ?? '';
$slug            = $post['slug'] ?? '';
$department      = $post['department'] ?? '';
$employmentType  = $post['employment_type'] ?? 'full_time';
$workMode        = $post['work_mode'] ?? 'onsite';
$location        = $post['location'] ?? 'Colombo, Sri Lanka';
$experienceLevel = $post['experience_level'] ?? '';
$salaryRange     = $post['salary_range'] ?? '';
$deadline        = $post['application_deadline'] ?? '';
$applyEmail      = $post['apply_email'] ?? '';
$currentImage    = $post['image'] ?? '';
$sortOrder       = (int) ($post['sort_order'] ?? 0);
$isFeatured      = !empty($post['is_featured']);
$isActive        = $isEdit ? !empty($post['is_active']) : true;

$summary              = $post['summary'] ?? '';
$description          = $post['description'] ?? '';
$responsibilitiesText = implode("\n", (array) ($post['responsibilities'] ?? []));
$requirementsText     = implode("\n", (array) ($post['requirements'] ?? []));
$benefitsText         = implode("\n", (array) ($post['benefits'] ?? []));
?>
<style>
  .cf-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
  }
  .cf-section-title {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 1.15rem;
    padding-bottom: 0.65rem;
    border-bottom: 1px solid #f1f5f9;
  }
  .cf-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1rem 1.25rem;
    margin-bottom: 1rem;
  }
  .cf-grid-3 {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 1rem 1.25rem;
    margin-bottom: 1rem;
  }
  .cf-field {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
  }
  .cf-label {
    font-size: 0.78rem;
    font-weight: 600;
    color: #334155;
  }
  .cf-hint {
    font-weight: 400;
    color: #94a3b8;
  }
  .cf-input,
  .cf-select,
  .cf-textarea {
    width: 100%;
    box-sizing: border-box;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    padding: 0.62rem 0.85rem;
    font-size: 0.88rem;
    font-family: inherit;
    color: #0f172a;
    background: #ffffff;
    outline: none;
    transition: border-color 0.18s ease, box-shadow 0.18s ease;
  }
  .cf-input:focus,
  .cf-select:focus,
  .cf-textarea:focus {
    border-color: #0a5cff;
    box-shadow: 0 0 0 3px rgba(10, 92, 255, 0.12);
  }
  .cf-textarea {
    resize: vertical;
    line-height: 1.55;
  }
  .cf-image-box {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 1.25rem;
    padding: 1rem;
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
    background: #f8fafc;
  }
  .cf-image-preview {
    width: 120px;
    height: 84px;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #94a3b8;
    font-size: 0.72rem;
    font-weight: 600;
    text-align: center;
  }
  .cf-image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }
  .cf-checks-row {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 1.5rem;
    padding-top: 0.35rem;
  }
  .cf-check-label {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.86rem;
    font-weight: 600;
    color: #334155;
    cursor: pointer;
  }
  .cf-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 0.75rem;
  }
  .cf-btn-cancel {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    height: 42px;
    padding: 0 1.25rem;
    border-radius: 999px;
    background: #f1f5f9;
    color: #334155;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none;
  }
  .cf-btn-cancel:hover {
    background: #e2e8f0;
  }
  @media (max-width: 900px) {
    .cf-grid-3,
    .cf-grid-2 {
      grid-template-columns: 1fr;
    }
  }
</style>

<form method="POST" action="<?= e($formAction) ?>" enctype="multipart/form-data" class="cf-form">
  <!-- Card 1: Core Role Details -->
  <div class="admin-card">
    <h2 class="cf-section-title">Core Role Details</h2>

    <!-- Row 1: 2 Columns -->
    <div class="cf-grid-2">
      <div class="cf-field">
        <label class="cf-label">Job Title <span style="color:#ef4444;">*</span></label>
        <input type="text" name="title" value="<?= e($jobTitle) ?>" required placeholder="e.g. Senior Network Engineer" class="cf-input">
      </div>

      <div class="cf-field">
        <label class="cf-label">URL Slug <span class="cf-hint">(auto-generated if blank)</span></label>
        <input type="text" name="slug" value="<?= e($slug) ?>" placeholder="senior-network-engineer" class="cf-input">
      </div>
    </div>

    <!-- Row 2: 3 Columns -->
    <div class="cf-grid-3">
      <div class="cf-field">
        <label class="cf-label">Department <span style="color:#ef4444;">*</span></label>
        <input type="text" name="department" value="<?= e($department) ?>" required list="career-dept-suggestions" placeholder="e.g. Engineering, Sales & Pre-Sales" class="cf-input">
        <datalist id="career-dept-suggestions">
          <option value="Engineering">
          <option value="Sales & Pre-Sales">
          <option value="Technical Support">
          <option value="Operations">
          <option value="Marketing">
          <option value="Finance & Administration">
        </datalist>
      </div>

      <div class="cf-field">
        <label class="cf-label">Location</label>
        <input type="text" name="location" value="<?= e($location) ?>" placeholder="Colombo, Sri Lanka" class="cf-input">
      </div>

      <div class="cf-field">
        <label class="cf-label">Experience Level</label>
        <input type="text" name="experience_level" value="<?= e($experienceLevel) ?>" placeholder="e.g. 2–4 Years" class="cf-input">
      </div>
    </div>

    <!-- Row 3: 3 Columns -->
    <div class="cf-grid-3">
      <div class="cf-field">
        <label class="cf-label">Employment Type</label>
        <select name="employment_type" class="cf-select">
          <?php foreach (CareerPost::EMPLOYMENT_TYPES as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $employmentType === $key ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="cf-field">
        <label class="cf-label">Work Mode</label>
        <select name="work_mode" class="cf-select">
          <?php foreach (CareerPost::WORK_MODES as $key => $label): ?>
            <option value="<?= e($key) ?>" <?= $workMode === $key ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="cf-field">
        <label class="cf-label">Salary Range <span class="cf-hint">(optional)</span></label>
        <input type="text" name="salary_range" value="<?= e($salaryRange) ?>" placeholder="e.g. Negotiable / Attractive Package" class="cf-input">
      </div>
    </div>

    <!-- Row 4: 3 Columns -->
    <div class="cf-grid-3">
      <div class="cf-field">
        <label class="cf-label">Application Deadline <span class="cf-hint">(optional)</span></label>
        <input type="date" name="application_deadline" value="<?= e($deadline) ?>" class="cf-input">
      </div>

      <div class="cf-field">
        <label class="cf-label">Hiring / Apply Email <span class="cf-hint">(optional override)</span></label>
        <input type="email" name="apply_email" value="<?= e($applyEmail) ?>" placeholder="Leave blank for default email" class="cf-input">
      </div>

      <div class="cf-field">
        <label class="cf-label">Sort Order</label>
        <input type="number" name="sort_order" value="<?= $sortOrder ?>" min="0" class="cf-input">
      </div>
    </div>

    <!-- Row 5: Career Post Image Upload + Visibility Toggles -->
    <div class="cf-field" style="margin-bottom: 1rem;">
      <label class="cf-label">Career Post Image <span class="cf-hint">(PNG, JPG, WEBP — shown on Careers card &amp; detail page)</span></label>
      <div class="cf-image-box">
        <div class="cf-image-preview" id="career-image-preview">
          <?php if ($currentImage !== ''): ?>
            <img src="<?= asset($currentImage) ?>" alt="Career post image">
          <?php else: ?>
            <span>No Image</span>
          <?php endif; ?>
        </div>
        <div style="flex:1; min-width:220px;">
          <input
            type="file"
            name="image"
            id="career-image-input"
            accept=".png,.jpg,.jpeg,.webp,image/png,image/jpeg,image/webp"
            class="cf-input"
            style="padding: 0.45rem 0.65rem;"
          >
          <?php if ($isEdit && $currentImage !== ''): ?>
            <label class="cf-check-label" style="margin-top: 0.6rem; font-size:0.78rem; color:#dc2626;">
              <input type="checkbox" name="remove_image" value="1">
              <span>Remove current image</span>
            </label>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="cf-checks-row">
      <label class="cf-check-label">
        <input type="checkbox" name="is_active" value="1" <?= $isActive ? 'checked' : '' ?>>
        <span>Published (Visible on Site)</span>
      </label>
      <label class="cf-check-label">
        <input type="checkbox" name="is_featured" value="1" <?= $isFeatured ? 'checked' : '' ?>>
        <span>Featured Role</span>
      </label>
    </div>
  </div>

  <!-- Card 2: Role Description & Requirements -->
  <div class="admin-card">
    <h2 class="cf-section-title">Role Description &amp; Requirements</h2>

    <div class="cf-field" style="margin-bottom: 1rem;">
      <label class="cf-label">Short Summary <span class="cf-hint">(shown on Careers listing cards, max 300 chars)</span></label>
      <input type="text" name="summary" value="<?= e($summary) ?>" maxlength="300" placeholder="Brief 1–2 sentence overview of the role..." class="cf-input">
    </div>

    <div class="cf-field" style="margin-bottom: 1rem;">
      <label class="cf-label">Full Role Description</label>
      <textarea name="description" rows="4" placeholder="Describe the role, team context, and day-to-day mission..." class="cf-textarea"><?= e($description) ?></textarea>
    </div>

    <div class="cf-grid-2">
      <div class="cf-field">
        <label class="cf-label">Key Responsibilities <span class="cf-hint">(one per line)</span></label>
        <textarea name="responsibilities_text" rows="5" placeholder="Configure and deploy enterprise NAS and switching solutions&#10;Provide L2/L3 pre-sales and post-sales support&#10;Conduct partner technical trainings" class="cf-textarea"><?= e($responsibilitiesText) ?></textarea>
      </div>

      <div class="cf-field">
        <label class="cf-label">Requirements &amp; Qualifications <span class="cf-hint">(one per line)</span></label>
        <textarea name="requirements_text" rows="5" placeholder="BSc in IT/Networking or equivalent qualification&#10;2+ years experience in enterprise networking/storage&#10;Strong communication skills in English" class="cf-textarea"><?= e($requirementsText) ?></textarea>
      </div>
    </div>

    <div class="cf-field">
      <label class="cf-label">What We Offer / Benefits <span class="cf-hint">(optional, one per line)</span></label>
      <textarea name="benefits_text" rows="3" placeholder="Vendor certification sponsorships&#10;Performance-based bonuses&#10;Health &amp; medical coverage" class="cf-textarea"><?= e($benefitsText) ?></textarea>
    </div>
  </div>

  <div class="cf-actions">
    <a href="<?= url('/admin/careers') ?>" class="cf-btn-cancel">Cancel</a>
    <button type="submit" class="btn" style="height:42px; padding:0 1.6rem; font-size:0.84rem; border:none; cursor:pointer;">
      <?= $isEdit ? 'Save Changes' : 'Publish Career Post' ?>
    </button>
  </div>
</form>

<script>
  document.getElementById('career-image-input')?.addEventListener('change', function (e) {
    const file = e.target.files && e.target.files[0];
    const box = document.getElementById('career-image-preview');
    if (!file || !box) return;
    const reader = new FileReader();
    reader.onload = function (ev) {
      box.innerHTML = '<img src="' + ev.target.result + '" alt="Preview">';
    };
    reader.readAsDataURL(file);
  });
</script>
