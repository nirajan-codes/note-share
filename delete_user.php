<?php
/**
 * delete_user.php — Delete a user account (Admin only)
 * Deletes the user record and all their notes from the database.
 * The notes FK CASCADE handles note deletion automatically.
 * Guard: Admin cannot delete their own account.
 */
session_start();
require "db_connect.php";

// ── Auth Guard ──────────────────────────────────────────────
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    die("Access Denied.");
}

$admin_id      = (int)$_SESSION['user_id'];
$target_id     = (int)($_GET['id'] ?? 0);

// ── Validation ──────────────────────────────────────────────
if ($target_id <= 0) {
    header("Location: admin.php");
    exit;
}

// Guard: prevent admin from deleting themselves
if ($target_id === $admin_id) {
    header("Location: admin.php?error=self_delete");
    exit;
}

// ── Verify User Exists ──────────────────────────────────────
$stmt = $conn->prepare("SELECT id, name FROM users WHERE id = ?");
$stmt->bind_param("i", $target_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    // User not found — redirect silently
    header("Location: admin.php");
    exit;
}

// ── Delete Physical Files Belonging to This User ────────────
// Fetch file paths before deleting records
$files_stmt = $conn->prepare("SELECT file_path FROM notes WHERE user_id = ? AND file_path IS NOT NULL");
$files_stmt->bind_param("i", $target_id);
$files_stmt->execute();
$files_result = $files_stmt->get_result();

while ($file_row = $files_result->fetch_assoc()) {
    $path = $file_row['file_path'];
    if ($path && file_exists($path)) {
        unlink($path); // Remove uploaded file from disk
    }
}

// ── Delete the User ─────────────────────────────────────────
// ON DELETE CASCADE in DB automatically removes their notes too
$del_stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$del_stmt->bind_param("i", $target_id);
$del_stmt->execute();

// ── Redirect Back ───────────────────────────────────────────
header("Location: admin.php");
exit;
