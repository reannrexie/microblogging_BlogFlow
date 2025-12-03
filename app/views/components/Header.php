<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

// Props: $user (array), $unreadCount (int), $notifications (array)
// Fallback to session if not provided
$user ??= $_SESSION['logged_in_user'] ?? null;
$unreadCount ??= $_SESSION['unread_count'] ?? 0;
$totalNotificationsCount ??= $_SESSION['total_notifications_count'] ?? 0;
$notifications ??= $_SESSION['notifications'] ?? [];
?>

<header class="header">
  <!-- Brand -->
  <div class="brand">
    <i class="fas fa-blog" style="color: #3b82f6; font-size: 2.5rem;"></i>
    <div class="brand-text">
      <div class="brand-title">BlogFlow</div>
      <div class="brand-sub">Share Your Story</div>
    </div>
  </div>

  <!-- Center Search -->
  <div class="center-controls">
    <div class="search">
      <i class="fa fa-search search-icon" onclick="doSearch()" title="Search"></i>
      <input type="text" id="searchInput" placeholder="Search posts, people..." 
             onkeypress="if(event.key==='Enter') doSearch()" />
      <i class="fa fa-times clear-icon" id="clearSearch" onclick="clearSearch()" title="Clear search"></i>
    </div>
  </div>

  <!-- Navigation -->
  <nav class="nav">
    <a href="/users/user-page" class="nav-link">Home</a>
    <a href="/categories" class="nav-link">Categories</a>
    <?php if (($user['role'] ?? '') === 'admin'): ?>
      <a href="/admin/members" class="nav-link">Manage</a>
    <?php endif; ?>

    <!-- Announcements -->
    <div class="notification-container">
      <button class="bell" onclick="window.location.href='/announcements'" aria-label="Announcements" title="Announcements">
        <i class="fa fa-bullhorn"></i>
      </button>
    </div>

    <!-- Notifications -->
    <?php if ($_SERVER['REQUEST_URI'] !== '/notifications'): ?>
    <div class="notification-container">
      <button class="bell" onclick="toggleDropdown()" aria-label="Notifications">
        <i class="fa fa-bell"></i>
        <?php if ($unreadCount > 0): ?>
          <span class="badge"><?= $unreadCount > 99 ? '99+' : $unreadCount ?></span>
        <?php endif; ?>
      </button>

      <div class="notif-dropdown" id="notifDropdown">
        <div class="notif-header">
          <span>Notifications</span>
          <a href="/notifications" class="view-all">View All</a>
        </div>
        <div class="notif-body">
          <?php if (empty($notifications)): ?>
            <div class="empty">No notifications</div>
          <?php else: ?>

<?php foreach ($notifications as $n): ?>
<div class="notif-item <?= ($n['is_read'] ?? 1) == 0 ? 'unread' : '' ?>" onclick="handleNotificationClick(<?= $n['notification_id'] ?>, <?= $n['post_id'] ?? 'null' ?>, <?= $n['comment_id'] ?? 'null' ?>, <?= $n['reply_id'] ?? 'null' ?>)">
    <div class="msg">
        <strong><?= htmlspecialchars($n['actor_username'] ?? 'Someone') ?></strong>
        <?= htmlspecialchars($n['message'] ?? '') ?>
    </div>
    <div class="ts"><?= htmlspecialchars($n['created_at'] ?? '') ?></div>
</div>
<?php endforeach; ?>

          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Theme Switcher -->
    <div class="theme-switcher-container">
      <button class="theme-btn" onclick="toggleThemeMenu()" aria-label="Change Theme">
        <i class="fas fa-adjust" id="themeIcon"></i>
      </button>
      <div class="theme-menu" id="themeMenu">
        <div class="theme-option" data-theme="dark" onclick="setTheme('dark')">
          <i class="fas fa-moon"></i>
          <span>Dark</span>
          <i class="fas fa-check theme-check"></i>
        </div>
        <div class="theme-option" data-theme="dim" onclick="setTheme('dim')">
          <i class="fas fa-cloud-moon"></i>
          <span>Dim</span>
          <i class="fas fa-check theme-check"></i>
        </div>
        <div class="theme-option" data-theme="light" onclick="setTheme('light')">
          <i class="fas fa-sun"></i>
          <span>Light</span>
          <i class="fas fa-check theme-check"></i>
        </div>
      </div>
    </div>

    <!-- Profile Link -->
    <a href="/users/profile" class="nav-link profile-link">
      <i class="fa fa-user-circle"></i>
    </a>
  </nav>
</header>

<script>
const dropdown = document.getElementById('notifDropdown');
const searchInput = document.getElementById('searchInput');
const clearBtn = document.getElementById('clearSearch');

function toggleDropdown() {
  dropdown.classList.toggle('open');
}


// Simple redirect search
function doSearch() {
  const query = searchInput.value.trim();
  window.location.href = query 
      ? `/users/user-page?search=${encodeURIComponent(query)}`
      : `/users/user-page`;
}

function clearSearch() {
  searchInput.value = '';
  searchInput.focus();
}

searchInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') doSearch();
});
clearBtn.addEventListener('click', clearSearch);

// Close dropdown when clicking outside
window.addEventListener('click', (e) => {
  if (!e.target.closest('.notification-container')) {
    dropdown.classList.remove('open');
  }
});

async function handleNotificationClick(notificationId, postId, commentId, replyId) {
    // Mark as read via AJAX
    try {
        const response = await fetch('/notifications/mark_read', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'notification_id=' + notificationId
        });

        if (!response.ok) {
            throw new Error('Failed to mark notification as read');
        }

        // Update the notification count
        const badge = document.querySelector('.badge');
        if (badge) {
            const currentCount = parseInt(badge.textContent);
            if (currentCount > 1) {
                badge.textContent = currentCount - 1;
            } else {
                badge.remove();
            }
        }
        
        // Remove unread class
        const notifItem = document.querySelector(`[onclick*="${notificationId}"]`);
        if (notifItem) {
            notifItem.classList.remove('unread');
        }

        // Navigate to the appropriate URL
        let url = '/users/user-page';
        if (postId != null) {
            url += `?post_id=${postId}`;
            if (replyId && replyId !== 'null') {
                url += `&comment=${commentId}&reply=${replyId}#reply-${replyId}`;
            } else if (commentId && commentId !== 'null') {
                url += `&comment=${commentId}#comment-${commentId}`;
            }
        } else {
            // If no post ID, go to notifications page
            url = '/notifications';
        }
        window.location.href = url;

    } catch (error) {
        console.error('Error marking notification as read:', error);
        // Still navigate even if marking as read fails
        let url = '/users/user-page';
        if (postId && postId !== 0) {
            url += `?post_id=${postId}`;
            if (replyId && replyId !== 'null') {
                url += `&comment=${commentId}&reply=${replyId}#reply-${replyId}`;
            } else if (commentId && commentId !== 'null') {
                url += `&comment=${commentId}#comment-${commentId}`;
            }
        } else {
            url = '/notifications';
        }
        window.location.href = url;
    }
}

// ===== THEME SWITCHER =====
const themeMenu = document.getElementById('themeMenu');

function toggleThemeMenu() {
    themeMenu.classList.toggle('open');
}

function setTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem('theme', theme);
    themeMenu.classList.remove('open');
    
    // Update icon based on theme
    const icon = document.getElementById('themeIcon');
    if (theme === 'dark') {
        icon.className = 'fas fa-moon';
    } else if (theme === 'dim') {
        icon.className = 'fas fa-cloud-moon';
    } else {
        icon.className = 'fas fa-sun';
    }
    
    // Update active state in menu
    document.querySelectorAll('.theme-option').forEach(option => {
        option.classList.remove('active');
        if (option.getAttribute('data-theme') === theme) {
            option.classList.add('active');
        }
    });
}

// Load saved theme on page load
window.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('theme') || 'dark';
    setTheme(savedTheme);
});

// Close theme menu when clicking outside
window.addEventListener('click', (e) => {
    if (!e.target.closest('.theme-switcher-container')) {
        themeMenu.classList.remove('open');
    }
    if (!e.target.closest('.notification-container')) {
        dropdown.classList.remove('open');
    }
});
</script>

<style>
/* ===== THEME VARIABLES ===== */
:root[data-theme="dark"] {
    --bg-primary: #0f172a;
    --bg-secondary: rgba(15, 23, 42, 0.8);
    --bg-card: rgba(10, 18, 40, 0.95);
    --text-primary: #e2e8f0;
    --text-secondary: #94a3b8;
    --accent: #3b82f6;
    --accent-hover: #2563eb;
    --border: rgba(59, 130, 246, 0.25);
    --shadow: rgba(2, 6, 23, 0.75);
}

:root[data-theme="dim"] {
    --bg-primary: #1e293b;
    --bg-secondary: rgba(30, 41, 59, 0.9);
    --bg-card: rgba(30, 41, 59, 0.95);
    --text-primary: #f1f5f9;
    --text-secondary: #cbd5e1;
    --accent: #60a5fa;
    --accent-hover: #3b82f6;
    --border: rgba(100, 116, 139, 0.4);
    --shadow: rgba(0, 0, 0, 0.5);
}

:root[data-theme="light"] {
    --bg-primary: #f8fafc;
    --bg-secondary: #ffffff;
    --bg-card: #ffffff;
    --text-primary: #0f172a;
    --text-secondary: #475569;
    --accent: #3b82f6;
    --accent-hover: #2563eb;
    --border: rgba(203, 213, 225, 0.8);
    --shadow: rgba(0, 0, 0, 0.1);
}

html, body {
    background: var(--bg-primary);
    color: var(--text-primary);
    transition: background 0.3s ease, color 0.3s ease;
}

/* Theme Switcher Styles */
.theme-switcher-container {
    position: relative;
}

.theme-btn {
    background: transparent;
    border: none;
    color: var(--text-primary);
    font-size: 1.1rem;
    cursor: pointer;
    padding: 8px;
    border-radius: 50%;
    transition: background 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
}

.theme-btn:hover {
    background: var(--bg-secondary);
}

.theme-menu {
    position: absolute;
    right: 0;
    top: calc(100% + 10px);
    background: var(--bg-card);
    border-radius: 12px;
    border: 1px solid var(--border);
    box-shadow: 0 10px 30px var(--shadow);
    display: none;
    overflow: hidden;
    min-width: 140px;
    z-index: 100;
}

.theme-menu.open {
    display: block;
    animation: slideDown 0.2s ease;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.theme-option {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    cursor: pointer;
    transition: background 0.2s;
    color: var(--text-primary);
    font-weight: 600;
    font-size: 0.9rem;
    position: relative;
}

.theme-option:hover {
    background: var(--bg-secondary);
}

.theme-option.active {
    background: var(--bg-secondary);
    color: var(--accent);
}

.theme-option i:first-child {
    font-size: 1.1rem;
}

.theme-check {
    margin-left: auto;
    font-size: 0.9rem;
    color: var(--accent);
    opacity: 0;
    transition: opacity 0.2s;
}

.theme-option.active .theme-check {
    opacity: 1;
}

.theme-option span {
    flex: 1;
}

.theme-option i {
    width: 20px;
    text-align: center;
    color: var(--accent);
}

/* --- Header styles remain unchanged --- */
.header { position: sticky; top:0; z-index:200; width:100%; display:flex; align-items:center; justify-content:space-between; gap:1rem; height:80px; padding:0 2rem; background:var(--bg-secondary); border-bottom:1px solid var(--border); box-shadow:0 20px 40px var(--shadow); backdrop-filter:blur(14px); box-sizing:border-box; }
.brand { display:flex; align-items:center; gap:0.85rem; }
.brand-logo { width:44px; height:44px; display: flex; align-items: center; justify-content: center; }
.brand-title { font-weight:700; font-size:1.1rem; color:var(--text-primary); letter-spacing: -0.5px; }
.brand-sub { font-size:0.78rem; color:var(--text-secondary); }
.center-controls { flex:1; display:flex; justify-content:center; }
.search { background: var(--bg-card); border-radius:22px; padding:6px 10px; display:flex; align-items:center; width:60%; max-width:520px; border:1px solid var(--border); position:relative; }
.search input { border:none; outline:none; background:transparent; margin-left:8px; width:100%; color:var(--text-primary); }
.search-icon, .clear-icon { cursor:pointer; color:var(--text-secondary); }
.clear-icon { margin-left:8px; color:#f43f5e; }
.nav { display:flex; align-items:center; gap:0.75rem; }
.nav-link { color:var(--text-primary); text-decoration:none; font-weight:600; padding:6px 10px; border-radius:8px; transition:background 0.2s; }
.nav-link:hover { background:var(--bg-secondary); }
.notification-container { position:relative; }
.bell { background:transparent; border:none; color:var(--text-primary); font-size:1.1rem; position:relative; cursor:pointer; }
.badge { position:absolute; top:-8px; right:-8px; background:#f43f5e; color:#fff; border-radius:50%; padding:3px 6px; font-size:11px; box-shadow:0 6px 12px rgba(0,0,0,0.2); }
.notif-dropdown { position:absolute; right:0; top:calc(100% + 10px); width:360px; background:var(--bg-card); color:var(--text-primary); border-radius:12px; border:1px solid var(--border); box-shadow:0 20px 45px var(--shadow); display:none; overflow:hidden; z-index:30; }
.notif-dropdown.open { display:block; }
.notif-header { display:flex; justify-content:space-between; align-items:center; padding:12px 14px; background:var(--bg-secondary); font-weight:700; }
.notif-body { max-height:320px; overflow:auto; }
.notif-item { padding:12px 14px; border-bottom:1px solid var(--border); cursor:pointer; transition:background 0.2s; }
.notif-item:hover { background:var(--bg-secondary); }
.notif-item.unread { background:rgba(59,130,246,0.15); }
.empty { padding:20px; text-align:center; color:var(--text-secondary); }
.profile-link { font-size:1.1rem; color:var(--text-primary); }
.view-all { font-size:0.85rem; color:var(--accent); text-decoration:none; font-weight:600; }
@media (max-width: 900px) {
  .header { flex-wrap:wrap; height:auto; padding:1rem; }
  .center-controls { order:3; width:100%; }
  .search { width:100%; }
}
</style>
