<?php
require_once __DIR__ . '/../config/database.php';

function esc($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function format_date($d) {
    if (!$d) return '';
    $ts = strtotime($d);
    return $ts ? date('d M Y', $ts) : '';
}

function format_datetime($d) {
    if (!$d) return '';
    $ts = strtotime($d);
    return $ts ? date('d M Y, h:i A', $ts) : '';
}

function status_badge($status) {
    $map = array(
        'PENDING'  => array('warning', 'Pending'),
        'APPROVED' => array('success', 'Approved'),
        'REJECTED' => array('danger', 'Rejected'),
    );
    $m = isset($map[$status]) ? $map[$status] : array('secondary', $status);
    return '<span class="badge badge-' . $m[0] . '">' . esc($m[1]) . '</span>';
}

function request_badge($row) {
    if (!empty($row['is_overridden'])) {
        $cls = $row['status'] === 'APPROVED' ? 'info' : 'danger';
        return '<span class="badge badge-' . $cls . '">Principal Overridden</span>';
    }
    return status_badge($row['status']);
}

function notify($userId, $odId, $type, $message) {
    $stmt = db()->prepare('INSERT INTO notifications
        (recipient_user_id, od_request_id, notification_type, message, is_read, created_at)
        VALUES (?,?,?,?,0,NOW())');
    $stmt->execute(array($userId, $odId, $type, $message));
}

function unread_notification_count($userId) {
    $stmt = db()->prepare('SELECT COUNT(*) FROM notifications WHERE recipient_user_id = ? AND is_read = 0');
    $stmt->execute(array($userId));
    return (int)$stmt->fetchColumn();
}

function department_name($deptId) {
    if (!$deptId) return '';
    $stmt = db()->prepare('SELECT department_name FROM departments WHERE id = ?');
    $stmt->execute(array($deptId));
    return (string)$stmt->fetchColumn();
}

function get_od_hours_summary($odId) {
    $stmt = db()->prepare("SELECT od_date, hour_number FROM od_request_hours
        WHERE od_request_id = ? ORDER BY od_date, hour_number");
    $stmt->execute(array($odId));
    $rows = $stmt->fetchAll();
    $map = array();
    foreach ($rows as $r) {
        $map[$r['od_date']][] = (int)$r['hour_number'];
    }
    $out = array();
    foreach ($map as $d => $hrs) {
        $out[] = format_date($d) . ': Hour ' . implode(', ', $hrs);
    }
    return $out;
}

function get_decision_history($odId) {
    $stmt = db()->prepare("SELECT h.*, u.full_name
        FROM od_decision_history h
        JOIN users u ON u.id = h.decision_by_user_id
        WHERE h.od_request_id = ? ORDER BY h.decision_date ASC");
    $stmt->execute(array($odId));
    return $stmt->fetchAll();
}