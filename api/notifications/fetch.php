<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

$u = current_user();
if (!$u) json_response(array('success'=>false,'message'=>'Unauthorized'), 401);

$unread = unread_notification_count($u['id']);
$stmt = db()->prepare("SELECT id, od_request_id, notification_type, message, is_read, created_at
    FROM notifications WHERE recipient_user_id = ? ORDER BY created_at DESC LIMIT 50");
$stmt->execute(array($u['id']));
json_response(array('success'=>true,'unread'=>$unread,'notifications'=>$stmt->fetchAll()));