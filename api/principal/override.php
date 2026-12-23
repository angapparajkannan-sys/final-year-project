<?php
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/functions.php';

$u = require_api_role('principal');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_response(array('success'=>false,'message'=>'Method not allowed'), 405);
if (!verify_csrf()) json_response(array('success'=>false,'message'=>'Invalid CSRF token'), 403);

$odId = isset($_POST['od_id']) ? (int)$_POST['od_id'] : 0;
$decision = isset($_POST['decision']) ? strtoupper(trim($_POST['decision'])) : '';
$reason = isset($_POST['reason']) ? trim($_POST['reason']) : '';

if (!$odId) json_response(array('success'=>false,'message'=>'Invalid request'), 400);
if (!in_array($decision, array('APPROVED','REJECTED'), true)) json_response(array('success'=>false,'message'=>'Invalid decision'), 400);
if (strlen($reason) < 5) json_response(array('success'=>false,'message'=>'Override reason required (min 5 chars).'), 400);

$stmt = db()->prepare("SELECT r.*, s.full_name, s.roll_number FROM od_requests r
    JOIN users s ON s.id = r.student_id WHERE r.id=? LIMIT 1");
$stmt->execute(array($odId));
$od = $stmt->fetch();
if (!$od) json_response(array('success'=>false,'message'=>'Request not found'), 404);

$prev = $od['status'];
$pdo = db();
$pdo->beginTransaction();
try {
    $pdo->prepare("UPDATE od_requests SET status=?, principal_id=?, principal_decision=?,
        principal_decision_date=NOW(), principal_override_reason=?, is_overridden=1, updated_at=NOW() WHERE id=?")
        ->execute(array($decision, $u['id'], $decision, $reason, $odId));

    $pdo->prepare("INSERT INTO od_decision_history (od_request_id, decision_by_user_id, role, previous_status, new_status, decision_reason, decision_date)
        VALUES (?,?,'principal',?,?,?,NOW())")
        ->execute(array($odId, $u['id'], $prev, $decision, $reason));

    notify($od['student_id'], $odId, 'PRINCIPAL_OVERRIDE',
        "Principal overrode your OD \"{$od['od_title']}\" to {$decision}. Reason: {$reason}");

    $s = $pdo->prepare("SELECT id FROM users WHERE role='staff' AND department_id=? AND is_active=1");
    $s->execute(array($od['department_id']));
    foreach ($s->fetchAll() as $st) {
        notify($st['id'], $odId, 'PRINCIPAL_OVERRIDE', "Principal overrode OD for {$od['full_name']} ({$od['roll_number']}) to {$decision}.");
    }
    if ($od['hod_id']) {
        notify($od['hod_id'], $odId, 'PRINCIPAL_OVERRIDE',
            "Principal overrode your decision on OD for {$od['full_name']} ({$od['roll_number']}) to {$decision}.");
    }
    $pdo->commit();
    json_response(array('success'=>true,'message'=>'Decision overridden successfully.'));
} catch (Exception $e) {
    $pdo->rollBack();
    json_response(array('success'=>false,'message'=>'Failed to override.'), 500);
}