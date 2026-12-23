<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
$currentUser = require_role('staff');
$dept = (int)$currentUser['department_id'];

$stmt = db()->prepare("SELECT COUNT(*) FROM od_requests WHERE department_id=? AND status='APPROVED'");
$stmt->execute(array($dept));
$approved = (int)$stmt->fetchColumn();

$stmt = db()->prepare("SELECT COUNT(DISTINCT student_id) FROM od_requests WHERE department_id=? AND status='APPROVED'");
$stmt->execute(array($dept));
$studentsReceived = (int)$stmt->fetchColumn();

$stmt = db()->prepare("SELECT r.*, u.full_name, u.roll_number FROM od_requests r JOIN users u ON u.id = r.student_id
    WHERE r.department_id=? AND r.status IN ('APPROVED','REJECTED') ORDER BY r.hod_decision_date DESC LIMIT 6");
$stmt->execute(array($dept));
$recent = $stmt->fetchAll();

$pageTitle = 'Staff Dashboard'; $activeMenu = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <div><h1 class="page-title">Welcome, <?php echo esc($currentUser['full_name']); ?></h1>
  <p class="page-subtitle">Department: <?php echo esc(department_name($dept)); ?></p></div>
</div>

<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon success"><i class="fas fa-check-circle"></i></div><div class="stat-info"><div class="stat-value"><?php echo $approved; ?></div><div class="stat-label">Approved ODs</div></div></div>
  <div class="stat-card"><div class="stat-icon info"><i class="fas fa-users"></i></div><div class="stat-info"><div class="stat-value"><?php echo $studentsReceived; ?></div><div class="stat-label">Students w/ OD</div></div></div>
</div>

<div class="card">
  <div class="card-header"><h3 class="card-title">Recent Decided ODs</h3>
    <a href="<?php echo BASE_URL; ?>/staff/od-records.php" class="btn btn-sm btn-secondary">View All</a></div>
  <?php if (empty($recent)): ?><div class="empty-state"><i class="fas fa-inbox"></i><h4>No decided records</h4></div>
  <?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Student</th><th>Title</th><th>Status</th><th>HOD Decision</th></tr></thead>
    <tbody>
    <?php foreach ($recent as $r): ?>
      <tr>
        <td><?php echo esc($r['full_name']); ?><br><small class="text-muted"><?php echo esc($r['roll_number']); ?></small></td>
        <td><?php echo esc($r['od_title']); ?></td>
        <td><?php echo request_badge($r); ?></td>
        <td><?php echo format_datetime($r['hod_decision_date']); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>