<?php
require "db_connect.php";
session_start();

$id = $_GET['id'] ?? 0;
$current_user_id = $_SESSION['user_id'] ?? 0;

// Fetch note with author name
$sql = "SELECT notes.*, users.name as author_name FROM notes JOIN users ON notes.user_id = users.id WHERE notes.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$note = $result->fetch_assoc();

if (!$note) {
    die("Note not found.");
}

// Access Control
if ($note['visibility'] === 'private' && $note['user_id'] != $current_user_id) {
    die("Access Denied: This note is private.");
}
?>
<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="style.css">
    <title><?= htmlspecialchars($note['title']) ?></title>
</head>

<body>
    <div class="container">
        <div class="topbar" style="margin-bottom: 30px;">
            <a href="index.php" class="brand">NoteShare</a>
            <div class="nav">
                <a href="public_notes.php" class="link-btn">Public Notes</a>
                <?php if ($current_user_id): ?>
                    <a href="dashboard.php" class="link-btn">&larr; Dashboard</a>
                    <?php if ($note['user_id'] == $current_user_id): ?>
                        <a href="edit_note.php?id=<?= $note['id'] ?>" class="link-btn" style="margin-right:10px;">Edit</a>
                        <a href="delete_note.php?id=<?= $note['id'] ?>" class="link-btn" style="color:#ef4444;" onclick="return confirm('Delete this note?');">Delete</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="login.php" class="link-btn">Login</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div style="border-bottom:1px solid #e5e7eb; padding-bottom:16px; margin-bottom:16px;">
                <h1 style="margin:0; font-size:24px;"><?= htmlspecialchars($note['title']) ?></h1>
                <p class="small" style="margin-top:8px;">
                    By <?= htmlspecialchars($note['author_name']) ?> &bull;
                    <span class="badge"><?= ucfirst($note['visibility']) ?></span>
                </p>
            </div>

            <div style="font-size:16px; line-height:1.6; color:#374151;">
                <?= nl2br(htmlspecialchars($note['description'])) ?>
            </div>

            <?php if ($note['file_path']):
                $ext      = strtolower(pathinfo($note['file_path'], PATHINFO_EXTENSION));
                $isImage  = in_array($ext, ['jpg','jpeg','png','gif','webp','bmp','svg']);
                $isOffice = in_array($ext, ['pptx','ppt','docx','doc','xlsx','xls']);
                $isPdf    = ($ext === 'pdf');

                // Build absolute public URL
                $protocol  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
                $host      = $_SERVER['HTTP_HOST'];
                // Derive the app's base path from the current script location
                // e.g. /note-share/view_note.php → base = /note-share/
                $basePath  = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/';
                $fullUrl   = $protocol . '://' . $host . $basePath . ltrim($note['file_path'], '/');
                $filePath  = htmlspecialchars($note['file_path']);
                $fullUrlJs = htmlspecialchars($fullUrl);

                // Detect localhost — MS Office Online Viewer needs a public URL
                $hostname    = strtolower(preg_replace('/:\d+$/', '', $host));
                $isLocalhost = in_array($hostname, ['localhost', '127.0.0.1', '::1']);

                // On localhost, Office files fall back to "open in new tab"
                $officePreviewable = $isOffice && !$isLocalhost;
                $previewable       = $isImage || $isPdf || $officePreviewable;

                $viewerType = $isImage ? 'image' : ($isPdf ? 'pdf' : ($officePreviewable ? 'office' : 'none'));
            ?>
                <div style="margin-top:24px; padding-top:16px; border-top:1px solid #e5e7eb; display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                    <?php if ($previewable): ?>
                        <button onclick="openAttachmentViewer('<?= $fullUrlJs ?>', '<?= $viewerType ?>')" class="primary" style="border:none; cursor:pointer; font-size:14px;">
                            👁 View Attachment
                        </button>
                    <?php endif; ?>
                    <?php if ($isOffice && $isLocalhost): ?>
                        <a href="serve_file.php?path=<?= urlencode($note['file_path']) ?>" target="_blank" class="primary" style="text-decoration:none; display:inline-block; font-size:14px;">
                            👁 Open Attachment
                        </a>
                    <?php endif; ?>
                    <a href="<?= $filePath ?>" download class="primary" style="text-decoration:none; display:inline-block; font-size:14px; background:#6b7280;">
                        ⬇ Download Attachment
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Attachment Viewer Modal -->
    <div id="attachmentModal" onclick="if(event.target===this)closeAttachmentViewer()" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.75); z-index:1000; align-items:center; justify-content:center; padding:20px;">
        <div style="background:#fff; border-radius:12px; max-width:90vw; max-height:90vh; width:900px; display:flex; flex-direction:column; overflow:hidden; box-shadow:0 25px 60px rgba(0,0,0,0.4);">
            <div style="display:flex; align-items:center; justify-content:space-between; padding:14px 20px; border-bottom:1px solid #e5e7eb;">
                <span style="font-weight:600; font-size:15px; color:#1f2937;">Attachment Preview</span>
                <button onclick="closeAttachmentViewer()" style="background:none; border:none; cursor:pointer; font-size:22px; color:#6b7280; line-height:1;" title="Close">&times;</button>
            </div>
            <div id="attachmentContent" style="flex:1; overflow:auto; display:flex; align-items:center; justify-content:center; padding:16px; min-height:300px;">
                <!-- content injected by JS -->
            </div>
        </div>
    </div>

    <script>
    function openAttachmentViewer(src, type) {
        var modal = document.getElementById('attachmentModal');
        var content = document.getElementById('attachmentContent');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';

        if (type === 'image') {
            content.innerHTML = '<img src="' + src + '" style="max-width:100%; max-height:75vh; border-radius:6px; object-fit:contain;" alt="Attachment">';
        } else if (type === 'pdf') {
            content.innerHTML = '<iframe src="' + src + '" style="width:860px; max-width:100%; height:75vh; border:none;"></iframe>';
        } else if (type === 'office') {
            var officeUrl = 'https://view.officeapps.live.com/op/embed.aspx?src=' + encodeURIComponent(src);
            content.innerHTML = '<iframe src="' + officeUrl + '" style="width:860px; max-width:100%; height:75vh; border:none;"></iframe>';
        }
    }
    function closeAttachmentViewer() {
        document.getElementById('attachmentModal').style.display = 'none';
        document.getElementById('attachmentContent').innerHTML = '';
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeAttachmentViewer();
    });
    </script>

</body>

</html>