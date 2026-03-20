<?php
/**
 * admin_delete_note.php — Admin deletes any note (no ownership restriction)
 * Also removes the uploaded attachment file from disk if it exists.
 */
session_start();
require "db_connect.php";

// ── Auth Guard ──────────────────────────────────────────────
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    die("Access Denied.");
}

$note_id = (int)($_GET['id'] ?? 0);

if ($note_id <= 0) {
    header("Location: admin.php?tab=notes");
    exit;
}

// ── Fetch file path before deleting ────────────────────────
$stmt = $conn->prepare("SELECT file_path FROM notes WHERE id = ?");
$stmt->bind_param("i", $note_id);
$stmt->execute();
$note = $stmt->get_result()->fetch_assoc();

if (!$note) {
    // Note doesn't exist — redirect silently
    header("Location: admin.php?tab=notes");
    exit;
}

// ── Remove physical file if it exists ──────────────────────
if ($note['file_path'] && file_exists($note['file_path'])) {
    unlink($note['file_path']);
}

// ── Delete note record ──────────────────────────────────────
$del = $conn->prepare("DELETE FROM notes WHERE id = ?");
$del->bind_param("i", $note_id);
$del->execute();

header("Location: admin.php?tab=notes");
exit;
