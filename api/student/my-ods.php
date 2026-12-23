<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
$u = require_api_role('student');
$stmt = db()->prepare("SELECT * FROM od_requests WHERE student_id=? ORDER BY submitted_at DESC");
$stmt->execute(array($u['id']));
json_response(array('success'=>true,'requests'=>$stmt->fetchAll()));