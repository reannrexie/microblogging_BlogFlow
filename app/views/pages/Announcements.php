<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

// Pass data to Header
$user = $logged_in_user ?? null;
$unreadCount = $unread_count ?? 0;
$notifications = $_SESSION['notifications'] ?? [];
include __DIR__ . '/../components/Header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Announcements - BlogFlow</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
  --bg-primary: #0f172a;
  --bg-secondary: #1e293b;
  --bg-hover: #334155;
  --text-primary: #f8fafc;
  --text-secondary: #cbd5e1;
  --text-muted: #94a3b8;
  --border-color: rgba(59, 130, 246, 0.25);
  --accent-blue: #3b82f6;
  --accent-purple: #6366f1;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  user-select: none;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
}

html, body {
  width: 100%;
  height: 100%;
  font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
  background: var(--bg-primary);
  color: var(--text-primary);
}

.page-container {
  max-width: 900px;
  margin: 100px auto 2rem;
  padding: 0 1.5rem;
}

.page-header {
  margin-bottom: 2rem;
}

.page-header h1 {
  font-size: 2rem;
  font-weight: 700;
  color: var(--text-primary);
  margin-bottom: 0.5rem;
}

.page-header p {
  color: var(--text-muted);
  font-size: 1rem;
}

.announcements-list {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.announcement-card {
  background: var(--bg-secondary);
  border: 1px solid var(--border-color);
  border-radius: 16px;
  padding: 1.5rem;
  transition: all 0.3s ease;
}

.announcement-card:hover {
  border-color: var(--accent-blue);
  box-shadow: 0 4px 20px rgba(59, 130, 246, 0.15);
}

.announcement-header {
  display: flex;
  align-items: flex-start;
  gap: 1rem;
  margin-bottom: 1rem;
}

.announcement-icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  background: linear-gradient(135deg, var(--accent-blue), var(--accent-purple));
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.announcement-icon i {
  font-size: 1.5rem;
  color: white;
}

.announcement-meta {
  flex: 1;
}

.announcement-title {
  font-size: 1.25rem;
  font-weight: 600;
  color: var(--text-primary);
  margin-bottom: 0.25rem;
}

.announcement-info {
  display: flex;
  align-items: center;
  gap: 1rem;
  color: var(--text-muted);
  font-size: 0.875rem;
}

.announcement-type {
  display: inline-flex;
  align-items: center;
  gap: 0.25rem;
  padding: 0.25rem 0.75rem;
  background: rgba(59, 130, 246, 0.15);
  border-radius: 12px;
  color: #93c5fd;
  font-size: 0.75rem;
  font-weight: 500;
  text-transform: uppercase;
}

.priority-high {
  background: rgba(239, 68, 68, 0.15);
  color: #fca5a5;
}

.priority-medium {
  background: rgba(251, 146, 60, 0.15);
  color: #fdba74;
}

.priority-low {
  background: rgba(59, 130, 246, 0.15);
  color: #93c5fd;
}

.announcement-content {
  color: var(--text-secondary);
  line-height: 1.6;
  margin-bottom: 1rem;
}

.announcement-footer {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding-top: 1rem;
  border-top: 1px solid rgba(59, 130, 246, 0.15);
}

.announcement-author {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: var(--text-muted);
  font-size: 0.875rem;
}

.announcement-date {
  color: var(--text-muted);
  font-size: 0.875rem;
}

.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  color: var(--text-muted);
}

.empty-state i {
  font-size: 4rem;
  color: var(--text-muted);
  margin-bottom: 1rem;
  opacity: 0.5;
}

.empty-state h3 {
  font-size: 1.5rem;
  margin-bottom: 0.5rem;
  color: var(--text-secondary);
}

@media (max-width: 768px) {
  .page-container {
    margin-top: 80px;
    padding: 0 1rem;
  }

  .page-header h1 {
    font-size: 1.5rem;
  }

  .announcement-card {
    padding: 1rem;
  }

  .announcement-title {
    font-size: 1.1rem;
  }
}
</style>
</head>
<body>

<div class="page-container">
  <div class="page-header">
    <h1><i class="fa fa-bullhorn"></i> Announcements</h1>
    <p>Stay updated with the latest news and updates from the BlogFlow team</p>
  </div>

  <div class="announcements-list">
    <?php if (empty($announcements)): ?>
      <div class="empty-state">
        <i class="fa fa-bullhorn"></i>
        <h3>No Announcements</h3>
        <p>There are no active announcements at the moment. Check back later!</p>
      </div>
    <?php else: ?>
      <?php foreach ($announcements as $announcement): ?>
        <div class="announcement-card">
          <div class="announcement-header">
            <div class="announcement-icon">
              <i class="fa fa-<?= $announcement['type'] === 'maintenance' ? 'tools' : ($announcement['type'] === 'update' ? 'rocket' : 'info-circle') ?>"></i>
            </div>
            <div class="announcement-meta">
              <div class="announcement-title"><?= htmlspecialchars($announcement['title']) ?></div>
              <div class="announcement-info">
                <span class="announcement-type priority-<?= strtolower($announcement['priority']) ?>">
                  <?= ucfirst($announcement['priority']) ?> Priority
                </span>
                <span><i class="fa fa-user"></i> <?= htmlspecialchars($announcement['admin_username']) ?></span>
              </div>
            </div>
          </div>
          
          <div class="announcement-content">
            <?= nl2br(htmlspecialchars($announcement['content'])) ?>
          </div>
          
          <div class="announcement-footer">
            <div class="announcement-author">
              <i class="fa fa-clock"></i>
              Posted <?= date('F j, Y g:i A', strtotime($announcement['created_at'])) ?>
            </div>
            <?php if ($announcement['expires_at']): ?>
              <div class="announcement-date">
                <i class="fa fa-hourglass-half"></i>
                Expires <?= date('M j, Y', strtotime($announcement['expires_at'])) ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
