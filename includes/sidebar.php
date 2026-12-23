<?php
$role = $currentUser['role'];
if ($role === 'student') {
    $menu = array(
        array('dashboard','dashboard.php','fa-gauge-high','Dashboard'),
        array('apply','apply-od.php','fa-circle-plus','Apply OD'),
        array('my-ods','my-ods.php','fa-list-check','My ODs'),
        array('notifications','notifications.php','fa-bell','Notifications'),
        array('profile','profile.php','fa-user','Profile'),
    );
} elseif ($role === 'hod') {
    $menu = array(
        array('dashboard','dashboard.php','fa-gauge-high','Dashboard'),
        array('requests','od-requests.php','fa-inbox','OD Requests'),
        array('department-status','department-status.php','fa-table-list','Department Status'),
        array('notifications','notifications.php','fa-bell','Notifications'),
        array('profile','profile.php','fa-user','Profile'),
    );
} elseif ($role === 'staff') {
    $menu = array(
        array('dashboard','dashboard.php','fa-gauge-high','Dashboard'),
        array('records','od-records.php','fa-folder-open','OD Records'),
        array('department-status','department-status.php','fa-table-list','Department Status'),
        array('notifications','notifications.php','fa-bell','Notifications'),
        array('profile','profile.php','fa-user','Profile'),
    );
} else { // principal
    $menu = array(
        array('dashboard','dashboard.php','fa-gauge-high','Dashboard'),
        array('requests','all-requests.php','fa-inbox','All Requests'),
        array('department-status','department-status.php','fa-building-columns','Department Status'),
        array('notifications','notifications.php','fa-bell','Notifications'),
        array('profile','profile.php','fa-user','Profile'),
    );
}
$base = BASE_URL . '/' . $role;
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand"><i class="fas fa-id-badge"></i><span>OD System</span></div>
  <nav class="sidebar-nav">
    <?php foreach ($menu as $m): ?>
      <a href="<?php echo $base . '/' . $m[1]; ?>" class="nav-link <?php echo (isset($activeMenu) && $activeMenu === $m[0]) ? 'active' : ''; ?>">
        <i class="fas <?php echo $m[2]; ?>"></i><span><?php echo $m[3]; ?></span>
      </a>
    <?php endforeach; ?>
    <a href="<?php echo BASE_URL; ?>/logout.php" class="nav-link nav-logout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
  </nav>
</aside>