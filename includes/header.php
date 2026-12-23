<?php
if (!isset($currentUser)) { $currentUser = current_user(); }
$role = $currentUser['role'];
$roleLabel = $role === 'hod' ? 'HOD' : ucfirst($role);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo esc(isset($pageTitle) ? $pageTitle : 'Dashboard'); ?> — <?php echo APP_NAME; ?></title>
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/dashboard.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/responsive.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="app-body">
<div class="app-layout">
<?php include __DIR__ . '/sidebar.php'; ?>
<div class="app-main">
<header class="app-header">
  <button class="menu-toggle" id="menuToggle"><i class="fas fa-bars"></i></button>
  <div class="header-title"><?php echo esc(isset($pageTitle) ? $pageTitle : 'Dashboard'); ?></div>
  <div class="header-actions">
    <a href="<?php echo BASE_URL . '/' . $role; ?>/notifications.php" class="notif-btn" title="Notifications">
      <i class="fas fa-bell"></i>
      <span class="notif-count" id="notifCount" style="display:none;">0</span>
    </a>
    <div class="header-user">
      <span class="user-name"><?php echo esc($currentUser['full_name']); ?></span>
      <span class="user-role"><?php echo esc($roleLabel); ?></span>
    </div>
  </div>
</header>
<main class="app-content">