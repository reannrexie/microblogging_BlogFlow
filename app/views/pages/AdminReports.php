<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

$user ??= null;
$unreadCount ??= 0;
$reports ??= [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Review Reports - Admin</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
* { margin:0; padding:0; box-sizing:border-box; user-select: none; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; }
body { font-family: 'Segoe UI', sans-serif; background: var(--bg-primary); color: var(--text-primary); line-height: 1.6; }

.admin-shell { display:flex; flex-direction:column; min-height:100vh; }
.page-container { padding: 2rem; max-width: 1400px; margin: 0 auto; width: 100%; }

.page-header { background: var(--bg-card); border-radius: 20px; padding: 2rem; margin-bottom: 2rem; border: 1px solid var(--border); }
.page-header h1 { font-size: 1.8rem; margin-bottom: 0.5rem; }
.page-header p { color: var(--text-secondary); }

.reports-grid { display: grid; gap: 1.5rem; }

.report-card { background: var(--bg-card); border-radius: 18px; padding: 1.5rem; border: 1px solid var(--border); box-shadow: var(--shadow); }

.report-header { display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border); }

.report-info { flex: 1; }
.report-id { font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 0.25rem; }
.reporter { font-size: 0.9rem; color: var(--text-secondary); }
.reporter strong { color: var(--text-primary); }

.report-reason { display: inline-block; padding: 0.4rem 1rem; background: rgba(239, 68, 68, 0.15); color: #fca5a5; border-radius: 999px; font-size: 0.85rem; font-weight: 600; }

.post-preview { background: var(--bg-secondary); padding: 1rem; border-radius: 12px; margin: 1rem 0; border-left: 3px solid var(--accent); }
.post-author { font-weight: 600; color: var(--accent); margin-bottom: 0.5rem; }
.post-content { color: var(--text-primary); line-height: 1.6; }

.media-preview { display: flex; gap: 0.5rem; margin-top: 0.75rem; flex-wrap: wrap; }
.media-preview img { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); }

.report-actions { display: flex; gap: 0.75rem; margin-top: 1rem; flex-wrap: wrap; }

.action-btn { padding: 0.6rem 1.2rem; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 0.5rem; }

.action-btn.approve { background: rgba(34, 197, 94, 0.15); color: #4ade80; border: 1px solid rgba(34, 197, 94, 0.3); }
.action-btn.approve:hover { background: rgba(34, 197, 94, 0.25); transform: translateY(-1px); }

.action-btn.warn { background: rgba(251, 191, 36, 0.15); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); }
.action-btn.warn:hover { background: rgba(251, 191, 36, 0.25); transform: translateY(-1px); }

.action-btn.delete { background: rgba(239, 68, 68, 0.15); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.3); }
.action-btn.delete:hover { background: rgba(239, 68, 68, 0.25); transform: translateY(-1px); }

.action-btn.suspend { background: rgba(124, 58, 237, 0.15); color: #a78bfa; border: 1px solid rgba(124, 58, 237, 0.3); }
.action-btn.suspend:hover { background: rgba(124, 58, 237, 0.25); transform: translateY(-1px); }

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
            <h1 style="margin-top: 1rem;"><i class="fas fa-flag"></i> Review Reported Posts</h1>
            <p>Review and moderate user-reported content</p>
        </div>

        <div class="reports-grid">
            <?php if (!empty($reports)): ?>
                <?php foreach ($reports as $report): ?>
                <div class="report-card">
                    <div class="report-header">
                        <div class="report-info">
                            <div class="report-id">Report #<?= $report['report_id'] ?> • <?= date('M d, Y H:i', strtotime($report['created_at'])) ?></div>
                            <div class="reporter">Reported by <strong>@<?= htmlspecialchars($report['reporter_username']) ?></strong></div>
                        </div>
                        <span class="report-reason"><?= htmlspecialchars($report['reason']) ?></span>
                    </div>

                    <div class="post-preview">
                        <div class="post-author">@<?= htmlspecialchars($report['poster_username']) ?></div>
                        <div class="post-content"><?= htmlspecialchars($report['content']) ?></div>
                        
                        <?php if (!empty($report['media_path'])): ?>
                            <?php 
                            $media = json_decode($report['media_path'], true);
                            if ($media && is_array($media)): 
                            ?>
                            <div class="media-preview">
                                <?php foreach (array_slice($media, 0, 4) as $path): ?>
                                    <img src="/<?= htmlspecialchars($path) ?>" alt="Media">
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>

                    <div class="report-actions">
                        <button class="action-btn approve" onclick="reviewReport(<?= $report['report_id'] ?>, 'approve')">
                            <i class="fas fa-check"></i> Approve (No Violation)
                        </button>
                        <button class="action-btn warn" onclick="reviewReport(<?= $report['report_id'] ?>, 'warn')">
                            <i class="fas fa-exclamation-triangle"></i> Warn User
                        </button>
                        <button class="action-btn delete" onclick="reviewReport(<?= $report['report_id'] ?>, 'delete')">
                            <i class="fas fa-trash"></i> Delete Post
                        </button>
                        <button class="action-btn suspend" onclick="reviewReport(<?= $report['report_id'] ?>, 'suspend')">
                            <i class="fas fa-ban"></i> Suspend User
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <h3>No Pending Reports</h3>
                    <p>All reports have been reviewed</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function reviewReport(reportId, action) {
    const messages = {
        'approve': 'Approve this report? No action will be taken against the post.',
        'warn': 'Send a warning to the user?',
        'delete': 'Delete this post? The user will be notified.',
        'suspend': 'Suspend this user and delete the post? This is a serious action.'
    };
    
    showConfirmModal(
        'Review Report',
        messages[action],
        function() {
            fetch('/admin/reports/' + reportId + '/review', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'action=' + action
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showConfirmModal(
                        'Success',
                        'Report reviewed successfully!',
                        function() {
                            location.reload();
                        },
                        'OK',
                        ''
                    );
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
