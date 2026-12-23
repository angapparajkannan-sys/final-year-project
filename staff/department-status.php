<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
$currentUser = require_role('staff');
$dept = (int)$currentUser['department_id'];

$stmt = db()->prepare("SELECT r.*, u.full_name, u.roll_number
    FROM od_requests r JOIN users u ON u.id = r.student_id
    WHERE r.department_id=? ORDER BY r.start_date DESC");
$stmt->execute(array($dept));
$rows = $stmt->fetchAll();

$pageTitle = 'Department Status'; $activeMenu = 'department-status';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1 class="page-title">Department OD Monitoring</h1></div>
<div class="card" style="padding:0;">
<?php if (empty($rows)): ?><div class="empty-state"><i class="fas fa-inbox"></i><h4>No records</h4></div>
<?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Student</th><th>Title</th><th>Dates</th><th>Hours</th><th>Status</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <?php $h = get_od_hours_summary($r['id']); ?>
      <tr>
        <td><?php echo esc($r['full_name']); ?><br><small class="text-muted"><?php echo esc($r['roll_number']); ?></small></td>
        <td><?php echo esc($r['od_title']); ?></td>
        <td><?php echo format_date($r['start_date']); ?><?php if ($r['end_date'] !== $r['start_date']) echo ' – '.format_date($r['end_date']); ?></td>
        <td style="font-size:12.5px;"><?php echo esc(implode(' | ', $h)); ?></td>
        <td><?php echo request_badge($r); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>