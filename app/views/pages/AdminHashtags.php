<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

$user ??= null;
$unreadCount ??= 0;
$banned_hashtags ??= [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Banned Hashtags - Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
* { margin:0; padding:0; box-sizing:border-box; user-select: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; }
body { font-family: 'Segoe UI', sans-serif; background: var(--bg-primary); color: var(--text-primary); line-height: 1.6; }

.admin-shell { display:flex; flex-direction:column; min-height:100vh; }
.page-container { padding: 2rem; max-width: 1200px; margin: 0 auto; width: 100%; }

.page-header { background: var(--bg-card); border-radius: 20px; padding: 2rem; margin-bottom: 2rem; border: 1px solid var(--border); }
.page-header h1 { font-size: 1.8rem; margin-bottom: 0.5rem; }
.page-header p { color: var(--text-secondary); }

.add-hashtag-section { background: var(--bg-card); border-radius: 18px; padding: 1.5rem; margin-bottom: 2rem; border: 1px solid var(--border); }

.add-form { display: flex; gap: 1rem; flex-wrap: wrap; }
.add-form input { flex: 1; min-width: 200px; padding: 0.75rem 1rem; border: 1px solid var(--border); border-radius: 12px; background: var(--bg-secondary); color: var(--text-primary); }
.add-form button { padding: 0.75rem 1.5rem; background: var(--accent); color: white; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
.add-form button:hover { background: var(--accent-hover); transform: translateY(-1px); }

.hashtags-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1rem; }

.hashtag-card { background: var(--bg-card); border-radius: 16px; padding: 1.25rem; border: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; transition: all 0.2s; }
.hashtag-card:hover { transform: translateY(-2px); box-shadow: var(--shadow); }

.hashtag-info { flex: 1; }
.hashtag-name { font-size: 1.1rem; font-weight: 600; color: var(--accent); margin-bottom: 0.25rem; }
.hashtag-meta { font-size: 0.85rem; color: var(--text-secondary); }

.unban-btn { padding: 0.5rem 1rem; background: rgba(239, 68, 68, 0.15); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 10px; font-size: 0.85rem; font-weight: 600; cursor: pointer; transition: all 0.2s; }
.unban-btn:hover { background: rgba(239, 68, 68, 0.25); transform: scale(1.05); }

.empty-state { text-align: center; padding: 4rem 2rem; color: var(--text-secondary); }
.empty-state i { font-size: 4rem; margin-bottom: 1rem; opacity: 0.3; }

.back-btn { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.2rem; background: var(--bg-secondary); color: var(--text-primary); border-radius: 12px; text-decoration: none; border: 1px solid var(--border); transition: all 0.2s; }
.back-btn:hover { background: var(--bg-primary); transform: translateY(-1px); }
</style>
</head>
<body>

<div class="admin-shell">
    <?php include __DIR__ . '/../components/Header.php'; ?>

    <div class="page-container">
        <div class="page-header">
            <a href="/admin/members" class="back-btn">
                <i class="fas fa-arrow-left"></i> Back to Admin
            </a>
            <h1 style="margin-top: 1rem;"><i class="fas fa-hashtag"></i> Banned Hashtags</h1>
            <p>Manage prohibited hashtags to maintain community safety</p>
        </div>

        <div class="add-hashtag-section">
            <h3 style="margin-bottom: 1rem;"><i class="fas fa-ban"></i> Ban New Hashtag</h3>
            <form class="add-form" onsubmit="banHashtag(event)">
                <input type="text" id="hashtag-input" placeholder="#hashtag" required>
                <input type="text" id="reason-input" placeholder="Reason (optional)">
                <button type="submit">Ban Hashtag</button>
            </form>
        </div>

        <div class="hashtags-grid">
            <?php if (!empty($banned_hashtags)): ?>
                <?php foreach ($banned_hashtags as $hashtag): ?>
                <div class="hashtag-card" id="hashtag-<?= $hashtag['id'] ?>">
                    <div class="hashtag-info">
                        <div class="hashtag-name">#<?= htmlspecialchars($hashtag['hashtag']) ?></div>
                        <div class="hashtag-meta">
                            Banned by @<?= htmlspecialchars($hashtag['banned_by_username']) ?>
                            <?php if (!empty($hashtag['reason'])): ?>
                                <br><small><?= htmlspecialchars($hashtag['reason']) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                    <button class="unban-btn" onclick="unbanHashtag(<?= $hashtag['id'] ?>, '<?= htmlspecialchars($hashtag['hashtag']) ?>')">
                        <i class="fas fa-check"></i> Unban
                    </button>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state" style="grid-column: 1 / -1;">
                    <i class="fas fa-hashtag"></i>
                    <h3>No Banned Hashtags</h3>
                    <p>Add hashtags to prevent them from being used</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function banHashtag(event) {
    event.preventDefault();
    
    const hashtag = document.getElementById('hashtag-input').value.replace('#', '').trim();
    const reason = document.getElementById('reason-input').value.trim();
    
    if (!hashtag) return;
    
    fetch('/admin/hashtags/ban', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'hashtag=' + encodeURIComponent(hashtag) + '&reason=' + encodeURIComponent(reason)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showConfirmModal(
                'Success',
                'Hashtag #' + hashtag + ' has been banned',
                function() {
                    location.reload();
                },
                'OK',
                ''
            );
        } else {
            showConfirmModal('Error', data.message, function() {}, 'OK', '');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function unbanHashtag(id, hashtag) {
    showConfirmModal(
        'Unban Hashtag',
        'Allow #' + hashtag + ' to be used again?',
        function() {
            fetch('/admin/hashtags/' + id + '/unban', {
                method: 'POST'
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('hashtag-' + id).remove();
                    
                    // Check if no hashtags left
                    if (document.querySelectorAll('.hashtag-card').length === 0) {
                        location.reload();
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    );
}
</script>

<?php include __DIR__ . '/../components/ConfirmModal.php'; ?>

</body>
</html>
