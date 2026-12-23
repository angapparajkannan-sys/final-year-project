<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
$u = require_api_role('hod');
$stmt = db()->prepare("SELECT r.*, s.full_name, s.roll_number
    FROM od_requests r JOIN users s ON s.id = r.student_id
    WHERE r.department_id = ? ORDER BY r.submitted_at DESC");
$stmt->execute(array($u['department_id']));
json_response(array('success'=>true,'requests'=>$stmt->fetchAll()));