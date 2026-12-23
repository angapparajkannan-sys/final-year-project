<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
$currentUser = require_role('principal');

$where = "1=1";
$params = array();
if (!empty($_GET['dept'])) { $where .= " AND r.department_id = ?"; $params[] = (int)$_GET['dept']; }
if (!empty($_GET['status']) && in_array($_GET['status'], array('PENDING','APPROVED','REJECTED'), true)) {
    $where .= " AND r.status = ?"; $params[] = $_GET['status'];
}
if (!empty($_GET['q'])) {
    $where .= " AND (u.full_name LIKE ? OR u.roll_number LIKE ? OR r.od_title LIKE ?)";
    $q = '%'.$_GET['q'].'%'; $params[]=$q; $params[]=$q; $params[]=$q;
}
if (!empty($_GET['from'])) { $where .= " AND r.start_date >= ?"; $params[] = $_GET['from']; }
if (!empty($_GET['to']))   { $where .= " AND r.end_date <= ?"; $params[] = $_GET['to']; }

$stmt = db()->prepare("SELECT r.*, u.full_name, u.roll_number, u.year,
    d.department_code, h.full_name AS hod_name
    FROM od_requests r
    JOIN users u ON u.id = r.student_id
    JOIN departments d ON d.id = r.department_id
    LEFT JOIN users h ON h.id = r.hod_id
    WHERE $where ORDER BY r.submitted_at DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll();

$depts = db()->query("SELECT * FROM departments ORDER BY department_name")->fetchAll();

$pageTitle = 'All OD Requests'; $activeMenu = 'requests';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1 class="page-title">All College OD Requests</h1></div>
<form method="get" class="filter-bar">
  <select name="dept" class="form-control">
    <option value="">All Departments</option>
    <?php foreach ($depts as $d): ?>
      <option value="<?php echo (int)$d['id']; ?>" <?php echo (isset($_GET['dept']) && (int)$_GET['dept']===(int)$d['id'])?'selected':''; ?>><?php echo esc($d['department_name']); ?></option>
    <?php endforeach; ?>
  </select>
  <select name="status" class="form-control">
    <option value="">All Status</option>
    <?php foreach (array('PENDING','APPROVED','REJECTED') as $s): ?>
      <option value="<?php echo $s; ?>" <?php echo (isset($_GET['status']) && $_GET['status']===$s)?'selected':''; ?>><?php echo ucfirst(strtolower($s)); ?></option>
    <?php endforeach; ?>
  </select>
  <input type="text" name="q" class="form-control" placeholder="Name / Roll / Title" value="<?php echo esc(isset($_GET['q'])?$_GET['q']:''); ?>">
  <input type="date" name="from" class="form-control" value="<?php echo esc(isset($_GET['from'])?$_GET['from']:''); ?>">
  <input type="date" name="to" class="form-control" value="<?php echo esc(isset($_GET['to'])?$_GET['to']:''); ?>">
  <button class="btn btn-primary" type="submit">Filter</button>
  <a href="<?php echo BASE_URL; ?>/principal/all-requests.php" class="btn btn-secondary">Reset</a>
</form>

<div class="card" style="padding:0;">
<?php if (empty($rows)): ?><div class="empty-state"><i class="fas fa-inbox"></i><h4>No requests found</h4></div>
<?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Student</th><th>Dept</th><th>Title</th><th>Dates</th><th>Status</th><th>HOD</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo esc($r['full_name']); ?><br><small class="text-muted"><?php echo esc($r['roll_number']); ?> (Y<?php echo esc($r['year']); ?>)</small></td>
        <td><?php echo esc($r['department_code']); ?></td>
        <td><?php echo esc($r['od_title']); ?></td>
        <td><?php echo format_date($r['start_date']); ?><br>to <?php echo format_date($r['end_date']); ?></td>
        <td><?php echo request_badge($r); ?></td>
        <td><?php echo esc($r['hod_name'] ? $r['hod_name'] : '—'); ?></td>
        <td><a href="<?php echo BASE_URL; ?>/principal/request-details.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-secondary">View</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>