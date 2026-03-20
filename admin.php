<?php
/**
 * admin.php — NoteShare Full Admin Dashboard
 * Sections: Stats | User Management | Note Management
 */
session_start();
require "db_connect.php";

// ── Auth Guard ──────────────────────────────────────────────
if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] ?? '') !== 'admin') {
    http_response_code(403); ?>
    <!DOCTYPE html><html><head><title>Access Denied</title><link rel="stylesheet" href="style.css"></head>
    <body><div class="container" style="max-width:480px;margin-top:100px;text-align:center;">
        <div class="card"><div style="font-size:48px;">🔒</div>
        <h2 style="color:#ef4444;margin-top:0;">Access Denied</h2>
        <p style="color:#6b7280;">Admin access required.</p>
        <a href="login.php" class="primary" style="display:inline-block;text-decoration:none;margin-top:16px;">← Back to Login</a>
        </div></div></body></html>
    <?php exit;
}

$admin_id   = (int)$_SESSION['user_id'];
$admin_name = htmlspecialchars($_SESSION['user_name']);

// ── Stats ───────────────────────────────────────────────────
$total_users     = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$total_notes     = $conn->query("SELECT COUNT(*) FROM notes")->fetch_row()[0];
$total_logins    = $conn->query("SELECT COALESCE(SUM(login_count),0) FROM users")->fetch_row()[0];
$total_downloads = $conn->query("SELECT COALESCE(SUM(download_count),0) FROM notes")->fetch_row()[0];

// ── All Notes ───────────────────────────────────────────────
$notes_result = $conn->query(
    "SELECT notes.id, notes.title, notes.description, notes.visibility, notes.download_count,
            users.name AS author_name
     FROM notes
     JOIN users ON notes.user_id = users.id
     ORDER BY notes.id DESC"
);

// ── All Users ───────────────────────────────────────────────
$users_result = $conn->query(
    "SELECT id, name, email, role, login_count FROM users ORDER BY id ASC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — NoteShare</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ── Layout ── */
        body { background: #f1f5f9; }
        .admin-wrap { max-width: 1200px; margin: 0 auto; padding: 0 20px 60px; }

        /* ── Top Bar ── */
        .admin-topbar {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: #fff;
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 12px;
            margin-bottom: 32px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
        }
        .admin-topbar .brand { color:#fff; font-size:20px; font-weight:700; text-decoration:none; }
        .admin-badge { background:#f59e0b; color:#1e293b; font-size:10px; font-weight:800;
                       padding:2px 8px; border-radius:20px; margin-left:8px;
                       text-transform:uppercase; letter-spacing:.5px; vertical-align:middle; }
        .topbar-nav { display:flex; align-items:center; gap:20px; font-size:14px; color:#cbd5e1; }
        .topbar-nav a { color:#94a3b8; text-decoration:none; transition:color .2s; }
        .topbar-nav a:hover { color:#fff; }

        /* ── Section Tabs ── */
        .tab-bar { display:flex; gap:8px; margin-bottom:24px; border-bottom:2px solid #e2e8f0; }
        .tab-btn {
            padding:10px 24px; border:none; background:none; font-size:14px; font-weight:600;
            color:#64748b; cursor:pointer; border-bottom:3px solid transparent;
            margin-bottom:-2px; transition:all .2s; border-radius:6px 6px 0 0;
        }
        .tab-btn:hover { color:#6366f1; background:#f8fafc; }
        .tab-btn.active { color:#6366f1; border-bottom-color:#6366f1; }
        .tab-panel { display:none; }
        .tab-panel.active { display:block; }

        /* ── Stats Cards ── */
        .stats-grid {
            display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
            gap:20px; margin-bottom:0;
        }
        .stat-card {
            background:#fff; border-radius:14px; padding:24px 28px;
            box-shadow:0 2px 12px rgba(0,0,0,.07);
            border-left:5px solid #6366f1;
        }
        .stat-card.blue   { border-color:#3b82f6; }
        .stat-card.green  { border-color:#10b981; }
        .stat-card.orange { border-color:#f59e0b; }
        .stat-card.purple { border-color:#8b5cf6; }
        .stat-icon  { font-size:26px; margin-bottom:8px; }
        .stat-value { font-size:34px; font-weight:800; color:#1e293b; line-height:1; }
        .stat-label { font-size:12px; color:#64748b; font-weight:600;
                      text-transform:uppercase; letter-spacing:.5px; margin-top:4px; }

        /* ── Tables ── */
        .table-card { background:#fff; border-radius:14px; box-shadow:0 2px 12px rgba(0,0,0,.07); overflow:hidden; }
        .table-header { padding:18px 24px; border-bottom:1px solid #f1f5f9;
                        font-size:15px; font-weight:700; color:#1e293b; display:flex;
                        align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; }
        .admin-table { width:100%; border-collapse:collapse; font-size:14px; }
        .admin-table thead { background:#f8fafc; }
        .admin-table th { padding:12px 18px; text-align:left; font-size:11px; font-weight:700;
                          color:#64748b; text-transform:uppercase; letter-spacing:.5px;
                          border-bottom:1px solid #e2e8f0; }
        .admin-table td { padding:13px 18px; border-bottom:1px solid #f1f5f9;
                          color:#374151; vertical-align:middle; }
        .admin-table tbody tr:last-child td { border-bottom:none; }
        .admin-table tbody tr:hover { background:#fafbff; }

        /* ── Badges ── */
        .badge-role { display:inline-block; padding:3px 10px; border-radius:20px;
                      font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.4px; }
        .badge-admin  { background:#fef3c7; color:#92400e; }
        .badge-user   { background:#ede9fe; color:#5b21b6; }
        .badge-public  { background:#d1fae5; color:#065f46; }
        .badge-private { background:#fee2e2; color:#991b1b; }
        .count-pill { background:#e0e7ff; color:#3730a3; padding:3px 10px; border-radius:20px; font-size:13px; font-weight:600; }

        /* ── Action Buttons ── */
        .actions { display:flex; gap:6px; flex-wrap:wrap; }
        .btn { display:inline-block; padding:5px 12px; border-radius:8px; font-size:12px;
               font-weight:600; text-decoration:none; border:none; cursor:pointer;
               transition:opacity .2s; white-space:nowrap; }
        .btn:hover { opacity:.85; }
        .btn-view    { background:#e0e7ff; color:#3730a3; }
        .btn-edit    { background:#d1fae5; color:#065f46; }
        .btn-del     { background:#fee2e2; color:#dc2626; }
        .btn-promote { background:#fef3c7; color:#92400e; }
        .btn-demote  { background:#f1f5f9; color:#475569; }
        .btn-self    { background:#f1f5f9; color:#94a3b8; cursor:not-allowed; }

        /* ── Search / Filter Bar ── */
        .filter-bar { display:flex; gap:10px; flex-wrap:wrap; align-items:center; }
        .filter-bar input, .filter-bar select {
            padding:7px 12px; border:1px solid #e2e8f0; border-radius:8px;
            font-size:13px; background:#fff; color:#374151; outline:none;
        }
        .filter-bar input:focus, .filter-bar select:focus { border-color:#6366f1; }
        .btn-search { background:#6366f1; color:#fff; padding:7px 16px;
                      border-radius:8px; border:none; font-size:13px;
                      font-weight:600; cursor:pointer; }
        .btn-reset  { background:#f1f5f9; color:#64748b; padding:7px 14px;
                      border-radius:8px; border:none; font-size:13px;
                      font-weight:600; cursor:pointer; text-decoration:none; }

        /* ── Empty State ── */
        .empty-state { text-align:center; padding:48px; color:#94a3b8; font-size:14px; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .admin-topbar { flex-direction:column; gap:12px; }
            .admin-table { font-size:13px; }
            .admin-table th, .admin-table td { padding:10px 12px; }
        }
    </style>
</head>
<body>
<div class="admin-wrap">

    <!-- ── Navigation Bar ── -->
    <div class="admin-topbar">
        <div>
            <a href="index.php" class="brand">NoteShare</a>
            <span class="admin-badge">Admin</span>
        </div>
        <div class="topbar-nav">
            <span>👤 <?= $admin_name ?></span>
            <a href="dashboard.php">My Notes</a>
            <a href="logout.php">Logout →</a>
        </div>
    </div>

    <!-- ── Tab Navigation ── -->
    <div class="tab-bar">
        <button class="tab-btn active" onclick="switchTab('stats', this)">📊 Statistics</button>
        <button class="tab-btn"       onclick="switchTab('users', this)">👥 Users</button>
        <button class="tab-btn"       onclick="switchTab('notes', this)">📝 Notes</button>
    </div>

    <!-- ═══════════════════════════════════════════════════════
         TAB 1 — STATISTICS
    ═══════════════════════════════════════════════════════ -->
    <div id="tab-stats" class="tab-panel active">
        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon">👥</div>
                <div class="stat-value"><?= number_format($total_users) ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon">📝</div>
                <div class="stat-value"><?= number_format($total_notes) ?></div>
                <div class="stat-label">Total Notes</div>
            </div>
            <div class="stat-card orange">
                <div class="stat-icon">🔐</div>
                <div class="stat-value"><?= number_format($total_logins) ?></div>
                <div class="stat-label">Total Logins</div>
            </div>
            <div class="stat-card purple">
                <div class="stat-icon">⬇</div>
                <div class="stat-value"><?= number_format($total_downloads) ?></div>
                <div class="stat-label">Total Downloads</div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════
         TAB 2 — USER MANAGEMENT
    ═══════════════════════════════════════════════════════ -->
    <div id="tab-users" class="tab-panel">
        <div class="table-card">
            <div class="table-header">
                <span>👥 All Users</span>
                <span style="font-size:13px;color:#64748b;"><?= number_format($total_users) ?> registered</span>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Logins</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($users_result->num_rows === 0): ?>
                        <tr><td colspan="5" class="empty-state">No users found.</td></tr>
                    <?php else: ?>
                        <?php while ($u = $users_result->fetch_assoc()): ?>
                        <tr>
                            <td style="color:#94a3b8;">#<?= $u['id'] ?></td>
                            <td><strong><?= htmlspecialchars($u['name']) ?></strong></td>
                            <td style="color:#64748b;"><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <span class="badge-role <?= $u['role']==='admin' ? 'badge-admin':'badge-user' ?>">
                                    <?= htmlspecialchars($u['role']) ?>
                                </span>
                            </td>
                            <td><span class="count-pill"><?= (int)$u['login_count'] ?></span></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════════
         TAB 3 — NOTE MANAGEMENT
    ═══════════════════════════════════════════════════════ -->
    <div id="tab-notes" class="tab-panel">
        <div class="table-card">
            <div class="table-header">
                <span>📝 All Notes</span>
                <span style="font-size:13px;color:#64748b;"><?= number_format($notes_result->num_rows) ?> total</span>
            </div>

            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Visibility</th>
                        <th>Downloads</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($notes_result->num_rows === 0): ?>
                        <tr><td colspan="6" class="empty-state">No notes found.</td></tr>
                    <?php else: ?>
                        <?php while ($n = $notes_result->fetch_assoc()): ?>
                        <tr>
                            <td style="color:#94a3b8;">#<?= $n['id'] ?></td>
                            <td>
                                <strong><?= htmlspecialchars($n['title']) ?></strong>
                                <?php if ($n['description']): ?>
                                    <div style="font-size:12px;color:#94a3b8;margin-top:2px;max-width:260px;
                                                overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                        <?= htmlspecialchars(substr($n['description'], 0, 80)) ?>...
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td style="color:#64748b;"><?= htmlspecialchars($n['author_name']) ?></td>
                            <td>
                                <span class="badge-role <?= $n['visibility']==='public' ? 'badge-public':'badge-private' ?>">
                                    <?= ucfirst($n['visibility']) ?>
                                </span>
                            </td>
                            <td><span class="count-pill"><?= (int)$n['download_count'] ?></span></td>
                            <td>
                                <div class="actions">
                                    <a href="view_note.php?id=<?= $n['id'] ?>" target="_blank" class="btn btn-view">👁 View</a>
                                    <a href="admin_edit_note.php?id=<?= $n['id'] ?>" class="btn btn-edit">✏ Edit</a>
                                    <a href="admin_delete_note.php?id=<?= $n['id'] ?>"
                                       class="btn btn-del"
                                       onclick="return confirm('Delete note \'<?= htmlspecialchars(addslashes($n['title'])) ?>\'? This cannot be undone.')">
                                       🗑 Delete
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div><!-- /admin-wrap -->

<script>
// ── Tab Switching ──
function switchTab(name, btn) {
    // Hide all panels
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    // Show selected
    document.getElementById('tab-' + name).classList.add('active');
    btn.classList.add('active');
    // Keep URL clean
    history.replaceState(null, '', location.pathname + (name !== 'stats' ? '?tab=' + name : ''));
}

// ── Auto-open correct tab from URL ──
(function() {
    const params = new URLSearchParams(location.search);
    const tab = params.get('tab');
    if (tab === 'users') {
        document.querySelectorAll('.tab-btn')[1].click();
    } else if (tab === 'notes') {
        document.querySelectorAll('.tab-btn')[2].click();
    }
})();
</script>
</body>
</html>
