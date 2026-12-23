<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$currentUser = require_role('hod');
$dept = (int)$currentUser['department_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: ' . BASE_URL . '/hod/od-requests.php'); exit; }

$stmt = db()->prepare("SELECT r.*, u.full_name, u.roll_number, u.year, u.class_section,
    u.email, u.phone, h.full_name AS hod_name
    FROM od_requests r
    JOIN users u ON u.id = r.student_id
    LEFT JOIN users h ON h.id = r.hod_id
    WHERE r.id = ? AND r.department_id = ? LIMIT 1");
$stmt->execute(array($id, $dept));
$od = $stmt->fetch();
if (!$od) { http_response_code(404); die('Request not found.'); }

$hours = get_od_hours_summary($id);
$history = get_decision_history($id);

$pageTitle = 'Request Details';
$activeMenu = 'requests';
$extraScripts = array('hod.js');
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <h1 class="page-title">OD Request #<?php echo (int)$od['id']; ?></h1>
  <a href="<?php echo BASE_URL; ?>/hod/od-requests.php" class="btn btn-secondary">Back</a>
</div>

<div class="card">
  <div class="flex-between" style="margin-bottom:14px;flex-wrap:wrap;gap:8px;">
    <h3 class="card-title" style="margin:0;"><?php echo esc($od['od_title']); ?></h3>
    <?php echo request_badge($od); ?>
  </div>
  <p style="margin-bottom:16px;"><?php echo nl2br(esc($od['od_description'])); ?></p>

  <div class="grid-2" style="gap:14px;">
    <div><div class="form-label">Student</div><?php echo esc($od['full_name']); ?> (<?php echo esc($od['roll_number']); ?>)</div>
    <div><div class="form-label">Year / Section</div><?php echo esc($od['year']); ?> / <?php echo esc($od['class_section']); ?></div>
    <div><div class="form-label">Start Date</div><?php echo format_date($od['start_date']); ?></div>
    <div><div class="form-label">End Date</div><?php echo format_date($od['end_date']); ?></div>
    <div><div class="form-label">Submitted</div><?php echo format_datetime($od['submitted_at']); ?></div>
    <div><div class="form-label">Email / Phone</div><?php echo esc($od['email']); ?> / <?php echo esc($od['phone']); ?></div>
  </div>

  <div class="mt-3">
    <div class="form-label">Selected Hours</div>
    <?php if (empty($hours)): ?><div class="text-muted">None</div>
    <?php else: ?><ul style="padding-left:18px;"><?php foreach ($hours as $h): ?><li><?php echo esc($h); ?></li><?php endforeach; ?></ul><?php endif; ?>
  </div>

  <?php if ($od['status'] === 'PENDING'): ?>
    <div class="mt-3" style="display:flex;gap:10px;flex-wrap:wrap;">
      <button class="btn btn-success" data-action="approve" data-id="<?php echo (int)$od['id']; ?>"><i class="fas fa-check"></i> Approve</button>
      <button class="btn btn-danger" data-action="reject" data-id="<?php echo (int)$od['id']; ?>"><i class="fas fa-times"></i> Reject</button>
    </div>
  <?php endif; ?>

  <?php if ($od['status'] === 'REJECTED' && $od['hod_rejection_reason']): ?>
    <div class="alert alert-danger mt-3"><strong>Rejection Reason:</strong> <?php echo esc($od['hod_rejection_reason']); ?></div>
  <?php endif; ?>

  <?php if (!empty($od['is_overridden'])): ?>
    <div class="alert alert-info mt-3">
      <strong>Principal Override:</strong> <?php echo esc($od['status']); ?> on <?php echo format_datetime($od['principal_decision_date']); ?>
      <?php if ($od['principal_override_reason']): ?><br><em>Reason: <?php echo esc($od['principal_override_reason']); ?></em><?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<div class="card mt-3">
  <h3 class="card-title mb-2">Decision History</h3>
  <?php if (empty($history)): ?><p class="text-muted">No history.</p>
  <?php else: ?>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>By</th><th>Role</th><th>From → To</th><th>Reason</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach ($history as $h): ?>
        <tr>
          <td><?php echo esc($h['full_name']); ?></td>
          <td><?php echo esc($h['role']); ?></td>
          <td><?php echo esc($h['previous_status'] ? $h['previous_status'] : '—'); ?> → <?php echo esc($h['new_status']); ?></td>
          <td><?php echo esc($h['decision_reason'] ? $h['decision_reason'] : '—'); ?></td>
          <td><?php echo format_datetime($h['decision_date']); ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>