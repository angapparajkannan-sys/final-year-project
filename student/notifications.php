<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

$currentUser = require_role('student');
$uid = (int)$currentUser['id'];

$stmt = db()->prepare("SELECT * FROM notifications WHERE recipient_user_id = ? ORDER BY created_at DESC LIMIT 100");
$stmt->execute(array($uid));
$rows = $stmt->fetchAll();

$pageTitle = 'Notifications';
$activeMenu = 'notifications';
$extraScripts = array('app.js');
include __DIR__ . '/../includes/header.php';
?>
<div class="page-header">
  <h1 class="page-title">Notifications</h1>
  <button class="btn btn-secondary" id="markAllRead"><i class="fas fa-check-double"></i> Mark All Read</button>
</div>
<div class="card" style="padding:0;">
<?php if (empty($rows)): ?>
  <div class="empty-state"><i class="fas fa-bell-slash"></i><h4>No notifications</h4></div>
<?php else: ?>
  <?php foreach ($rows as $n): ?>
    <div class="notif-item <?php echo $n['is_read'] ? '' : 'unread'; ?>">
      <div class="notif-icon"><i class="fas fa-bell"></i></div>
      <div class="notif-body">
        <div class="notif-message"><?php echo esc($n['message']); ?></div>
        <div class="notif-time"><?php echo format_datetime($n['created_at']); ?></div>
      </div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>
</div>
<script>
document.getElementById('markAllRead').addEventListener('click', function() {
  var fd = new FormData();
  fd.append('csrf_token', window.APP.csrfToken);
  fetch(window.APP.baseUrl + '/api/notifications/mark-all-read.php', {
    method:'POST', body:fd, credentials:'same-origin',
    headers:{'X-CSRF-Token': window.APP.csrfToken}
  }).then(function(r){return r.json();}).then(function(d){
    if (d.success) { toast('All marked as read','success'); setTimeout(function(){location.reload();},500); }
  });
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>