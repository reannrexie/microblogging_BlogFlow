<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

// Variables expected: $user, $notifications (array), $unreadCount (int)
// Fallback to session if not provided
$user ??= $_SESSION['logged_in_user'] ?? null;
$unreadCount ??= $_SESSION['unread_count'] ?? 0;
$notifications ??= $_SESSION['notifications'] ?? [];
?>

<?php include_once __DIR__ . '/../components/Header.php'; ?>

<?php
function formatTimeAgo($dateString) {
    if (!$dateString) return '';
    try {
        $date = new DateTime($dateString, new DateTimeZone('Asia/Manila'));
        $now  = new DateTime('now', new DateTimeZone('Asia/Manila'));
        $diff = $now->getTimestamp() - $date->getTimestamp();

        if ($diff < 60) return 'Just now';
        if ($diff < 3600) return floor($diff / 60) . 'm ago';
        if ($diff < 86400) return floor($diff / 3600) . 'h ago';
        if ($diff < 604800) return floor($diff / 86400) . 'd ago';
        return $date->format('M j, Y');
    } catch (Exception $e) {
        return $dateString;
    }
}
?>

<section class="page-shell">
  <div class="page-card notifications-card">
    <div class="notifications-header">
      <div>
        <h1>Notifications</h1>
        <p>Stay in sync with what's happening.</p>
      </div>

      <div style="display: flex; gap: 10px; align-items: center;">
        <?php if ($unreadCount > 0): ?>
        <form action="/notifications/mark_read" method="POST" id="markAllReadForm" style="margin:0;">
          <input type="hidden" name="mark_all" value="1">
          <button type="submit" class="btn-pill mark-all-read">Mark all as read</button>
        </form>
        <?php endif; ?>
        <button type="button" class="btn-pill" onclick="showGuidelinesModal()" style="background: #667eea;">
          <i class="fas fa-book-open"></i> Guidelines
        </button>
      </div>
    </div>

    <div class="notifications-list">
      <?php if (empty($notifications)): ?>
        <div class="no-notifications">No notifications yet.</div>
      <?php else: ?>
        <?php foreach ($notifications as $notif): ?>
        <div class="notification-item <?= ($notif['is_read'] ?? 1) == 0 ? 'unread' : '' ?> <?= in_array($notif['type'], ['admin_post_removed', 'admin_warning', 'admin_suspended']) ? 'admin-action' : '' ?>">
          <?php if ($notif['type'] === 'admin_warning'): ?>
          <div class="notification-content"
               onclick="showGuidelinesModal()">
            <div class="notification-icon admin-icon">
              <i class="fa fa-shield-alt"></i>
            </div>
            <div class="notification-message"><?= htmlspecialchars($notif['message']) ?></div>
            <div class="notification-time"><?= formatTimeAgo($notif['created_at']) ?></div>
          </div>
          <?php else: ?>
          <div class="notification-content"
               onclick="goToNotif(<?= $notif['post_id'] ?? 'null' ?>, <?= $notif['comment_id'] ?? 'null' ?>, <?= $notif['reply_id'] ?? 'null' ?>, <?= $notif['notification_id'] ?? 'null' ?>, '<?= $notif['type'] ?>')">
            <?php if (in_array($notif['type'], ['admin_post_removed', 'admin_suspended'])): ?>
              <div class="notification-icon admin-icon">
                <i class="fa fa-shield-alt"></i>
              </div>
            <?php endif; ?>
            <div class="notification-message"><?= htmlspecialchars($notif['message']) ?></div>
            <div class="notification-time"><?= formatTimeAgo($notif['created_at']) ?></div>
          </div>
          <?php endif; ?>

          <?php if (($notif['is_read'] ?? 1) == 0): ?>
          <button type="button" 
                  class="btn-pill mark-read-btn" 
                  onclick="markAsRead(event, <?= $notif['notification_id'] ?>)">
            Mark as read
          </button>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Guidelines Modal -->
<div id="guidelinesModal" class="guidelines-modal-overlay">
  <div class="guidelines-modal-content">
    <!-- Modal Header -->
    <div class="guidelines-modal-header">
      <button class="guidelines-modal-close" onclick="closeGuidelinesModal()">×</button>
      <h2>📋 Community Guidelines</h2>
      <p>Creating a safe and respectful environment for everyone</p>
    </div>

    <!-- Modal Body -->
    <div class="guidelines-modal-body">
      
      <!-- 1. Respectful Behavior -->
      <div class="guidelines-section">
        <div class="guidelines-section-title">
          <span class="guidelines-section-icon">🚫</span>
          1. Respectful Behavior
        </div>
        <div class="guidelines-section-content">
          <p>We encourage open discussion, but hate speech, harassment, or discrimination will not be tolerated.</p>
          <p style="margin-top: 12px;"><strong>You must NOT post:</strong></p>
          <ul class="guidelines-rule-list">
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Insults or personal attacks</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Bullying or harassment</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Hate speech based on race, ethnicity, gender, religion, sexuality, disability, etc.</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Threats of violence or self-harm</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- 2. No Harmful or Dangerous Content -->
      <div class="guidelines-section">
        <div class="guidelines-section-title">
          <span class="guidelines-section-icon">⚔️</span>
          2. No Harmful or Dangerous Content
        </div>
        <div class="guidelines-section-content">
          <p>For the safety of all users, do not post content that promotes:</p>
          <ul class="guidelines-rule-list">
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Violence or physical harm</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Self-harm or suicide</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Dangerous acts or illegal activities</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Terrorism or extremist ideologies</span>
            </li>
          </ul>
          <div class="guidelines-example-box">
            <div class="guidelines-example-title">⚠️ Important:</div>
            <div class="guidelines-example-text">
              If a user is in danger, notify authorities or seek help immediately.
            </div>
          </div>
        </div>
      </div>

      <!-- 3. Protect Privacy -->
      <div class="guidelines-section">
        <div class="guidelines-section-title">
          <span class="guidelines-section-icon">🔒</span>
          3. Protect Privacy
        </div>
        <div class="guidelines-section-content">
          <p>Respect your own and others' privacy.</p>
          <p style="margin-top: 12px;"><strong>Do NOT share:</strong></p>
          <ul class="guidelines-rule-list">
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Private messages without permission</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Personal information (addresses, contact numbers, IDs, passwords)</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Photos or videos of someone without consent</span>
            </li>
          </ul>
          <div class="guidelines-example-box">
            <div class="guidelines-example-title">ℹ️ Note:</div>
            <div class="guidelines-example-text">
              Admins may remove content that exposes private or sensitive data.
            </div>
          </div>
        </div>
      </div>

      <!-- 4. No Spam or Fake Engagement -->
      <div class="guidelines-section">
        <div class="guidelines-section-title">
          <span class="guidelines-section-icon">🚫</span>
          4. No Spam or Fake Engagement
        </div>
        <div class="guidelines-section-content">
          <p>To keep the feed meaningful:</p>
          <p style="margin-top: 12px;"><strong>Avoid:</strong></p>
          <ul class="guidelines-rule-list">
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Repetitive posts or comments</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Fake likes, accounts, or bots</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Misleading links or clickbait</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Advertising without permission</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- 5. Authentic and Safe Content -->
      <div class="guidelines-section">
        <div class="guidelines-section-title">
          <span class="guidelines-section-icon">✅</span>
          5. Authentic and Safe Content
        </div>
        <div class="guidelines-section-content">
          <p>We encourage genuine interactions. You must not:</p>
          <ul class="guidelines-rule-list">
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Impersonate another person</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Spread false information (fake news)</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Upload misleading or manipulated content intended to deceive</span>
            </li>
            <li>
              <i class="fas fa-times-circle guidelines-rule-icon"></i>
              <span>Post scams, phishing attempts, or malware links</span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Consequences -->
      <div class="guidelines-consequence-box">
        <div class="guidelines-consequence-title">⚖️ Consequences of Violations</div>
        <div class="guidelines-consequence-list">
          Depending on the severity and frequency of violations, actions may include:<br><br>
          <strong>1st Offense:</strong> Warning notification<br>
          <strong>2nd Offense:</strong> Content removal + 7-day restriction<br>
          <strong>3rd Offense:</strong> 30-day suspension<br>
          <strong>Severe Violations:</strong> Immediate permanent ban<br><br>
          <span class="guidelines-highlight">Remember:</span> Our automated system flags potentially harmful content, but all final decisions are reviewed by our moderation team.
        </div>
      </div>

    </div>

    <!-- Modal Footer -->
    <div class="guidelines-modal-footer">
      <button class="guidelines-understand-btn" onclick="closeGuidelinesModal()">
        <i class="fas fa-check-circle"></i> I Understand
      </button>
    </div>
  </div>
</div>

<script>
// Handle notification click
function goToNotif(postId, commentId, replyId, notificationId, type) {
  // Mark as read if needed
  if (notificationId) {
    markAsRead(null, notificationId, false);
  }

  // Navigate to the relevant content
  let url = '/users/user-page';
  
  console.log('Notification type:', type);
  
  // For warnings, go to guidelines page
  if (type === 'admin_warning') {
    console.log('Going to guidelines page');
    window.location.href = '<?= site_url("guidelines") ?>';
    return;
  }
  
  // Special handling for admin actions
  if (type === 'admin_post_removed' || type === 'admin_suspended') {
    // Just stay on notifications page, post is already deleted
    console.log('Admin action - staying on page');
    return;
  }
  
  // For post removal, just go to feed
  if (type === 'admin_post_removed') {
    window.location.href = url;
    return;
  }
  
  if (postId && postId !== 'null') {
    if (type === 'like' || type === 'repost') {
      // For likes and reposts, show all posts and scroll to the specific post
      url += `#post-${postId}`;
    } else {
      // For comments and replies, filter to the specific post
      url += `?post_id=${postId}`;
      if (replyId && replyId !== 'null') {
        url += `&comment=${commentId}&reply=${replyId}#reply-${replyId}`;
      } else if (commentId && commentId !== 'null') {
        url += `&comment=${commentId}#comment-${commentId}`;
      }
    }
  } else {
    // If no post ID, go to notifications page
    url = '/notifications';
  }
  window.location.href = url;
}

// Mark notification as read
function markAsRead(event, notificationId, stopPropagation = true) {
  if (stopPropagation && event) {
    event.stopPropagation();
  }
  
  fetch('/notifications/mark_read', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'notification_id=' + notificationId
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // Update UI
      const notificationItem = event ? event.target.closest('.notification-item') : null;
      if (notificationItem) {
        notificationItem.classList.remove('unread');
        const markReadBtn = notificationItem.querySelector('.mark-read-btn');
        if (markReadBtn) markReadBtn.remove();
        
        // Update unread count in header
        const badge = document.querySelector('.bell .badge');
        if (badge) {
          const count = parseInt(badge.textContent) - 1;
          if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
          } else {
            badge.remove();
          }
        }
      }
    }
  })
  .catch(error => console.error('Error marking notification as read:', error));
}

// Handle mark all as read form submission
document.getElementById('markAllReadForm')?.addEventListener('submit', function(e) {
  e.preventDefault();
  
  fetch('/notifications/mark_read', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
    },
    body: 'mark_all=1'
  })
  .then(response => response.json())
  .then(data => {
    if (data.success) {
      // Update UI
      document.querySelectorAll('.notification-item.unread').forEach(item => {
        item.classList.remove('unread');
        const markReadBtn = item.querySelector('.mark-read-btn');
        if (markReadBtn) markReadBtn.remove();
      });
      
      // Remove all badges
      const badges = document.querySelectorAll('.bell .badge');
      badges.forEach(badge => badge.remove());
      
      // Hide the mark all button
      this.remove();
    }
  })
  .catch(error => console.error('Error marking all notifications as read:', error));
});

// Show guidelines modal
function showGuidelinesModal() {
  console.log('showGuidelinesModal() called');
  const modal = document.getElementById('guidelinesModal');
  console.log('Modal element:', modal);
  if (modal) {
    modal.style.display = 'block';
    document.body.style.overflow = 'hidden'; // Prevent scrolling
    console.log('Modal should now be visible');
  } else {
    console.error('Modal element not found!');
  }
}

// Close guidelines modal
function closeGuidelinesModal() {
  document.getElementById('guidelinesModal').style.display = 'none';
  document.body.style.overflow = 'auto'; // Restore scrolling
}

// Close modal when clicking outside
window.addEventListener('click', function(event) {
  const modal = document.getElementById('guidelinesModal');
  if (event.target === modal) {
    closeGuidelinesModal();
  }
});
</script>

<style>
/* --- Base Font & Background --- */
body {
    font-family: 'Segoe UI', sans-serif;
    background: #0f172a;
    color: #f3f4f6;
    margin:0;
    padding:0;
}

/* Hide notification dropdown on notifications page */
.notif-dropdown {
    display: none !important;
}

/* --- Page Shell --- */
.page-shell {
    padding: 2rem;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}
/* --- Page Shell --- */
.page-shell {
    padding: 2rem;
    min-height: calc(100vh - 60px); /* leave space for header */
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

/* --- Card --- */
.page-card.notifications-card {
    width: 100%;
    max-width: 900px;
    background: rgba(15, 23, 42, 0.85);
    border-radius: 20px;
    padding: 2rem;
    box-shadow: 0 10px 30px rgba(2,6,23,0.5);
    border:1px solid rgba(59,130,246,0.2);
}

/* --- Header --- */
.notifications-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.notifications-header h1 {
    margin:0;
    font-size:2rem;
    font-weight:700;
}

.notifications-header p {
    color: #94a3b8;
    margin-top: 0.35rem;
}

/* --- Buttons --- */
.btn-pill {
    border-radius: 999px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

.mark-all-read {
    background: rgba(59,130,246,0.15);
    border: 1px solid rgba(59,130,246,0.4);
    color: #bfdbfe;
    padding: 0.6rem 1.2rem;
}

.mark-read-btn {
    background: transparent;
    border:1px solid rgba(148,163,184,0.4);
    color:#cbd5f5;
    padding:0.35rem 0.9rem;
    font-size:0.8rem;
}

/* --- Notification List --- */
.notifications-list {
    border: 1px solid rgba(59,130,246,0.2);
    border-radius: 20px;
    overflow: hidden;
}

.notification-item {
    padding:16px 20px;
    display:flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(148,163,184,0.2);
    gap:1rem;
    cursor:pointer;
    background: rgba(10,18,40,0.8);
    transition: background 0.2s;
}

.notification-item:last-child {
    border-bottom: none;
}

.notification-item:hover { background: rgba(59,130,246,0.1); }
.notification-item.unread { background: rgba(59,130,246,0.2); border-left:3px solid #3b82f6; }

/* Admin Action Notifications */
.notification-item.admin-action {
    background: rgba(239, 68, 68, 0.1);
    border-left: 3px solid #ef4444;
}

.notification-item.admin-action.unread {
    background: rgba(239, 68, 68, 0.15);
}

.notification-icon.admin-icon {
    display: inline-block;
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #ef4444, #dc2626);
    border-radius: 50%;
    text-align: center;
    line-height: 32px;
    color: white;
    margin-right: 0.75rem;
    float: left;
}

.notification-content {
    flex: 1;
    cursor: pointer;
}

.notification-message { font-size:1rem; margin-bottom:0.2rem; }
.notification-time { font-size:0.8rem; color:#94a3b8; }
.no-notifications { padding:40px; text-align:center; color:#94a3b8; }

/* Guidelines Modal */
.guidelines-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    z-index: 9999;
    overflow: auto;
    padding: 20px;
}

.guidelines-modal-content {
    position: relative;
    max-width: 800px;
    margin: 40px auto;
    background: white;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    overflow: hidden;
}

.guidelines-modal-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 30px;
    text-align: center;
    position: relative;
}

.guidelines-modal-header h2 {
    font-size: 28px;
    margin-bottom: 8px;
}

.guidelines-modal-header p {
    font-size: 14px;
    opacity: 0.95;
}

.guidelines-modal-close {
    position: absolute;
    top: 15px;
    right: 15px;
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    font-size: 24px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s;
}

.guidelines-modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: rotate(90deg);
}

.guidelines-modal-body {
    max-height: 70vh;
    overflow-y: auto;
    padding: 30px;
}

.guidelines-section {
    margin-bottom: 30px;
}

.guidelines-section-title {
    color: #2d3748;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.guidelines-section-icon {
    font-size: 22px;
}

.guidelines-section-content {
    color: #4a5568;
    line-height: 1.7;
    font-size: 14px;
}

.guidelines-rule-list {
    list-style: none;
    padding-left: 0;
    margin-top: 12px;
}

.guidelines-rule-list li {
    padding: 10px 0;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    gap: 10px;
}

.guidelines-rule-list li:last-child {
    border-bottom: none;
}

.guidelines-rule-icon {
    color: #f56565;
    font-size: 16px;
    flex-shrink: 0;
    margin-top: 2px;
}

.guidelines-example-box {
    background: #f7fafc;
    padding: 12px;
    border-radius: 6px;
    border-left: 3px solid #f6ad55;
    margin-top: 12px;
}

.guidelines-example-title {
    font-weight: bold;
    color: #c05621;
    margin-bottom: 6px;
    font-size: 13px;
}

.guidelines-example-text {
    color: #4a5568;
    font-size: 13px;
    line-height: 1.5;
}

.guidelines-consequence-box {
    background: #fff5f5;
    padding: 18px;
    border-radius: 8px;
    border: 2px solid #fc8181;
    margin-top: 20px;
}

.guidelines-consequence-title {
    color: #c53030;
    font-weight: bold;
    font-size: 16px;
    margin-bottom: 10px;
}

.guidelines-consequence-list {
    color: #742a2a;
    font-size: 13px;
    line-height: 1.7;
}

.guidelines-highlight {
    background: #fef3c7;
    padding: 2px 5px;
    border-radius: 3px;
    font-weight: 600;
}

.guidelines-modal-footer {
    background: #f7fafc;
    padding: 20px 30px;
    text-align: center;
    border-top: 1px solid #e2e8f0;
}

.guidelines-understand-btn {
    background: #667eea;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 8px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.guidelines-understand-btn:hover {
    background: #5568d3;
    transform: translateY(-2px);
}
</style>
