<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
$u = require_api_role(array('student','staff','hod','principal'));
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(array('success'=>false,'message'=>'Method not allowed'), 405);
if (!verify_csrf()) json_response(array('success'=>false,'message'=>'Invalid CSRF token'), 403);
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if (!$id) json_response(array('success'=>false,'message'=>'Invalid id'), 400);
$stmt = db()->prepare("UPDATE notifications SET is_read=1 WHERE id=? AND recipient_user_id=?");
$stmt->execute(array($id, $u['id']));
json_response(array('success'=>true));