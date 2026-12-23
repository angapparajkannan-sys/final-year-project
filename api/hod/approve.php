<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

$u = require_api_role('hod');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(array('success'=>false,'message'=>'Method not allowed'), 405);
if (!verify_csrf()) json_response(array('success'=>false,'message'=>'Invalid CSRF token'), 403);

$odId = isset($_POST['od_id']) ? (int)$_POST['od_id'] : 0;
if (!$odId) json_response(array('success'=>false,'message'=>'Invalid request'), 400);

$stmt = db()->prepare("SELECT r.*, u.full_name, u.roll_number FROM od_requests r
    JOIN users u ON u.id = r.student_id
    WHERE r.id = ? AND r.department_id = ? LIMIT 1");
$stmt->execute(array($odId, $u['department_id']));
$od = $stmt->fetch();
if (!$od) json_response(array('success'=>false,'message'=>'Request not found'), 404);
if ($od['status'] !== 'PENDING') json_response(array('success'=>false,'message'=>'Request already decided'), 400);

$pdo = db();
$pdo->beginTransaction();
try {
    $pdo->prepare("UPDATE od_requests SET status='APPROVED', hod_id=?, hod_decision='APPROVED',
        hod_decision_date=NOW(), hod_rejection_reason=NULL, updated_at=NOW() WHERE id=?")
        ->execute(array($u['id'], $odId));

    $pdo->prepare("INSERT INTO od_decision_history (od_request_id, decision_by_user_id, role, previous_status, new_status, decision_reason, decision_date)
        VALUES (?,?,'hod','PENDING','APPROVED',NULL,NOW())")
        ->execute(array($odId, $u['id']));

    notify($od['student_id'], $odId, 'HOD_APPROVED', "Your OD request \"{$od['od_title']}\" was APPROVED by the HOD.");

    $s = $pdo->prepare("SELECT id FROM users WHERE role='staff' AND department_id=? AND is_active=1");
    $s->execute(array($u['department_id']));
    foreach ($s->fetchAll() as $st) {
        notify($st['id'], $odId, 'HOD_APPROVED', "OD for {$od['full_name']} ({$od['roll_number']}) was APPROVED by HOD.");
    }
    $p = $pdo->query("SELECT id FROM users WHERE role='principal' AND is_active=1");
    foreach ($p->fetchAll() as $pr) {
        notify($pr['id'], $odId, 'HOD_APPROVED', "HOD approved OD for {$od['full_name']} ({$od['roll_number']}): {$od['od_title']}");
    }
    $pdo->commit();
    json_response(array('success'=>true,'message'=>'OD approved successfully.'));
} catch (Exception $e) {
    $pdo->rollBack();
    json_response(array('success'=>false,'message'=>'Failed to approve.'), 500);
}