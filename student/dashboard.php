<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$currentUser = require_role('student');
$uid = (int)$currentUser['id'];

$stmt = db()->prepare("SELECT COUNT(*) AS total,
    COALESCE(SUM(status='PENDING'),0) AS pending,
    COALESCE(SUM(status='APPROVED'),0) AS approved,
    COALESCE(SUM(status='REJECTED'),0) AS rejected
    FROM od_requests WHERE student_id = ?");
$stmt->execute(array($uid));
$stats = $stmt->fetch();

$stmt = db()->prepare("SELECT * FROM od_requests WHERE student_id = ? ORDER BY submitted_at DESC LIMIT 5");
$stmt->execute(array($uid));
$recent = $stmt->fetchAll();

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <div>
    <h1 class="page-title">Welcome, <?php echo esc($currentUser['full_name']); ?>!</h1>
    <p class="page-subtitle">Roll No: <?php echo esc($currentUser['roll_number']); ?> &middot; <?php echo esc(department_name($currentUser['department_id'])); ?></p>
  </div>
  <a href="<?php echo BASE_URL; ?>/student/apply-od.php" class="btn btn-primary"><i class="fas fa-plus"></i> Apply OD</a>
</div>

<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon"><i class="fas fa-file-alt"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['total']; ?></div><div class="stat-label">Total</div></div></div>
  <div class="stat-card"><div class="stat-icon warning"><i class="fas fa-hourglass-half"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['pending']; ?></div><div class="stat-label">Pending</div></div></div>
  <div class="stat-card"><div class="stat-icon success"><i class="fas fa-check-circle"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['approved']; ?></div><div class="stat-label">Approved</div></div></div>
  <div class="stat-card"><div class="stat-icon danger"><i class="fas fa-times-circle"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['rejected']; ?></div><div class="stat-label">Rejected</div></div></div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Recent OD Activity</h3>
    <a href="<?php echo BASE_URL; ?>/student/my-ods.php" class="btn btn-sm btn-secondary">View All</a>
  </div>
  <?php if (empty($recent)): ?>
    <div class="empty-state"><i class="fas fa-inbox"></i><h4>No OD requests yet</h4><p>Click "Apply OD" to submit your first request.</p></div>
  <?php else: ?>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Title</th><th>Dates</th><th>Status</th><th>Submitted</th></tr></thead>
      <tbody>
      <?php foreach ($recent as $r): ?>
        <tr>
          <td><?php echo esc($r['od_title']); ?></td>
          <td><?php echo format_date($r['start_date']); ?> – <?php echo format_date($r['end_date']); ?></td>
          <td><?php echo request_badge($r); ?></td>
          <td><?php echo format_datetime($r['submitted_at']); ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>