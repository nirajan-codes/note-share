<?php
/**
 * serve_file.php
 * Serves an attachment inline (so the browser tries to display it rather than
 * triggering a download). Validates the path against the database and enforces
 * the same visibility rules as view_note.php.
 */
require "db_connect.php";
session_start();

$file_path = $_GET['path'] ?? '';

if (empty($file_path)) {
    http_response_code(400);
    die('No file specified.');
}

// Security: only serve files that are actually stored as note attachments
$sql  = "SELECT file_path, visibility, user_id FROM notes WHERE file_path = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $file_path);
$stmt->execute();
$note = $stmt->get_result()->fetch_assoc();

if (!$note) {
    http_response_code(404);
    die('File not found.');
}

// Access control — respect note visibility
$current_user_id = $_SESSION['user_id'] ?? 0;
if ($note['visibility'] === 'private' && $note['user_id'] != $current_user_id) {
    http_response_code(403);
    die('Access denied.');
}

// Resolve the real path on disk
// file_path is stored relative to the app root (e.g. "uploads/file.pptx")
$app_root  = realpath(__DIR__);
$real_path = realpath($app_root . DIRECTORY_SEPARATOR . ltrim(str_replace('/', DIRECTORY_SEPARATOR, $file_path), DIRECTORY_SEPARATOR));

if (!$real_path || !file_exists($real_path)) {
    http_response_code(404);
    die('File not found on disk.');
}

// Security: ensure file is within the app folder
if (strpos($real_path, $app_root) !== 0) {
    http_response_code(403);
    die('Access denied.');
}

// MIME type map
$mime_map = [
    'pdf'  => 'application/pdf',
    'jpg'  => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png'  => 'image/png',
    'gif'  => 'image/gif',
    'webp' => 'image/webp',
    'svg'  => 'image/svg+xml',
    'bmp'  => 'image/bmp',
    'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
    'ppt'  => 'application/vnd.ms-powerpoint',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    'doc'  => 'application/msword',
    'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    'xls'  => 'application/vnd.ms-excel',
];

$ext      = strtolower(pathinfo($real_path, PATHINFO_EXTENSION));
$mime     = $mime_map[$ext] ?? 'application/octet-stream';
$filename = basename($real_path);

// Increment download counter for this note
$dl_stmt = $conn->prepare("UPDATE notes SET download_count = download_count + 1 WHERE file_path = ?");
$dl_stmt->bind_param("s", $file_path);
$dl_stmt->execute();

// Send headers — inline tells the browser to TRY to display, not save
header('Content-Type: ' . $mime);
header('Content-Disposition: inline; filename="' . addslashes($filename) . '"');
header('Content-Length: ' . filesize($real_path));
header('Cache-Control: private, max-age=3600');
header('X-Content-Type-Options: nosniff');

readfile($real_path);
exit;
