<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';
$u = require_api_role('principal');
$stmt = db()->query("SELECT r.*, s.full_name, s.roll_number, d.department_code
    FROM od_requests r JOIN users s ON s.id = r.student_id
    JOIN departments d ON d.id = r.department_id
    ORDER BY r.submitted_at DESC");
json_response(array('success'=>true,'requests'=>$stmt->fetchAll()));