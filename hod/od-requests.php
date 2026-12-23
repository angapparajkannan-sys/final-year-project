<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$currentUser = require_role('hod');
$dept = (int)$currentUser['department_id'];

$where = "r.department_id = ?";
$params = array($dept);
if (!empty($_GET['status']) && in_array($_GET['status'], array('PENDING','APPROVED','REJECTED'), true)) {
    $where .= " AND r.status = ?";
    $params[] = $_GET['status'];
}
if (!empty($_GET['q'])) {
    $where .= " AND (u.full_name LIKE ? OR u.roll_number LIKE ? OR r.od_title LIKE ?)";
    $q = '%' . $_GET['q'] . '%';
    $params[] = $q; $params[] = $q; $params[] = $q;
}
$stmt = db()->prepare("SELECT r.*, u.full_name, u.roll_number
    FROM od_requests r JOIN users u ON u.id = r.student_id
    WHERE $where ORDER BY r.submitted_at DESC");
$stmt->execute($params);
$rows = $stmt->fetchAll();

$pageTitle = 'OD Requests';
$activeMenu = 'requests';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1 class="page-title">Department OD Requests</h1></div>

<form method="get" class="filter-bar">
  <input type="text" name="q" class="form-control" placeholder="Search name / roll / title" value="<?php echo esc(isset($_GET['q']) ? $_GET['q'] : ''); ?>">
  <select name="status" class="form-control">
    <option value="">All Status</option>
    <?php foreach (array('PENDING','APPROVED','REJECTED') as $s): ?>
      <option value="<?php echo $s; ?>" <?php echo (isset($_GET['status']) && $_GET['status']===$s)?'selected':''; ?>><?php echo ucfirst(strtolower($s)); ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn btn-primary" type="submit"><i class="fas fa-search"></i> Filter</button>
  <a href="<?php echo BASE_URL; ?>/hod/od-requests.php" class="btn btn-secondary">Reset</a>
</form>

<div class="card" style="padding:0;">
<?php if (empty($rows)): ?>
  <div class="empty-state"><i class="fas fa-inbox"></i><h4>No requests found</h4></div>
<?php else: ?>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Student</th><th>Title</th><th>Dates</th><th>Submitted</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><?php echo esc($r['full_name']); ?><br><small class="text-muted"><?php echo esc($r['roll_number']); ?></small></td>
        <td><?php echo esc($r['od_title']); ?></td>
        <td><?php echo format_date($r['start_date']); ?><br>to <?php echo format_date($r['end_date']); ?></td>
        <td><?php echo format_datetime($r['submitted_at']); ?></td>
        <td><?php echo request_badge($r); ?></td>
        <td><a href="<?php echo BASE_URL; ?>/hod/request-details.php?id=<?php echo (int)$r['id']; ?>" class="btn btn-sm btn-secondary">View</a></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
<?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>