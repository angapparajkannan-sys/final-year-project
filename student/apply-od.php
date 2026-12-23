<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$currentUser = require_role('student');
$pageTitle = 'Apply OD';
$activeMenu = 'apply';
$extraScripts = array('student.js');
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <div>
    <h1 class="page-title">Apply for On Duty</h1>
    <p class="page-subtitle">Fill the form below. Hours are selected per date.</p>
  </div>
</div>

<div class="card" style="max-width:820px;">
  <div id="formError" class="alert alert-danger" style="display:none;"></div>
  <form id="applyOdForm">
    <div class="form-group">
      <label class="form-label" for="od_title">OD Title <span style="color:var(--danger)">*</span></label>
      <input type="text" class="form-control" id="od_title" name="od_title" maxlength="200" required>
    </div>
    <div class="form-group">
      <label class="form-label" for="od_description">Description / Reason <span style="color:var(--danger)">*</span></label>
      <textarea class="form-control" id="od_description" name="od_description" required></textarea>
      <div class="form-hint">Minimum 10 characters.</div>
    </div>
    <div class="grid-2">
      <div class="form-group">
        <label class="form-label" for="start_date">Start Date <span style="color:var(--danger)">*</span></label>
        <input type="date" class="form-control" id="start_date" name="start_date" required>
      </div>
      <div class="form-group">
        <label class="form-label" for="end_date">End Date <span style="color:var(--danger)">*</span></label>
        <input type="date" class="form-control" id="end_date" name="end_date" required>
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Select Hours per Date</label>
      <div id="hoursContainer"></div>
      <div class="form-hint">Choose start & end dates to reveal dates. Click a chip to select/deselect.</div>
    </div>

    <div class="card" style="background:var(--gray-50);margin-bottom:18px;">
      <div class="form-label" style="margin-bottom:8px;">Selected Hours Summary</div>
      <div id="hoursSummary"><span class="text-muted">No hours selected yet.</span></div>
    </div>

    <div class="flex-between">
      <a href="<?php echo BASE_URL; ?>/student/dashboard.php" class="btn btn-secondary">Cancel</a>
      <button type="submit" class="btn btn-primary" id="submitBtn"><i class="fas fa-paper-plane"></i> Submit OD Request</button>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>