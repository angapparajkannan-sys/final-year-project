<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

$u = require_api_role('student');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(array('success'=>false,'message'=>'Method not allowed'), 405);
if (!verify_csrf()) json_response(array('success'=>false,'message'=>'Invalid CSRF token'), 403);

$title = isset($_POST['od_title']) ? trim($_POST['od_title']) : '';
$desc  = isset($_POST['od_description']) ? trim($_POST['od_description']) : '';
$start = isset($_POST['start_date']) ? trim($_POST['start_date']) : '';
$end   = isset($_POST['end_date']) ? trim($_POST['end_date']) : '';
$hours = isset($_POST['hours']) ? $_POST['hours'] : array();

$errors = array();
if ($title === '') $errors[] = 'OD title is required.';
if (strlen($desc) < 10) $errors[] = 'Description must be at least 10 characters.';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $start)) $errors[] = 'Valid start date required.';
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $end))   $errors[] = 'Valid end date required.';
if ($start && $end && strtotime($end) < strtotime($start)) $errors[] = 'End date cannot be earlier than start date.';
if (!is_array($hours) || empty($hours)) $errors[] = 'Please select at least one hour.';

$cleanHours = array();
if (is_array($hours)) {
    foreach ($hours as $date => $hrs) {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) continue;
        $ts = strtotime($date);
        if (!$ts) continue;
        if ($start && $end) {
            if ($ts < strtotime($start) || $ts > strtotime($end)) continue;
        }
        if (!is_array($hrs)) continue;
        foreach ($hrs as $h) {
            $h = (int)$h;
            if ($h >= 1 && $h <= 5) $cleanHours[$date][] = $h;
        }
    }
}
if (empty($cleanHours) && empty($errors)) $errors[] = 'Select valid hours for at least one date within the OD range.';

if (!empty($errors)) json_response(array('success'=>false,'message'=>implode(' ', $errors)), 400);

$chk = db()->prepare("SELECT id FROM od_requests WHERE student_id=? AND od_title=? AND start_date=? AND end_date=? AND status IN ('PENDING','APPROVED') LIMIT 1");
$chk->execute(array($u['id'], $title, $start, $end));
if ($chk->fetch()) json_response(array('success'=>false,'message'=>'A duplicate OD request already exists.'), 409);

$pdo = db();
$pdo->beginTransaction();
try {
    $stmt = $pdo->prepare("INSERT INTO od_requests (student_id, department_id, od_title, od_description, start_date, end_date, status, submitted_at, created_at, updated_at)
        VALUES (?,?,?,?,?,?, 'PENDING', NOW(), NOW(), NOW())");
    $stmt->execute(array($u['id'], $u['department_id'], $title, $desc, $start, $end));
    $odId = (int)$pdo->lastInsertId();

    $hstmt = $pdo->prepare("INSERT INTO od_request_hours (od_request_id, od_date, hour_number) VALUES (?,?,?)");
    foreach ($cleanHours as $date => $hrs) {
        $hrs = array_unique($hrs); sort($hrs);
        foreach ($hrs as $h) $hstmt->execute(array($odId, $date, $h));
    }

    $msg = "New OD request from " . $u['full_name'] . " (" . $u['roll_number'] . "): " . $title . " (" . $start . " to " . $end . ")";

    $hodsStmt = $pdo->prepare("SELECT id FROM users WHERE role='hod' AND department_id=? AND is_active=1");
    $hodsStmt->execute(array($u['department_id']));
    foreach ($hodsStmt->fetchAll() as $h) notify($h['id'], $odId, 'OD_SUBMITTED', $msg);

    $pStmt = $pdo->query("SELECT id FROM users WHERE role='principal' AND is_active=1");
    foreach ($pStmt->fetchAll() as $p) notify($p['id'], $odId, 'OD_SUBMITTED', $msg);

    notify($u['id'], $odId, 'OD_SUBMITTED', 'Your OD request "' . $title . '" was submitted and is pending approval.');

    $pdo->prepare("INSERT INTO od_decision_history (od_request_id, decision_by_user_id, role, previous_status, new_status, decision_reason, decision_date)
        VALUES (?,?,?,NULL,'PENDING','Submitted',NOW())")
        ->execute(array($odId, $u['id'], 'student'));

    $pdo->commit();
    json_response(array('success'=>true,'message'=>'OD request submitted successfully.','od_id'=>$odId));
} catch (Exception $e) {
    $pdo->rollBack();
    json_response(array('success'=>false,'message'=>'Failed to submit request.'), 500);
}