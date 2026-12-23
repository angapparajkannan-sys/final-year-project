<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
$u = require_api_role('staff');
$stmt = db()->prepare("SELECT r.*, s.full_name, s.roll_number FROM od_requests r
    JOIN users s ON s.id = r.student_id
    WHERE r.department_id=? AND r.status IN ('APPROVED','REJECTED') ORDER BY r.hod_decision_date DESC");
$stmt->execute(array($u['department_id']));
json_response(array('success'=>true,'records'=>$stmt->fetchAll()));