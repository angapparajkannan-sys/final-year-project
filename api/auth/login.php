<?php
require_once __DIR__ . '/../../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(array('success'=>false,'message'=>'Method not allowed'), 405);
if (!verify_csrf()) json_response(array('success'=>false,'message'=>'Invalid CSRF token'), 403);

$role     = isset($_POST['role']) ? trim($_POST['role']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if (!$role || !$username || !$password) json_response(array('success'=>false,'message'=>'All fields are required'), 400);
if (!in_array($role, array('student','staff','hod','principal'), true)) json_response(array('success'=>false,'message'=>'Invalid role'), 400);

$stmt = db()->prepare('SELECT * FROM users WHERE username = ? AND is_active = 1');
$stmt->execute(array($username));
$user = $stmt->fetch();
if (!$user || !password_verify($password, $user['password'])) {
    json_response(array('success'=>false,'message'=>'Invalid username or password'), 401);
}
if ($user['role'] !== $role) {
    json_response(array('success'=>false,'message'=>'Selected role does not match this account'), 403);
}
login_user($user);
json_response(array('success'=>true,'redirect'=>BASE_URL . '/' . $user['role'] . '/dashboard.php'));