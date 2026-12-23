<?php
require_once __DIR__ . '/includes/auth.php';
if (empty($_SESSION['user_id'])) {
    header('Location: ' . BASE_URL . '/login.php');
    exit;
}
header('Location: ' . BASE_URL . '/' . $_SESSION['role'] . '/dashboard.php');
exit;