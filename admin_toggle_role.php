<?php
/**
 * admin_toggle_role.php — Promote or Demote a user (Admin only)
 * Actions: promote (user → admin) | demote (admin → user)
 * Guard: Admin cannot change their own role.
 */
session_start();
require "db_connect.php";

// ── Auth Guard ──────────────────────────────────────────────
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    die("Access Denied.");
}

$admin_id  = (int)$_SESSION['user_id'];
$target_id = (int)($_GET['id']     ?? 0);
$action    = $_GET['action'] ?? '';

// ── Validate ────────────────────────────────────────────────
if ($target_id <= 0 || !in_array($action, ['promote', 'demote'])) {
    header("Location: admin.php?tab=users");
    exit;
}

// Guard: cannot change own role
if ($target_id === $admin_id) {
    header("Location: admin.php?tab=users");
    exit;
}

// ── Apply Role Change ───────────────────────────────────────
$new_role = ($action === 'promote') ? 'admin' : 'user';

$stmt = $conn->prepare("UPDATE users SET role = ? WHERE id = ?");
$stmt->bind_param("si", $new_role, $target_id);
$stmt->execute();

header("Location: admin.php?tab=users");
exit;
