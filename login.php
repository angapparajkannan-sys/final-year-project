<?php
require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/csrf.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/' . $_SESSION['role'] . '/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — <?php echo APP_NAME; ?></title>
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/login.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="login-body">
<div class="login-card">
  <div class="login-header">
    <div class="brand-icon"><i class="fas fa-id-badge"></i></div>
    <h1>On Duty Request System</h1>
    <p>Sign in to continue</p>
  </div>
  <div class="login-body-form">
    <div id="loginError" class="alert alert-danger" style="display:none;"></div>
    <form id="loginForm" autocomplete="off">
      <input type="hidden" id="roleInput" name="role" value="student">
      <div class="role-selector" id="roleSelector">
        <div class="role-option active" data-role="student"><i class="fas fa-user-graduate"></i>Student</div>
        <div class="role-option" data-role="staff"><i class="fas fa-chalkboard-teacher"></i>Staff</div>
        <div class="role-option" data-role="hod"><i class="fas fa-user-tie"></i>HOD</div>
        <div class="role-option" data-role="principal"><i class="fas fa-crown"></i>Principal</div>
      </div>
      <div class="form-group">
        <label class="form-label" for="username">Username</label>
        <input type="text" class="form-control" id="username" name="username" required autofocus>
      </div>
      <div class="form-group">
        <label class="form-label" for="password">Password</label>
        <div class="pass-wrap">
          <input type="password" class="form-control" id="password" name="password" required>
          <button type="button" class="toggle-pass" aria-label="Show password"><i class="fas fa-eye"></i></button>
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-block" id="loginBtn">Sign In</button>
    </form>
  </div>
  <div class="login-foot">© <?php echo date('Y'); ?> On Duty Request &amp; Approval System</div>
</div>
<script>
window.APP = { baseUrl: '<?php echo BASE_URL; ?>', csrfToken: '<?php echo csrf_token(); ?>' };
</script>
<script src="<?php echo BASE_URL; ?>/assets/js/login.js"></script>
</body>
</html>