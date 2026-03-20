<?php
/**
 * admin_edit_note.php — Admin edits any note (title, description, visibility)
 * No ownership restriction — admin can edit all notes.
 */
session_start();
require "db_connect.php";

// ── Auth Guard ──────────────────────────────────────────────
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403);
    die("Access Denied.");
}

$note_id = (int)($_GET['id'] ?? 0);
$message = '';

if ($note_id <= 0) {
    header("Location: admin.php?tab=notes");
    exit;
}

// ── Fetch Note ──────────────────────────────────────────────
$stmt = $conn->prepare(
    "SELECT notes.*, users.name AS author_name
     FROM notes JOIN users ON notes.user_id = users.id
     WHERE notes.id = ?"
);
$stmt->bind_param("i", $note_id);
$stmt->execute();
$note = $stmt->get_result()->fetch_assoc();

if (!$note) {
    header("Location: admin.php?tab=notes");
    exit;
}

// ── Handle POST (Save Changes) ──────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']       ?? '');
    $description = trim($_POST['description'] ?? '');
    $visibility  = $_POST['visibility'] ?? 'private';

    // Validate
    if ($title === '' || $description === '') {
        $message = "Title and description cannot be empty.";
    } elseif (!in_array($visibility, ['public', 'private'])) {
        $message = "Invalid visibility value.";
    } else {
        $upd = $conn->prepare(
            "UPDATE notes SET title = ?, description = ?, visibility = ? WHERE id = ?"
        );
        $upd->bind_param("sssi", $title, $description, $visibility, $note_id);

        if ($upd->execute()) {
            header("Location: admin.php?tab=notes");
            exit;
        } else {
            $message = "Error saving changes. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Note — Admin</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background: #f1f5f9; }
        .page-wrap { max-width: 700px; margin: 60px auto; padding: 0 20px; }
        .page-topbar { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; }
        .page-topbar .back-link { color:#6366f1; text-decoration:none; font-size:14px; font-weight:600; }
        .page-topbar .back-link:hover { text-decoration:underline; }
        .edit-card { background:#fff; border-radius:14px; padding:32px;
                     box-shadow:0 2px 16px rgba(0,0,0,.08); }
        .edit-card h2 { margin:0 0 6px; font-size:20px; color:#1e293b; }
        .edit-meta { font-size:13px; color:#94a3b8; margin-bottom:24px; }
        .form-group { margin-bottom:20px; }
        .form-group label { display:block; font-size:13px; font-weight:600;
                            color:#374151; margin-bottom:6px; }
        .form-group input, .form-group textarea, .form-group select {
            width:100%; padding:10px 14px; border:1px solid #e2e8f0; border-radius:10px;
            font-size:14px; color:#374151; background:#fff; outline:none;
            transition:border-color .2s; box-sizing:border-box;
        }
        .form-group input:focus, .form-group textarea:focus, .form-group select:focus {
            border-color:#6366f1;
        }
        .form-group textarea { resize:vertical; min-height:160px; line-height:1.6; }
        .form-actions { display:flex; gap:12px; margin-top:24px; }
        .btn-save   { background:#6366f1; color:#fff; padding:10px 24px; border:none;
                      border-radius:10px; font-size:14px; font-weight:600; cursor:pointer; flex:1; }
        .btn-save:hover { background:#4f46e5; }
        .btn-cancel { background:#f1f5f9; color:#374151; padding:10px 24px; border:1px solid #e2e8f0;
                      border-radius:10px; font-size:14px; font-weight:600; text-decoration:none;
                      text-align:center; flex:1; }
        .alert-error { background:#fee2e2; color:#dc2626; padding:12px 16px;
                       border-radius:10px; font-size:14px; margin-bottom:20px; }
        .orig-preview { background:#f8fafc; border-radius:10px; padding:14px 16px;
                        font-size:13px; color:#64748b; margin-bottom:24px;
                        border-left:4px solid #6366f1; line-height:1.6; }
    </style>
</head>
<body>
<div class="page-wrap">
    <div class="page-topbar">
        <a href="admin.php?tab=notes" class="back-link">← Back to Admin Dashboard</a>
        <span style="font-size:13px; color:#94a3b8;">Editing as Admin</span>
    </div>

    <div class="edit-card">
        <h2>✏️ Edit Note</h2>
        <div class="edit-meta">
            Note #<?= $note_id ?> · Author: <strong><?= htmlspecialchars($note['author_name']) ?></strong>
        </div>

        <?php if ($message): ?>
            <div class="alert-error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title"
                       value="<?= htmlspecialchars($note['title']) ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description / Content</label>
                <textarea id="description" name="description" required><?= htmlspecialchars($note['description']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="visibility">Visibility</label>
                <select id="visibility" name="visibility">
                    <option value="public"  <?= $note['visibility']==='public'  ? 'selected':'' ?>>🌐 Public</option>
                    <option value="private" <?= $note['visibility']==='private' ? 'selected':'' ?>>🔒 Private</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">💾 Save Changes</button>
                <a href="admin.php?tab=notes" class="btn-cancel">Cancel</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
