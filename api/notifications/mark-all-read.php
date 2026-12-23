<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
$u = require_api_role(array('student','staff','hod','principal'));
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(array('success'=>false,'message'=>'Method not allowed'), 405);
if (!verify_csrf()) json_response(array('success'=>false,'message'=>'Invalid CSRF token'), 403);
$stmt = db()->prepare("UPDATE notifications SET is_read=1 WHERE recipient_user_id=?");
$stmt->execute(array($u['id']));
json_response(array('success'=>true));