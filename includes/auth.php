<?php
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/csrf.php';

function current_user() {
    if (empty($_SESSION['user_id'])) return null;
    static $cache = false;
    if ($cache === false) {
        $stmt = db()->prepare('SELECT * FROM users WHERE id = ? AND is_active = 1');
        $stmt->execute(array($_SESSION['user_id']));
        $row = $stmt->fetch();
        $cache = $row ? $row : null;
    }
    return $cache;
}

function require_login() {
    $u = current_user();
    if (!$u) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
    return $u;
}

function require_role($roles) {
    $u = require_login();
    if (!is_array($roles)) $roles = array($roles);
    if (!in_array($u['role'], $roles, true)) {
        http_response_code(403);
        die('Access denied.');
    }
    return $u;
}

function require_api_role($roles) {
    $u = current_user();
    if (!$u) json_response(array('success' => false, 'message' => 'Unauthorized'), 401);
    if (!is_array($roles)) $roles = array($roles);
    if (!in_array($u['role'], $roles, true)) {
        json_response(array('success' => false, 'message' => 'Forbidden'), 403);
    }
    return $u;
}

function json_response($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function login_user($user) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['role']    = $user['role'];
}

function logout_user() {
    $_SESSION = array();
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}