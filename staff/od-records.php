<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
$currentUser = require_role('staff');
$dept = (int)$currentUser['department_id'];

$where = "r.department_id = ? AND r.status IN ('APPROVED','REJECTED')";
$params = array($dept);
if (!empty($_GET['q'])) {
    $where .= " AND (u.full_name LIKE ? OR u.roll_number LIKE ? OR r.od_title LIKE ?)";
    $q = '%'.$_GET['q'].'%'; $params[]=$q; $params[]=$q; $params[]=$q;
}
if (!empty($_GET['status']) && in_array($_GET['status'], array('APPROVED','REJECTED'), true)) {
    $where .= " AND r.status = ?"; $params[] = $_GET['status'];
}
$stmt = db()->prepare("SELECT r.*, u.full_name, u.roll_number, h.full_name AS hod_name
    FROM od_requests r JOIN users u ON u.id = r.student_id
    LEFT JOIN users h ON h.id = r.hod_id
    WHERE $where ORDER BY r.hod_decision_date DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll();

$pageTitle = 'OD Records'; $activeMenu = 'records';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1 class="page-title">Department OD Records</h1></div>
<form method="get" class="filter-bar">
  <input type="text" name="q" class="form-control" placeholder="Search name / roll / title" value="<?php echo esc(isset($_GET['q'])?$_GET['q']:''); ?>">
  <select name="status" class="form-control">
    <option value="">All Decided</option>
    <option value="APPROVED" <?php echo (isset($_GET['status']) && $_GET['status']==='APPROVED')?'selected':''; ?>>Approved</option>
    <option value="REJECTED" <?php echo (isset($_GET['status']) && $_GET['status']==='REJECTED')?'selected':''; ?>>Rejected</option>
  </select>
  <button class="btn btn-primary" type="submit">Filter</button>
</form>

<div class="card" style="padding:0;">
<?php if (empty($rows)): ?><div class="empty-state"><i class="fas fa-inbox"></i><h4>No records</h4></div>
<?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Student</th><th>Title</th><th>Dates</th><th>Status</th><th>HOD</th><th>Decision Date</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo esc($r['full_name']); ?><br><small class="text-muted"><?php echo esc($r['roll_number']); ?></small></td>
        <td><?php echo esc($r['od_title']); ?></td>
        <td><?php echo format_date($r['start_date']); ?> – <?php echo format_date($r['end_date']); ?></td>
        <td><?php echo request_badge($r); ?></td>
        <td><?php echo esc($r['hod_name'] ? $r['hod_name'] : '—'); ?></td>
        <td><?php echo format_datetime($r['hod_decision_date']); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>