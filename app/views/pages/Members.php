<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

// Variables expected: $user, $users (array), $pagination (array), $search (string), $unreadCount, $notifications
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Members - Admin Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
/* --- Reset & Body --- */
html, body {
    margin: 0;
    padding: 0;
    width: 100%;
    min-height: 100vh;
    font-family: 'Segoe UI', sans-serif;
    background: var(--bg-primary);
    color: var(--text-primary);
    user-select: none;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
}

/* --- Header & Layout --- */
.members-shell {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* --- Card Container --- */
.card {
    background: var(--bg-card);
    border-radius: 20px;
    max-width: 1200px;
    margin: 2rem auto;
    padding: 2rem;
    box-shadow: 0 10px 30px var(--shadow);
}

/* --- Actions Row --- */
.actions-row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 1rem;
    margin-bottom: 1.5rem;
}

.actions-row input[type="text"] {
    padding: 0.6rem 1rem;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: var(--bg-secondary);
    color: var(--text-primary);
    outline: none;
    font-size: 0.9rem;
}

/* --- Buttons --- */
.btn {
    border: none;
    border-radius: 12px;
    padding: 0.6rem 1.25rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-primary {
    background: var(--accent);
    color: #fff;
}

.add-btn {
    min-width: 150px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.btn:hover {
    filter: brightness(1.1);
}

/* --- Table --- */
.table-wrapper {
    width: 100%;
    overflow-x: auto;
    border-radius: 16px;
    border: 1px solid var(--border);
    margin-bottom: 1rem;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: var(--bg-secondary);
}

th {
    text-align: left;
    padding: 0.75rem 1rem;
    color: var(--text-primary);
    font-size: 0.85rem;
    text-transform: uppercase;
}

td {
    padding: 0.85rem 1rem;
    border-bottom: 1px solid var(--border);
    color: var(--text-primary);
}

/* --- Actions inside table --- */
.row-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-pill {
    border-radius: 999px;
    padding: 0.4rem 0.9rem;
    font-size: 0.8rem;
    font-weight: 600;
    cursor: pointer;
    border: 1px solid var(--border);
    background: var(--bg-secondary);
    color: var(--text-primary);
    transition: 0.2s;
}

.btn-pill:hover {
    background: var(--bg-card);
}

.btn-pill.danger {
    border-color: #f87171;
    color: #f87171;
}

.btn-pill.danger:disabled {
    opacity: 0.5;
    cursor: default;
}

/* --- Tags --- */
.tag {
    padding: 0.2rem 0.5rem;
    border-radius: 8px;
    font-size: 0.75rem;
    font-weight: 600;
    color: var(--text-primary);
    background: transparent;
}

.tag-admin,
.tag-user {
    background: transparent;
    color: var(--text-primary);
}


/* --- Flash Messages --- */
.flash {
    padding: 0.75rem 1rem;
    border-radius: 12px;
    margin: 0.75rem 0;
    font-weight: 600;
}

.flash-success {
    background: rgba(34,197,94,0.12);
    color: #86efac;
    border: 1px solid rgba(34,197,94,0.2);
}

.flash-error {
    background: rgba(239,68,68,0.12);
    color: #fecaca;
    border: 1px solid rgba(239,68,68,0.2);
}

/* --- Pagination --- */
.pagination {
    display: flex;
    gap: 0.5rem;
    justify-content: center;
    margin-top: 1rem;
}

.page-btn {
    padding: 0.5rem 0.75rem;
    border-radius: 8px;
    background: transparent;
    color: var(--text-primary);
    border: 1px solid var(--border);
    text-decoration: none;
    font-size: 0.85rem;
}

.page-btn.active {
    background: var(--accent);
    border-color: var(--accent);
}

/* --- Empty table --- */
.empty {
    text-align: center;
    padding: 1rem;
    color: var(--text-secondary);
}
</style>
</head>
<body>

<div class="members-shell">
    <?php
    $user = $user ?? null;
    $unreadCount = $unreadCount ?? 0;
    $notifications = $notifications ?? [];
    include_once __DIR__ . '/../components/Header.php';
    ?>

    <section class="card">
        <div class="actions-row">
            <form class="search-form" method="get" action="">
                <input type="text" name="q" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Search users..." />
                <button type="submit" class="btn btn-primary">Search</button>
            </form>

            <a href="/admin/members/create" class="btn btn-primary add-btn">Add Account</a>
        </div>

        <!-- Admin Tools Navigation -->
        <div style="display: flex; gap: 0.75rem; margin-bottom: 1.5rem; flex-wrap: wrap;">
            <a href="/admin/reports" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: rgba(59, 130, 246, 0.15); color: #93c5fd; border: 1px solid rgba(59, 130, 246, 0.3); border-radius: 10px; text-decoration: none; font-size: 0.9rem; font-weight: 600; transition: all 0.2s;">
                <i class="fas fa-flag"></i> Review Reports
            </a>
            <a href="/admin/hashtags" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: rgba(168, 85, 247, 0.15); color: #d8b4fe; border: 1px solid rgba(168, 85, 247, 0.3); border-radius: 10px; text-decoration: none; font-size: 0.9rem; font-weight: 600; transition: all 0.2s;">
                <i class="fas fa-hashtag"></i> Banned Hashtags
            </a>
            <a href="/admin/flagged-content" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: rgba(239, 68, 68, 0.15); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 10px; text-decoration: none; font-size: 0.9rem; font-weight: 600; transition: all 0.2s;">
                <i class="fas fa-exclamation-triangle"></i> Flagged Content
            </a>
            <a href="/admin/filter-keywords" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: rgba(245, 158, 11, 0.15); color: #fcd34d; border: 1px solid rgba(245, 158, 11, 0.3); border-radius: 10px; text-decoration: none; font-size: 0.9rem; font-weight: 600; transition: all 0.2s;">
                <i class="fas fa-filter"></i> Filter Keywords
            </a>
            <a href="/admin/announcements" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background: rgba(34, 197, 94, 0.15); color: #86efac; border: 1px solid rgba(34, 197, 94, 0.3); border-radius: 10px; text-decoration: none; font-size: 0.9rem; font-weight: 600; transition: all 0.2s;">
                <i class="fas fa-bullhorn"></i> Announcements
            </a>
        </div>

        <!-- Flash messages -->
        <?php if (!empty($error)): ?>
          <div class="flash flash-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
          <div class="flash flash-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role/Status</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr><td colspan="4" class="empty">No user records found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($users as $member): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($member['username'] ?? '') ?>
                                    <?php if (($member['is_verifiedd'] ?? 0) == 1): ?>
                                        <i class="fas fa-check-circle" style="color: #3b82f6; margin-left: 0.25rem;" title="Verified"></i>
                                    <?php endif; ?>
                                    <?php if (($member['is_shadow_banned'] ?? 0) == 1): ?>
                                        <i class="fas fa-eye-slash" style="color: #f59e0b; margin-left: 0.25rem;" title="Shadow Banned"></i>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($member['email'] ?? '') ?></td>
                                <td>
                                    <?php if (($member['role'] ?? '') === 'banned'): ?>
                                        <span class="tag" style="background: rgba(239,68,68,0.15); color: #fca5a5; border: 1px solid rgba(239,68,68,0.3);">
                                            Banned (<?= ucfirst($member['ban_type'] ?? 'permanent') ?>)
                                        </span>
                                    <?php else: ?>
                                        <span class="tag <?= ($member['role'] ?? '') === 'admin' ? 'tag-admin' : 'tag-user' ?>">
                                            <?= htmlspecialchars(ucfirst($member['role'] ?? 'user')) ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="row-actions" style="gap: 0.25rem; flex-wrap: wrap;">
                                        <?php if (($user['id'] ?? 0) !== ($member['id'] ?? 0)): ?>
                                            <a class="btn-pill" href="/admin/members/<?= (int)($member['id'] ?? 0) ?>/edit" style="font-size: 0.8rem;">Edit</a>
                                            
                                            <?php if (($member['role'] ?? '') === 'banned'): ?>
                                                <button type="button" class="btn-pill" style="background: rgba(34,197,94,0.15); color: #86efac; border: 1px solid rgba(34,197,94,0.3); font-size: 0.8rem;" onclick="unbanUser(<?= $member['id'] ?>, '<?= htmlspecialchars($member['username']) ?>')">Unban</button>
                                            <?php else: ?>
                                                <button type="button" class="btn-pill" style="background: rgba(239,68,68,0.15); color: #fca5a5; border: 1px solid rgba(239,68,68,0.3); font-size: 0.8rem;" onclick="showBanModal(<?= $member['id'] ?>, '<?= htmlspecialchars($member['username']) ?>')">Ban</button>
                                            <?php endif; ?>
                                            
                                            <button type="button" class="btn-pill" style="background: rgba(168,85,247,0.15); color: #d8b4fe; border: 1px solid rgba(168,85,247,0.3); font-size: 0.8rem;" onclick="toggleShadowBan(<?= $member['id'] ?>, <?= ($member['is_shadow_banned'] ?? 0) == 1 ? 0 : 1 ?>)">
                                                <?= ($member['is_shadow_banned'] ?? 0) == 1 ? 'Unshadow' : 'Shadow' ?>
                                            </button>
                                            
                                            <button type="button" class="btn-pill" style="background: rgba(59,130,246,0.15); color: #93c5fd; border: 1px solid rgba(59,130,246,0.3); font-size: 0.8rem;" onclick="toggleVerify(<?= $member['id'] ?>, <?= ($member['is_verifiedd'] ?? 0) == 1 ? 0 : 1 ?>)">
                                                <?= ($member['is_verifiedd'] ?? 0) == 1 ? 'Unverify' : 'Verify' ?>
                                            </button>
                                            
                                            <button type="button" class="btn-pill" style="background: rgba(245,158,11,0.15); color: #fcd34d; border: 1px solid rgba(245,158,11,0.3); font-size: 0.8rem;" onclick="showWarningModal(<?= $member['id'] ?>, '<?= htmlspecialchars($member['username']) ?>')">
                                                <i class="fas fa-exclamation-triangle"></i> Warn
                                            </button>
                                            
                                            <button type="button" class="btn-pill danger" style="font-size: 0.8rem;" onclick="confirmDeleteUser(<?= $member['id'] ?>, '<?= htmlspecialchars($member['username']) ?>')">Delete</button>
                                            
                                            <!-- Hidden delete form -->
                                            <form id="delete-form-<?= $member['id'] ?>" method="POST" action="<?= site_url('admin/members/' . $member['id'] . '/delete') ?>" style="display: none;">
                                            </form>
                                        <?php else: ?>
                                            <button class="btn-pill" disabled style="font-size: 0.8rem;">Can't modify own account</button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if (($pagination['total_pages'] ?? 1) > 1): ?>
            <div class="pagination">
                <?php $cur = (int)($pagination['page'] ?? 1); $tp = (int)($pagination['total_pages'] ?? 1); ?>
                <a class="page-btn" href="?page=<?= max(1, $cur-1) ?><?= $search ? '&q='.urlencode($search) : '' ?>" <?= $cur===1 ? 'disabled' : '' ?>>← Prev</a>
                <?php for ($p=1;$p<=$tp;$p++): ?>
                    <a class="page-btn <?= $p===$cur ? 'active' : '' ?>" href="?page=<?= $p ?><?= $search ? '&q='.urlencode($search) : '' ?>"><?= $p ?></a>
                <?php endfor; ?>
                <a class="page-btn" href="?page=<?= min($tp, $cur+1) ?><?= $search ? '&q='.urlencode($search) : '' ?>" <?= $cur===$tp ? 'disabled' : '' ?>>Next →</a>
            </div>
        <?php endif; ?>

    </section>
</div>

<script>
function confirmDeleteUser(userId, username) {
    showConfirmModal(
        'Delete User', 
        'Are you sure you want to delete user "' + username + '"? This action cannot be undone.', 
        function() {
            document.getElementById('delete-form-' + userId).submit();
        }
    );
}

function showBanModal(userId, username) {
    const modal = document.createElement('div');
    modal.innerHTML = `
        <div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 9999;">
            <div style="background: var(--bg-card); border-radius: 20px; padding: 2rem; max-width: 400px; width: 90%; border: 1px solid var(--border);">
                <h3 style="margin-bottom: 1rem; color: var(--text-primary);">Ban User: ${username}</h3>
                
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Ban Type:</label>
                    <select id="ban-type" style="width: 100%; padding: 0.5rem; border-radius: 8px; background: var(--bg-secondary); color: var(--text-primary); border: 1px solid var(--border);">
                        <option value="permanent">Permanent</option>
                        <option value="temporary">Temporary</option>
                    </select>
                </div>
                
                <div id="days-field" style="margin-bottom: 1rem; display: none;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Days:</label>
                    <input type="number" id="ban-days" min="1" value="7" style="width: 100%; padding: 0.5rem; border-radius: 8px; background: var(--bg-secondary); color: var(--text-primary); border: 1px solid var(--border);">
                </div>
                
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; color: var(--text-secondary);">Reason:</label>
                    <textarea id="ban-reason" rows="3" style="width: 100%; padding: 0.5rem; border-radius: 8px; background: var(--bg-secondary); color: var(--text-primary); border: 1px solid var(--border);" placeholder="Enter reason for ban..."></textarea>
                </div>
                
                <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                    <button onclick="this.closest('div').parentElement.remove()" style="padding: 0.5rem 1rem; border-radius: 8px; background: var(--bg-secondary); color: var(--text-primary); border: 1px solid var(--border); cursor: pointer;">Cancel</button>
                    <button onclick="banUser(${userId})" style="padding: 0.5rem 1rem; border-radius: 8px; background: rgba(239,68,68,0.15); color: #fca5a5; border: 1px solid rgba(239,68,68,0.3); cursor: pointer;">Ban User</button>
                </div>
            </div>
        </div>
    `;
    document.body.appendChild(modal);
    
    document.getElementById('ban-type').addEventListener('change', function() {
        document.getElementById('days-field').style.display = this.value === 'temporary' ? 'block' : 'none';
    });
}

function banUser(userId) {
    const banType = document.getElementById('ban-type').value;
    const reason = document.getElementById('ban-reason').value;
    const days = document.getElementById('ban-days').value;
    
    if (!reason) {
        alert('Please enter a reason for the ban');
        return;
    }
    
    fetch('/admin/users/' + userId + '/ban', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'ban_type=' + banType + '&reason=' + encodeURIComponent(reason) + '&days=' + days
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message);
        }
    });
}

function unbanUser(userId, username) {
    showConfirmModal(
        'Unban User',
        'Unban user "' + username + '"?',
        function() {
            fetch('/admin/users/' + userId + '/unban', { method: 'POST' })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert(data.message);
                }
            });
        }
    );
}

function toggleShadowBan(userId, status) {
    fetch('/admin/users/' + userId + '/shadow-ban', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'status=' + status
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message);
        }
    });
}

function toggleVerify(userId, status) {
    fetch('/admin/users/' + userId + '/verify', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'status=' + status
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert(data.message);
        }
    });
}

function showWarningModal(userId, username) {
    const modal = document.createElement('div');
    modal.id = 'warning-modal';
    modal.style.cssText = 'position: fixed; inset: 0; background: rgba(0,0,0,0.7); display: flex; align-items: center; justify-content: center; z-index: 10000;';
    
    modal.innerHTML = `
        <div style="background: var(--bg-primary); padding: 2rem; border-radius: 16px; max-width: 500px; width: 90%;">
            <h2 style="color: var(--text-primary); margin-bottom: 1rem;">⚠️ Send Warning to ${username}</h2>
            <textarea id="warning-message" placeholder="Enter warning message..." style="width: 100%; min-height: 120px; padding: 0.75rem; border: 1px solid var(--border); border-radius: 8px; background: var(--bg-secondary); color: var(--text-primary); font-family: inherit; margin-bottom: 1rem; resize: vertical;"></textarea>
            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                <button onclick="document.getElementById('warning-modal').remove()" style="padding: 0.6rem 1.25rem; border: 1px solid var(--border); background: transparent; color: var(--text-primary); border-radius: 8px; cursor: pointer;">Cancel</button>
                <button onclick="sendWarning(${userId})" style="padding: 0.6rem 1.25rem; border: none; background: rgba(245,158,11,0.15); color: #fcd34d; border: 1px solid rgba(245,158,11,0.3); border-radius: 8px; cursor: pointer; font-weight: 600;">Send Warning</button>
            </div>
        </div>
    `;
    
    document.body.appendChild(modal);
}

function sendWarning(userId) {
    const message = document.getElementById('warning-message').value.trim();
    
    if (!message) {
        alert('Please enter a warning message');
        return;
    }
    
    fetch('/admin/users/' + userId + '/send-warning', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'message=' + encodeURIComponent(message)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('warning-modal').remove();
            alert(data.message);
        } else {
            alert('Error: ' + data.message);
        }
    });
}
</script>

<?php include __DIR__ . '/../components/ConfirmModal.php'; ?>

</body>
</html>
