</main>
</div>
</div>
<script>
window.APP = {
  baseUrl: '<?php echo BASE_URL; ?>',
  csrfToken: '<?php echo csrf_token(); ?>',
  role: '<?php echo $currentUser['role']; ?>'
};
</script>
<script src="<?php echo BASE_URL; ?>/assets/js/app.js"></script>
<script src="<?php echo BASE_URL; ?>/assets/js/notifications.js"></script>
<?php if (!empty($extraScripts)) foreach ($extraScripts as $s) {
    echo '<script src="' . BASE_URL . '/assets/js/' . $s . '"></script>';
} ?>
</body>
</html>