<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$currentUser = require_role('hod');
$dept = (int)$currentUser['department_id'];

$stmt = db()->prepare("SELECT COUNT(*) AS total,
    COALESCE(SUM(status='PENDING'),0) AS pending,
    COALESCE(SUM(status='APPROVED'),0) AS approved,
    COALESCE(SUM(status='REJECTED'),0) AS rejected
    FROM od_requests WHERE department_id = ?");
$stmt->execute(array($dept));
$stats = $stmt->fetch();

$stmt = db()->prepare("SELECT COUNT(DISTINCT student_id) FROM od_requests WHERE department_id=? AND status='APPROVED'");
$stmt->execute(array($dept));
$studentsReceived = (int)$stmt->fetchColumn();

$stmt = db()->prepare("SELECT r.*, u.full_name, u.roll_number
    FROM od_requests r JOIN users u ON u.id = r.student_id
    WHERE r.department_id = ? ORDER BY r.submitted_at DESC LIMIT 5");
$stmt->execute(array($dept));
$recent = $stmt->fetchAll();

$pageTitle = 'HOD Dashboard';
$activeMenu = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <div>
    <h1 class="page-title">Welcome, <?php echo esc($currentUser['full_name']); ?></h1>
    <p class="page-subtitle">Department: <?php echo esc(department_name($dept)); ?></p>
  </div>
</div>

<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon"><i class="fas fa-file-alt"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['total']; ?></div><div class="stat-label">Total Requests</div></div></div>
  <div class="stat-card"><div class="stat-icon warning"><i class="fas fa-hourglass-half"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['pending']; ?></div><div class="stat-label">Pending</div></div></div>
  <div class="stat-card"><div class="stat-icon success"><i class="fas fa-check-circle"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['approved']; ?></div><div class="stat-label">Approved</div></div></div>
  <div class="stat-card"><div class="stat-icon danger"><i class="fas fa-times-circle"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['rejected']; ?></div><div class="stat-label">Rejected</div></div></div>
  <div class="stat-card"><div class="stat-icon info"><i class="fas fa-users"></i></div><div class="stat-info"><div class="stat-value"><?php echo $studentsReceived; ?></div><div class="stat-label">Students w/ OD</div></div></div>
</div>

<div class="card">
  <div class="card-header">
    <h3 class="card-title">Recent Requests</h3>
    <a href="<?php echo BASE_URL; ?>/hod/od-requests.php" class="btn btn-sm btn-secondary">View All</a>
  </div>
  <?php if (empty($recent)): ?>
    <div class="empty-state"><i class="fas fa-inbox"></i><h4>No requests yet</h4></div>
  <?php else: ?>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Student</th><th>Title</th><th>Status</th><th>Submitted</th></tr></thead>
      <tbody>
      <?php foreach ($recent as $r): ?>
        <tr>
          <td><?php echo esc($r['full_name']); ?><br><small class="text-muted"><?php echo esc($r['roll_number']); ?></small></td>
          <td><?php echo esc($r['od_title']); ?></td>
          <td><?php echo request_badge($r); ?></td>
          <td><?php echo format_datetime($r['submitted_at']); ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>