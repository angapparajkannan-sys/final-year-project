<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$currentUser = require_role('student');
$uid = (int)$currentUser['id'];

$stmt = db()->prepare("SELECT r.*, h.full_name AS hod_name
    FROM od_requests r LEFT JOIN users h ON r.hod_id = h.id
    WHERE r.student_id = ? ORDER BY r.submitted_at DESC");
$stmt->execute(array($uid));
$rows = $stmt->fetchAll();

$pageTitle = 'My ODs';
$activeMenu = 'my-ods';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <h1 class="page-title">My OD Requests</h1>
  <a href="<?php echo BASE_URL; ?>/student/apply-od.php" class="btn btn-primary"><i class="fas fa-plus"></i> Apply OD</a>
</div>

<?php if (empty($rows)): ?>
  <div class="card"><div class="empty-state"><i class="fas fa-inbox"></i><h4>No OD requests</h4><p>Your submitted requests will appear here.</p></div></div>
<?php else: ?>
  <?php foreach ($rows as $r): ?>
    <div class="card" style="margin-bottom:18px;">
      <div class="flex-between" style="margin-bottom:10px;flex-wrap:wrap;gap:8px;">
        <h3 class="card-title" style="margin:0;"><?php echo esc($r['od_title']); ?></h3>
        <?php echo request_badge($r); ?>
      </div>
      <p style="color:var(--gray-600);margin-bottom:12px;"><?php echo nl2br(esc($r['od_description'])); ?></p>
      <div class="grid-2" style="gap:8px;margin-bottom:12px;">
        <div><strong>Start:</strong> <?php echo format_date($r['start_date']); ?></div>
        <div><strong>End:</strong> <?php echo format_date($r['end_date']); ?></div>
        <div><strong>Submitted:</strong> <?php echo format_datetime($r['submitted_at']); ?></div>
        <div><strong>HOD:</strong> <?php echo esc($r['hod_name'] ? $r['hod_name'] : '—'); ?></div>
      </div>
      <div style="margin-bottom:10px;">
        <strong>Hours:</strong>
        <?php $hrs = get_od_hours_summary($r['id']); ?>
        <?php if (empty($hrs)): ?> <span class="text-muted">None</span>
        <?php else: ?><ul style="margin-top:6px;padding-left:18px;"><?php foreach ($hrs as $h): ?><li><?php echo esc($h); ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
      </div>
      <?php if ($r['status'] === 'REJECTED' && $r['hod_rejection_reason']): ?>
        <div class="alert alert-danger" style="margin:0;"><strong>Rejection reason:</strong> <?php echo esc($r['hod_rejection_reason']); ?></div>
      <?php endif; ?>
      <?php if (!empty($r['is_overridden'])): ?>
        <div class="alert alert-info" style="margin-top:10px;">
          <strong>Principal Override:</strong> Decision changed to <strong><?php echo esc($r['status']); ?></strong>
          on <?php echo format_datetime($r['principal_decision_date']); ?>.
          <?php if ($r['principal_override_reason']): ?><br><em>Reason: <?php echo esc($r['principal_override_reason']); ?></em><?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>