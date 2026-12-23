<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
$currentUser = require_role('principal');

$totalStudents = (int)db()->query("SELECT COUNT(*) FROM users WHERE role='student' AND is_active=1")->fetchColumn();
$stmt = db()->query("SELECT COUNT(*) AS total,
    COALESCE(SUM(status='PENDING'),0) AS pending,
    COALESCE(SUM(status='APPROVED'),0) AS approved,
    COALESCE(SUM(status='REJECTED'),0) AS rejected FROM od_requests");
$stats = $stmt->fetch();

$deptStats = db()->query("SELECT d.id, d.department_name, d.department_code,
    COUNT(r.id) AS total,
    COALESCE(SUM(r.status='PENDING'),0) AS pending,
    COALESCE(SUM(r.status='APPROVED'),0) AS approved,
    COALESCE(SUM(r.status='REJECTED'),0) AS rejected
    FROM departments d LEFT JOIN od_requests r ON r.department_id = d.id
    GROUP BY d.id ORDER BY d.department_name")->fetchAll();

$maxTotal = 1;
foreach ($deptStats as $d) if ((int)$d['total'] > $maxTotal) $maxTotal = (int)$d['total'];

$stmt = db()->query("SELECT r.*, u.full_name, u.roll_number, d.department_code
    FROM od_requests r JOIN users u ON u.id = r.student_id
    JOIN departments d ON d.id = r.department_id
    ORDER BY r.submitted_at DESC LIMIT 6");
$recent = $stmt->fetchAll();

$pageTitle = 'Principal Dashboard'; $activeMenu = 'dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1 class="page-title">Principal Dashboard</h1></div>

<div class="stats-grid">
  <div class="stat-card"><div class="stat-icon info"><i class="fas fa-users"></i></div><div class="stat-info"><div class="stat-value"><?php echo $totalStudents; ?></div><div class="stat-label">Total Students</div></div></div>
  <div class="stat-card"><div class="stat-icon"><i class="fas fa-file-alt"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['total']; ?></div><div class="stat-label">Total Requests</div></div></div>
  <div class="stat-card"><div class="stat-icon warning"><i class="fas fa-hourglass-half"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['pending']; ?></div><div class="stat-label">Pending</div></div></div>
  <div class="stat-card"><div class="stat-icon success"><i class="fas fa-check-circle"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['approved']; ?></div><div class="stat-label">Approved</div></div></div>
  <div class="stat-card"><div class="stat-icon danger"><i class="fas fa-times-circle"></i></div><div class="stat-info"><div class="stat-value"><?php echo (int)$stats['rejected']; ?></div><div class="stat-label">Rejected</div></div></div>
</div>

<div class="grid-2" style="gap:20px;margin-bottom:20px;">
  <div class="card">
    <h3 class="card-title mb-2">Department-wise OD Counts</h3>
    <?php foreach ($deptStats as $d):
        $pct = (int)$d['total'] > 0 ? round(((int)$d['total'] / $maxTotal) * 100) : 0; ?>
      <div class="bar-row">
        <span class="bar-label"><?php echo esc($d['department_code']); ?></span>
        <div class="bar-track"><div class="bar-fill" style="width:<?php echo $pct; ?>%"></div></div>
        <span class="bar-value"><?php echo (int)$d['total']; ?></span>
      </div>
    <?php endforeach; ?>
  </div>
  <div class="card">
    <h3 class="card-title mb-2">Department Breakdown</h3>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Dept</th><th>Pending</th><th>Approved</th><th>Rejected</th></tr></thead>
      <tbody>
      <?php foreach ($deptStats as $d): ?>
        <tr>
          <td><?php echo esc($d['department_code']); ?></td>
          <td><?php echo (int)$d['pending']; ?></td>
          <td><?php echo (int)$d['approved']; ?></td>
          <td><?php echo (int)$d['rejected']; ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
  </div>
</div>

<div class="card">
  <div class="card-header"><h3 class="card-title">Recent OD Activity</h3>
    <a href="<?php echo BASE_URL; ?>/principal/all-requests.php" class="btn btn-sm btn-secondary">View All</a></div>
  <?php if (empty($recent)): ?><div class="empty-state"><i class="fas fa-inbox"></i><h4>No activity</h4></div>
  <?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Student</th><th>Dept</th><th>Title</th><th>Status</th><th>Submitted</th></tr></thead>
    <tbody>
    <?php foreach ($recent as $r): ?>
      <tr>
        <td><?php echo esc($r['full_name']); ?><br><small class="text-muted"><?php echo esc($r['roll_number']); ?></small></td>
        <td><?php echo esc($r['department_code']); ?></td>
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