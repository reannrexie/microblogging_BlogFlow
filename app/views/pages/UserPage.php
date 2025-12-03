<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

// Pass data to Header
$user = $user ?? null;
$unreadCount = $unreadCount ?? 0;
$notifications = $_SESSION['notifications'] ?? [];
include __DIR__ . '/../components/Header.php';
include_once __DIR__ . '/../../helpers/datetime_helper.php';

// Collect unique fonts from posts
$fonts = [];
if (!empty($posts)) {
    foreach ($posts as $post) {
        if (!empty($post['font_family'])) {
            $fonts[] = $post['font_family'];
        }
    }
}
$fonts = array_unique($fonts);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<?php
foreach($fonts as $font):
    $fontName = trim(explode(',', $font)[0]); // keep full font name before comma
    $fontNameForLink = str_replace(' ', '+', $fontName);
?>
<link href="https://fonts.googleapis.com/css2?family=<?= $fontNameForLink ?>&display=swap" rel="stylesheet">
<?php endforeach; ?>


<meta charset="UTF-8">
<title>User Dashboard - BlogFlow</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<style>
/* --- Reset & Body --- */
html, body {
  margin: 0;
  padding: 0;
  width: 100%;
  height: 100%;
  font-family: sans-serif;
  background: var(--bg-primary);
  color: var(--text-primary);
  user-select: none;
  -webkit-user-select: none;
  -moz-user-select: none;
  -ms-user-select: none;
  overflow-y: auto; /* allow scrolling on mobile */
}

/* --- Dashboard Grid --- */
.user-dashboard {
  display: grid;
  grid-template-columns: 320px 1fr 320px; /* Analytics | Feed | Profile */
  grid-template-rows: calc(100vh - 90px);
  gap: 1.5rem;
  padding: 1rem 2rem;
  box-sizing: border-box;
  width: 100%;
  margin: 0 auto;
}

/* --- Panels --- */
.panel {
  background: var(--bg-card);
  border-radius: 20px;
  padding: 1.5rem;
  box-shadow: var(--shadow);
  backdrop-filter: blur(12px);
  display: flex;
  flex-direction: column;
  overflow: hidden;
}

.panel-scroll {
  flex: 1;
  overflow-y: auto;
  min-height: 0;
}

/* --- Analytics Cards --- */
.analytics-cards {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.analytic-card {
  background: var(--bg-secondary);
  border-radius: 16px;
  padding: 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.3rem;
}

.analytic-card .label {
  color: var(--text-secondary);
  font-size: 0.85rem;
}

.analytic-card .value {
  font-size: 1.8rem;
  font-weight: 700;
  color: var(--text-primary);
}

.analytic-card small {
  color: var(--text-secondary);
}

/* --- Top Categories --- */
.category-list {
  list-style: none;
  padding: 0;
  margin: 0.5rem 0 0 0;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.category-list li {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: var(--bg-secondary);
  padding: 0.5rem 0.75rem;
  border-radius: 12px;
  font-size: 0.9rem;
  color: var(--text-primary);
}

.category-list .badge {
  background: var(--accent);
  color: #fff;
  font-size: 0.75rem;
  font-weight: 600;
  padding: 0.2rem 0.5rem;
  border-radius: 8px;
}

/* --- Admin Menu --- */
.admin-menu {
  list-style: none;
  padding: 0;
  margin: 0.5rem 0 0 0;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.admin-menu li {
  margin: 0;
}

.admin-menu-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  background: var(--bg-secondary);
  padding: 0.875rem 1rem;
  border-radius: 12px;
  color: var(--text-primary);
  text-decoration: none;
  transition: all 0.2s ease;
  border: 1px solid transparent;
}

.admin-menu-item:hover {
  background: rgba(59, 130, 246, 0.1);
  border-color: var(--accent);
  transform: translateX(4px);
}

.admin-menu-item i {
  font-size: 1.1rem;
  color: var(--accent);
  width: 20px;
  text-align: center;
}

.admin-menu-item span {
  font-size: 0.95rem;
  font-weight: 500;
}

/* --- Admin Dashboard --- */
.admin-dashboard {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 0;
}

.dashboard-header h2 {
  color: var(--text-primary);
  font-size: 1.5rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.export-btn {
  background: var(--accent);
  color: white;
  border: none;
  padding: 0.625rem 1.25rem;
  border-radius: 10px;
  font-size: 0.9rem;
  font-weight: 600;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  transition: all 0.2s;
}

.export-btn:hover {
  background: var(--accent-hover);
  transform: translateY(-2px);
}

.kpi-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1rem;
  margin-bottom: 2rem;
}

.kpi-card {
  background: var(--bg-card);
  border-radius: 12px;
  padding: 1rem;
  display: flex;
  gap: 0.875rem;
  align-items: center;
  border: 1px solid var(--border);
  transition: all 0.2s;
}

.kpi-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 12px rgba(0,0,0,0.15);
}

.kpi-icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
  color: white;
  flex-shrink: 0;
}

.kpi-info {
  flex: 1;
  min-width: 0;
}

.kpi-label {
  font-size: 0.8rem;
  color: var(--text-secondary);
  margin-bottom: 0.25rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.kpi-value {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--text-primary);
}

.section-title {
  margin: 2rem 0 1rem 0;
}

.section-title h3 {
  color: var(--text-primary);
  font-size: 1.25rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.charts-row {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 1.5rem;
  margin-bottom: 1.5rem;
}

.chart-full {
  grid-column: 1 / -1;
}

.chart-card {
  background: var(--bg-card);
  border-radius: 16px;
  padding: 1.25rem;
  border: 1px solid var(--border);
}

.chart-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.chart-header h3 {
  color: var(--text-primary);
  font-size: 1.1rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.chart-container {
  height: 250px;
  position: relative;
}

.btn-small {
  background: rgba(59, 130, 246, 0.1);
  color: var(--accent);
  border: 1px solid var(--accent);
  padding: 0.5rem 0.875rem;
  border-radius: 8px;
  font-size: 0.85rem;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-small:hover {
  background: var(--accent);
  color: white;
}

.trending-list {
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
}

.trending-item {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem;
  background: var(--bg-secondary);
  border-radius: 10px;
  transition: all 0.2s;
}

.trending-item:hover {
  background: rgba(59, 130, 246, 0.1);
}

.trending-rank {
  font-weight: 700;
  color: var(--accent);
  font-size: 1rem;
  width: 30px;
}

.trending-topic {
  flex: 1;
  color: var(--text-primary);
  font-weight: 600;
}

.trending-count {
  font-size: 0.85rem;
  color: var(--text-secondary);
}

.btn-icon {
  background: transparent;
  border: none;
  color: var(--text-secondary);
  cursor: pointer;
  padding: 0.25rem;
  border-radius: 6px;
  transition: all 0.2s;
}

.btn-icon:hover {
  background: rgba(239, 68, 68, 0.1);
  color: #ef4444;
}

.table-card {
  background: var(--bg-card);
  border-radius: 16px;
  padding: 1.25rem;
  border: 1px solid var(--border);
  overflow-x: auto;
}

.table-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.table-header h3 {
  color: var(--text-primary);
  font-size: 1.1rem;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.data-table {
  width: 100%;
  border-collapse: collapse;
}

.data-table thead {
  background: var(--bg-secondary);
}

.data-table th {
  padding: 0.875rem;
  text-align: left;
  font-size: 0.875rem;
  font-weight: 600;
  color: var(--text-secondary);
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.data-table td {
  padding: 0.875rem;
  border-top: 1px solid var(--border);
  color: var(--text-primary);
  font-size: 0.9rem;
}

.data-table tbody tr:hover {
  background: rgba(59, 130, 246, 0.05);
}

.text-center {
  text-align: center;
}

/* --- Feed Panel --- */
.feed-panel {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.feed-panel .posts-wrapper {
  flex: 1;
  overflow-y: auto;
  min-height: 0;
}

.status-section {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  background: var(--bg-card);
  border-radius: 18px;
  padding: 0.9rem 1.25rem;
  cursor: pointer;
  box-shadow: var(--shadow);
  flex-wrap: nowrap; /* force all elements in one line */
}

.status-section .avatar {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  border: 2px solid var(--border);
  flex-shrink: 0; /* do not shrink */
}

.status-section input {
  flex: 1 1 auto; /* take remaining space */
  min-width: 0;   /* allow shrinking in small screens */
  border: none;
  border-radius: 999px;
  padding: 0.65rem 1rem;
  background: var(--bg-secondary);
  color: var(--text-primary);
  font-size: 0.9rem;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.status-actions {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  flex-shrink: 0; /* keep icons visible, don't wrap */
}

.status-actions i {
  font-size: 1.1rem;
  color: var(--accent);
  cursor: pointer;
  transition: transform 0.15s;
}

.status-actions i:hover {
  transform: scale(1.2);
}

/* --- Profile Panel --- */
.profile-panel {
  display: flex;
  flex-direction: column;
}

.profile-card {
  background: var(--bg-card);
  border-radius: 18px;
  padding: 1.5rem;
  margin-bottom: 1.5rem;
  border: 1px solid var(--border);
  box-shadow: var(--shadow);
}

.profile-header {
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1rem;
}

.profile-avatar {
  width: 55px;
  height: 55px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--accent), var(--accent-hover));
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.3rem;
  font-weight: 700;
  color: white;
}

.profile-header h3 {
  margin: 0;
  color: var(--text-primary);
}

.profile-header p {
  margin: 0;
  font-size: 0.85rem;
  color: var(--text-secondary);
}

.profile-bio {
  margin-top: 1rem;
  padding: 0.75rem;
  background: var(--bg-secondary);
  border-left: 3px solid var(--accent);
  border-radius: 8px;
  font-size: 0.85rem;
  color: var(--text-secondary);
  font-style: italic;
  line-height: 1.4;
}

.profile-stats {
  display: flex;
  justify-content: space-between;
  gap: 0.5rem;
  margin-bottom: 1rem;
}

.profile-stats .label {
  font-size: 0.75rem;
  color: var(--text-secondary);
  text-transform: uppercase;
}

.profile-stats .value {
  display: block;
  margin-top: 0.15rem;
  font-weight: 600;
  color: var(--text-primary);
  font-size: 1rem;
}

.profile-btn {
  display: block;
  text-align: center;
  background: var(--accent);
  color: white;
  padding: 0.75rem;
  border-radius: 12px;
  text-decoration: none;
  margin-top: 1rem;
  font-weight: 600;
  transition: all 0.2s;
}

.profile-btn:hover {
  background: var(--accent-hover);
  transform: translateY(-1px);
}

/* --- Reminders --- */
.reminders {
  list-style: none;
  padding: 0;
  margin: 0.5rem 0 0 0;
  display: flex;
  flex-direction: column;
  gap: 0.75rem;
  color: var(--text-secondary);
}

.reminders li {
  padding-left: 1.25rem;
  position: relative;
  font-size: 0.9rem;
  line-height: 1.5;
}

.reminders li::before {
  content: '•';
  position: absolute;
  left: 0;
  color: var(--accent);
  font-size: 1.2rem;
}

/* --- Posts --- */
.post-card {
  background: rgba(15,23,42,0.8);
  border-radius: 16px;
  padding: 1rem;
  color: #e2e8f0;
}

.post-actions {
  display: flex;
  gap: 1rem;
  font-size: 0.9rem;
  margin-top: 0.5rem;
}

.post-actions span {
  display: flex;
  align-items: center;
  gap: 0.25rem;
}

/* --- Feed Empty --- */
.feed-message {
  text-align: center;
  background: rgba(15, 23, 42, 0.8);
  padding: 2rem;
  border-radius: 16px;
  color: #e2e8f0;
}

/* --- Responsive --- */
@media (max-width: 1400px) {
  .user-dashboard {
    grid-template-columns: 240px 1fr 240px;
  }
}

/* --- Responsive --- */
@media (max-width: 1200px) {
  .user-dashboard {
    grid-template-columns: 1fr;
    grid-template-rows: auto; /* panels stack */
    padding: 1rem;
    gap: 1rem;
  }

 .panel, .feed-panel {
    height: auto;
    width: 100%;
    padding: 1rem;
  }

  .feed-panel .posts-wrapper {
    height: auto;
  }
}

/* --- Extra Small Devices --- */
@media (max-width: 600px) {
  .status-section .avatar {
    width: 38px;
    height: 38px;
  }

  .status-actions i {
    font-size: 1rem;
  }

  .profile-avatar {
    width: 50px;
    height: 50px;
    font-size: 1.1rem;
  }

  .analytic-card .value {
    font-size: 1.5rem;
  }

  .analytic-card .label {
    font-size: 0.8rem;
  }
}

/* --- Highlighted Post --- */
.post-card.highlighted {
  border: 2px solid #3b82f6;
  box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
  animation: highlight-pulse 2s ease-in-out;
}

@keyframes highlight-pulse {
  0% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.5); }
  50% { box-shadow: 0 0 30px rgba(59, 130, 246, 0.8); }
  100% { box-shadow: 0 0 20px rgba(59, 130, 246, 0.5); }
}
</style>

</head>
<body>


<div class="user-dashboard">

  <!-- Admin Sidebar / Analytics Panel -->
  <aside class="panel analytics-panel">
    <div class="panel-scroll">
      <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
        <!-- Admin Menu -->
        <div class="panel-title">Admin Dashboard</div>
        <ul class="admin-menu">
          <li>
            <a href="/admin/members" class="admin-menu-item">
              <i class="fas fa-flag"></i>
              <span>Review Reports</span>
            </a>
          </li>
          <li>
            <a href="/admin/hashtags" class="admin-menu-item">
              <i class="fas fa-hashtag"></i>
              <span>Banned Hashtags</span>
            </a>
          </li>
          <li>
            <a href="/admin/flagged-content" class="admin-menu-item">
              <i class="fas fa-exclamation-triangle"></i>
              <span>Flagged Content</span>
            </a>
          </li>
          <li>
            <a href="/admin/filter-keywords" class="admin-menu-item">
              <i class="fas fa-filter"></i>
              <span>Filter Keywords</span>
            </a>
          </li>
          <li>
            <a href="/admin/announcements" class="admin-menu-item">
              <i class="fas fa-bullhorn"></i>
              <span>Announcements</span>
            </a>
          </li>
        </ul>
      <?php else: ?>
        <!-- User Analytics -->
        <div class="panel-title">Your Analytics</div>
        <div class="analytics-cards">
          <div class="analytic-card">
            <span class="label">Total Posts</span>
            <span class="value"><?= $analytics['totalPosts'] ?? 0 ?></span>
            <small><?= $analytics['lastPostDate'] ?? 'No posts yet' ?></small>
          </div>
          <div class="analytic-card">
            <span class="label">Engagements</span>
            <span class="value"><?= $analytics['totalEngagements'] ?? 0 ?></span>
            <small><?= $analytics['totalLikes'] ?? 0 ?> likes • <?= $analytics['totalComments'] ?? 0 ?> comments</small>
          </div>
          <div class="analytic-card">
            <span class="label">Media Uploads</span>
            <span class="value"><?= $analytics['totalMedia'] ?? 0 ?></span>
            <small><?= $analytics['images'] ?? 0 ?> images • <?= $analytics['videos'] ?? 0 ?> videos</small>
          </div>
        </div>

        <div class="panel-title mt">Top Categories</div>
        <ul class="category-list">
          <?php if (!empty($topCategories)): ?>
            <?php foreach ($topCategories as $cat): ?>
              <li>
                <span><?= htmlspecialchars($cat['name']) ?></span>
                <span class="badge"><?= $cat['count'] ?></span>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li class="empty">Not enough posts yet.</li>
          <?php endif; ?>
        </ul>
      <?php endif; ?>
    </div>
  </aside>

  <!-- Feed Panel -->
  <main class="feed-panel">
    <?php if (($_SESSION['user']['role'] ?? '') === 'admin'): ?>
      <!-- Admin Analytics (compact grid layout) -->
      <div style="background: var(--bg-card); border-radius: 20px; padding: 1.25rem; margin-bottom: 1.5rem; border: 1px solid var(--border);">
        <h3 style="margin-bottom: 1rem; color: var(--text-primary); font-size: 1.1rem;">
          <i class="fas fa-chart-line"></i> Your Analytics
        </h3>
        
        <!-- Compact 2-column grid -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1rem;">
          <!-- Stats Cards -->
          <div style="background: var(--bg-secondary); border-radius: 12px; padding: 0.875rem;">
            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.25rem;">Total Posts</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);"><?= $analytics['totalPosts'] ?? 0 ?></div>
            <div style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 0.25rem;"><?= $analytics['lastPostDate'] ?? 'No posts yet' ?></div>
          </div>
          
          <div style="background: var(--bg-secondary); border-radius: 12px; padding: 0.875rem;">
            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.25rem;">Engagements</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);"><?= $analytics['totalEngagements'] ?? 0 ?></div>
            <div style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 0.25rem;"><?= $analytics['totalLikes'] ?? 0 ?> likes • <?= $analytics['totalComments'] ?? 0 ?> comments</div>
          </div>
          
          <div style="background: var(--bg-secondary); border-radius: 12px; padding: 0.875rem;">
            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.25rem;">Media Uploads</div>
            <div style="font-size: 1.5rem; font-weight: 700; color: var(--text-primary);"><?= $analytics['totalMedia'] ?? 0 ?></div>
            <div style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 0.25rem;"><?= $analytics['images'] ?? 0 ?> images • <?= $analytics['videos'] ?? 0 ?> videos</div>
          </div>
          
          <!-- Top Categories in compact format -->
          <div style="background: var(--bg-secondary); border-radius: 12px; padding: 0.875rem;">
            <div style="font-size: 0.8rem; color: var(--text-secondary); margin-bottom: 0.5rem;"><i class="fas fa-star"></i> Top Categories</div>
            <div style="display: flex; flex-direction: column; gap: 0.375rem;">
              <?php if (!empty($topCategories)): ?>
                <?php foreach (array_slice($topCategories, 0, 3) as $cat): ?>
                  <div style="display: flex; justify-content: space-between; align-items: center; font-size: 0.8rem;">
                    <span style="color: var(--text-primary);"><?= htmlspecialchars($cat['name']) ?></span>
                    <span style="background: var(--accent); color: white; padding: 0.125rem 0.5rem; border-radius: 10px; font-size: 0.7rem; font-weight: 600;"><?= $cat['count'] ?></span>
                  </div>
                <?php endforeach; ?>
              <?php else: ?>
                <div style="font-size: 0.75rem; color: var(--text-secondary);">No categories yet</div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    <?php else: ?>
      <!-- Regular user create post section -->
      <div class="status-section" onclick="window.location='/posts/create'">
        <img class="avatar" src="https://cdn-icons-png.flaticon.com/512/847/847969.png" alt="avatar">
        <input type="text" placeholder="What's on your mind?" readonly />
        <div class="status-actions">
          <i class="fa fa-image"></i>
          <i class="fa fa-video-camera"></i>
          <i class="fa fa-paper-plane"></i>
        </div>
      </div>
    <?php endif; ?>

    <!-- User Search Results -->
    <?php if (!empty($user_results) && !empty($searchQuery)): ?>
      <div style="background: var(--bg-card); border-radius: 20px; padding: 1.5rem; margin-bottom: 1.5rem; border: 1px solid var(--border);">
        <h3 style="margin-bottom: 1rem; color: var(--text-primary);">
          <i class="fas fa-users"></i> People (<?= count($user_results) ?>)
        </h3>
        <div style="display: flex; flex-direction: column; gap: 1rem;">
          <?php foreach ($user_results as $found_user): ?>
            <?php 
            // Debug: Ensure we have the user ID
            $target_user_id = $found_user['id'] ?? $found_user['user_id'] ?? 0;
            $profile_url = site_url('users/view/' . $target_user_id);
            ?>
            <div style="display: flex; align-items: center; gap: 1rem; padding: 1rem; background: var(--bg-secondary); border-radius: 12px; cursor: pointer; transition: all 0.2s;" 
                 onclick="console.log('Navigating to:', '<?= $profile_url ?>'); window.location.href='<?= $profile_url ?>'" 
                 data-user-id="<?= $target_user_id ?>"
                 title="View profile of <?= htmlspecialchars($found_user['username']) ?>">
              <div style="width: 45px; height: 45px; border-radius: 50%; background: linear-gradient(135deg, var(--accent), var(--accent-hover)); display: flex; align-items: center; justify-content: center; font-size: 1.1rem; font-weight: 700; color: white;">
                <?= strtoupper(substr($found_user['username'] ?? 'U', 0, 1)) ?>
              </div>
              <div style="flex: 1;">
                <div style="font-weight: 600; color: var(--text-primary);">
                  <?= htmlspecialchars($found_user['username']) ?>
                  <?php if (($found_user['is_verifiedd'] ?? 0) == 1): ?>
                    <i class="fas fa-check-circle" style="color: #3b82f6; font-size: 0.85rem; margin-left: 0.25rem;" title="Verified"></i>
                  <?php endif; ?>
                </div>
                <div style="font-size: 0.85rem; color: var(--text-secondary);"><?= htmlspecialchars($found_user['email']) ?></div>
              </div>
              <i class="fas fa-chevron-right" style="color: var(--text-secondary);"></i>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="posts-wrapper">
      <?php if (!empty($posts)): ?>
          <?php foreach ($posts as $post): ?>
<?php
// Prepare media paths for each post
$mediaFiles = [];

// First try to get media from media_path (new format)
if (!empty($post['media_path'])) {
    $decoded = json_decode($post['media_path'], true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $mediaFiles = $decoded;
    }
}

// Fallback to media_files if no media found
if (empty($mediaFiles) && !empty($post['media_files'])) {
    $decoded = json_decode($post['media_files'], true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $mediaFiles = $decoded;
    }
}

// Fallback to images if still no media found
if (empty($mediaFiles) && !empty($post['images'])) {
    $decoded = json_decode($post['images'], true);
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
        $mediaFiles = $decoded;
    }
}

// Clean and validate paths
$mediaFiles = array_values(array_filter(array_map(function($path) {
    $path = trim($path);
    // Remove any leading slashes or backslashes
    $path = ltrim($path, '/\\');
    // Ensure path starts with 'uploads/'
    if (strpos($path, 'uploads/') !== 0) {
        $path = 'uploads/' . $path;
    }
    return $path;
}, $mediaFiles)));

// Debug: Uncomment to see the processed media files
// error_log('Processed media files: ' . print_r($mediaFiles, true));
?>
<div class="post-card<?= (isset($_GET['post_id']) && $_GET['post_id'] == $post['post_id']) ? ' highlighted' : '' ?>" id="post-<?= $post['post_id'] ?>">
<?php include __DIR__ . '/../components/PostCard.php'; ?>
</div>

          <?php endforeach; ?>
      <?php else: ?>
          <div class="feed-message">No posts to show. Start creating content!</div>
      <?php endif; ?>
    </div>
    
  </main>

  <!-- Profile Panel -->
  <aside class="panel profile-panel">
    <?php if (!empty($user)): ?>
    <div class="panel-scroll">
      <div class="profile-card">
        <div class="profile-header">
          <div class="profile-avatar"><?= strtoupper($user['username'][0] ?? '?') ?></div>
          <div>
            <h3><?= htmlspecialchars($user['username']) ?></h3>
            <p><?= htmlspecialchars($user['email']) ?></p>
          </div>
        </div>
        <?php if (!empty($user['bio'])): ?>
        <div class="profile-bio">
          <i class="fas fa-quote-left" style="color: var(--accent); font-size: 0.8rem; margin-right: 0.5rem;"></i>
          <span><?= nl2br(htmlspecialchars($user['bio'])) ?></span>
        </div>
        <?php endif; ?>
        <div class="profile-stats">
          <div>
            <span class="label">Role</span>
            <span class="value"><?= htmlspecialchars($user['role']) ?></span>
          </div>
          <div>
            <span class="label">Notifications</span>
            <span class="value"><?= $unreadCount ?></span>
          </div>
        </div>
        <a href="/users/profile" class="profile-btn">View full profile</a>
      </div>

      <div class="panel-title">Reminders</div>
      <ul class="reminders">
        <li>Stay active and engage with others.</li>
        <li>Share media-rich posts for better reach.</li>
        <li>Check notifications to stay updated.</li>
      </ul>
    </div>
    <?php endif; ?>
  </aside>

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    let postId = urlParams.get('post_id');
    const commentId = urlParams.get('comment');
    const replyId = urlParams.get('reply');

    // Also check for post ID in hash (for like notifications)
    if (!postId && window.location.hash.startsWith('#post-')) {
        postId = window.location.hash.replace('#post-', '');
    }

    if (postId) {
        const postElement = document.getElementById('post-' + postId);
        if (postElement) {
            // Add highlighted class if not already present
            if (!postElement.classList.contains('highlighted')) {
                postElement.classList.add('highlighted');
            }

            // Expand comments section if we have a comment or reply to highlight
            if (commentId || replyId) {
                const commentsDiv = postElement.querySelector('.comments');
                if (commentsDiv && !commentsDiv.classList.contains('visible')) {
                    commentsDiv.classList.add('visible');
                }
            }

            // Scroll to the post first
            postElement.scrollIntoView({ behavior: 'smooth', block: 'center' });

            // Then scroll to the specific comment or reply after a short delay
            setTimeout(() => {
                let targetElement = null;
                if (replyId) {
                    targetElement = document.getElementById('reply-' + replyId);
                } else if (commentId) {
                    targetElement = document.getElementById('comment-' + commentId);
                }

                if (targetElement) {
                    targetElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    // Add a temporary highlight effect
                    targetElement.style.backgroundColor = 'rgba(59, 130, 246, 0.2)';
                    targetElement.style.borderColor = '#3b82f6';
                    targetElement.style.boxShadow = '0 0 10px rgba(59, 130, 246, 0.5)';
                    setTimeout(() => {
                        targetElement.style.backgroundColor = '';
                        targetElement.style.borderColor = '';
                        targetElement.style.boxShadow = '';
                    }, 3000);
                }
            }, 500);
        }
        
        // Scroll to specific post if post_id is in URL
        const urlParams = new URLSearchParams(window.location.search);
        const postId = urlParams.get('post_id');
        if (postId) {
            setTimeout(() => {
                const postElement = document.getElementById('post-' + postId);
                if (postElement) {
                    postElement.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }, 500);
        }
    }
});

</script>

<?php include __DIR__ . '/../components/ConfirmModal.php'; ?>

</body>
</html>
