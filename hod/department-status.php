<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$currentUser = require_role('hod');
$dept = (int)$currentUser['department_id'];

$where = "r.department_id = ?";
$params = array($dept);
if (!empty($_GET['status']) && in_array($_GET['status'], array('PENDING','APPROVED','REJECTED'), true)) {
    $where .= " AND r.status = ?"; $params[] = $_GET['status'];
}
if (!empty($_GET['from'])) { $where .= " AND r.start_date >= ?"; $params[] = $_GET['from']; }
if (!empty($_GET['to']))   { $where .= " AND r.end_date <= ?"; $params[] = $_GET['to']; }

$stmt = db()->prepare("SELECT r.*, u.full_name, u.roll_number
    FROM od_requests r JOIN users u ON u.id = r.student_id
    WHERE $where ORDER BY r.start_date DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll();

$pageTitle = 'Department Status';
$activeMenu = 'department-status';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1 class="page-title">Department OD Status</h1></div>
<form method="get" class="filter-bar">
  <input type="date" name="from" class="form-control" value="<?php echo esc(isset($_GET['from'])?$_GET['from']:''); ?>">
  <input type="date" name="to" class="form-control" value="<?php echo esc(isset($_GET['to'])?$_GET['to']:''); ?>">
  <select name="status" class="form-control">
    <option value="">All Status</option>
    <?php foreach (array('PENDING','APPROVED','REJECTED') as $s): ?>
      <option value="<?php echo $s; ?>" <?php echo (isset($_GET['status']) && $_GET['status']===$s)?'selected':''; ?>><?php echo ucfirst(strtolower($s)); ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-primary" type="submit">Filter</button>
</form>

<div class="card" style="padding:0;">
<?php if (empty($rows)): ?>
  <div class="empty-state"><i class="fas fa-inbox"></i><h4>No records</h4></div>
<?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Student</th><th>Title</th><th>Date</th><th>Hours</th><th>Status</th><th>HOD Decision Date</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <?php $h = get_od_hours_summary($r['id']); ?>
      <tr>
        <td><?php echo esc($r['full_name']); ?><br><small class="text-muted"><?php echo esc($r['roll_number']); ?></small></td>
        <td><?php echo esc($r['od_title']); ?></td>
        <td><?php echo format_date($r['start_date']); ?><?php if ($r['end_date'] !== $r['start_date']) echo ' – ' . format_date($r['end_date']); ?></td>
        <td style="font-size:12.5px;"><?php echo esc(implode(' | ', $h)); ?></td>
        <td><?php echo request_badge($r); ?></td>
        <td><?php echo format_datetime($r['hod_decision_date']); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>