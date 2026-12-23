<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$currentUser = require_role('student');
$pageTitle = 'Profile';
$activeMenu = 'profile';
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header"><h1 class="page-title">My Profile</h1></div>
<div class="card" style="max-width:640px;">
  <div class="grid-2" style="gap:14px;">
    <div><div class="form-label">Full Name</div><?php echo esc($currentUser['full_name']); ?></div>
    <div><div class="form-label">Username</div><?php echo esc($currentUser['username']); ?></div>
    <div><div class="form-label">Roll Number</div><?php echo esc($currentUser['roll_number']); ?></div>
    <div><div class="form-label">Department</div><?php echo esc(department_name($currentUser['department_id'])); ?></div>
    <div><div class="form-label">Year</div><?php echo esc($currentUser['year']); ?></div>
    <div><div class="form-label">Class / Section</div><?php echo esc($currentUser['class_section']); ?></div>
    <div><div class="form-label">Email</div><?php echo esc($currentUser['email']); ?></div>
    <div><div class="form-label">Phone</div><?php echo esc($currentUser['phone']); ?></div>
  </div>
  <div class="mt-3">
    <a href="<?php echo BASE_URL; ?>/logout.php" class="btn btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>