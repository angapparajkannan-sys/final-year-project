<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
$currentUser = require_role('principal');

$depts = db()->query("SELECT * FROM departments ORDER BY department_name")->fetchAll();
$selected = isset($_GET['dept']) ? (int)$_GET['dept'] : (count($depts) ? (int)$depts[0]['id'] : 0);

$rows = array();
if ($selected) {
    $stmt = db()->prepare("SELECT r.*, u.full_name, u.roll_number
        FROM od_requests r JOIN users u ON u.id = r.student_id
        WHERE r.department_id = ? ORDER BY r.submitted_at DESC");
    $stmt->execute(array($selected));
    $rows = $stmt->fetchAll();
}

$pageTitle = 'Department Status'; $activeMenu = 'department-status';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1 class="page-title">Department Monitoring</h1></div>
<form method="get" class="filter-bar">
  <select name="dept" class="form-control" onchange="this.form.submit()">
    <?php foreach ($depts as $d): ?>
      <option value="<?php echo (int)$d['id']; ?>" <?php echo $selected===(int)$d['id']?'selected':''; ?>><?php echo esc($d['department_name']); ?></option>
    <?php endforeach; ?>
  </select>
</form>

<div class="card" style="padding:0;">
<?php if (empty($rows)): ?><div class="empty-state"><i class="fas fa-inbox"></i><h4>No records</h4></div>
<?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Student</th><th>Title</th><th>Dates</th><th>Status</th><th>HOD Date</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo esc($r['full_name']); ?><br><small class="text-muted"><?php echo esc($r['roll_number']); ?></small></td>
        <td><?php echo esc($r['od_title']); ?></td>
        <td><?php echo format_date($r['start_date']); ?><?php if ($r['end_date'] !== $r['start_date']) echo ' – '.format_date($r['end_date']); ?></td>
        <td><?php echo request_badge($r); ?></td>
        <td><?php echo format_datetime($r['hod_decision_date']); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>