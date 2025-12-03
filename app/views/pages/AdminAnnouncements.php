<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Announcements</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            color: #667eea;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #667eea;
            color: white;
        }

        .btn-primary:hover {
            background: #5568d3;
        }

        .btn-success {
            background: #48bb78;
            color: white;
        }

        .btn-success:hover {
            background: #38a169;
        }

        .btn-danger {
            background: #f56565;
            color: white;
        }

        .btn-danger:hover {
            background: #e53e3e;
        }

        .btn-secondary {
            background: #718096;
            color: white;
        }

        .btn-secondary:hover {
            background: #4a5568;
        }

        .create-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .create-section h2 {
            color: #667eea;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #4a5568;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
        }

        .announcements-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .announcements-section h2 {
            color: #667eea;
            margin-bottom: 15px;
        }

        .announcement-card {
            background: #f7fafc;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }

        .announcement-card.inactive {
            opacity: 0.6;
            border-left-color: #cbd5e0;
        }

        .announcement-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 10px;
        }

        .announcement-title {
            font-size: 18px;
            font-weight: bold;
            color: #2d3748;
        }

        .announcement-badges {
            display: flex;
            gap: 5px;
        }

        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-info {
            background: #bee3f8;
            color: #2c5282;
        }

        .badge-warning {
            background: #feebc8;
            color: #c05621;
        }

        .badge-danger {
            background: #fed7d7;
            color: #c53030;
        }

        .badge-high {
            background: #fc8181;
            color: white;
        }

        .badge-medium {
            background: #f6ad55;
            color: white;
        }

        .badge-low {
            background: #68d391;
            color: white;
        }

        .announcement-content {
            color: #4a5568;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .announcement-meta {
            font-size: 12px;
            color: #718096;
            margin-bottom: 10px;
        }

        .announcement-actions {
            display: flex;
            gap: 10px;
        }

        .mass-notification-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .mass-notification-section h2 {
            color: #667eea;
            margin-bottom: 15px;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }

        .alert-danger {
            background: #fed7d7;
            color: #742a2a;
            border: 1px solid #fc8181;
        }
    </style>
</head>
<body>
    <?php include 'app/views/components/Header.php'; ?>
    
    <div class="container">
        <div class="header">
            <h1>📢 Announcements & Communications</h1>
            <div class="nav-buttons">
                <a href="<?= site_url('users/user-page') ?>" class="btn btn-secondary">Back to Feed</a>
                <a href="<?= site_url('admin/members') ?>" class="btn btn-secondary">Manage Users</a>
            </div>
        </div>

        <!-- Mass Notification Section -->
        <div class="mass-notification-section">
            <h2>📨 Send Mass Notification</h2>
            <form id="massNotificationForm">
                <div class="form-group">
                    <label>Notification Message</label>
                    <textarea name="message" required placeholder="Enter notification message for all users..."></textarea>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="type">
                        <option value="announcement">Announcement</option>
                        <option value="warning">Warning</option>
                        <option value="info">Info</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Send to All Users</button>
            </form>
        </div>

        <!-- Create Announcement Section -->
        <div class="create-section">
            <h2>✨ Create New Announcement</h2>
            <form id="createAnnouncementForm">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" required placeholder="Enter announcement title">
                </div>
                <div class="form-group">
                    <label>Content</label>
                    <textarea name="content" required placeholder="Enter announcement content..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Type</label>
                        <select name="type">
                            <option value="info">Info</option>
                            <option value="warning">Warning</option>
                            <option value="alert">Alert</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Priority</label>
                        <select name="priority">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Expires In (days)</label>
                        <input type="number" name="expires_days" min="1" placeholder="Leave empty for no expiration">
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Create Announcement</button>
            </form>
        </div>

        <!-- Announcements List -->
        <div class="announcements-section">
            <h2>📋 All Announcements</h2>
            
            <?php if (empty($announcements)): ?>
                <p style="color: #718096; text-align: center; padding: 20px;">No announcements yet.</p>
            <?php else: ?>
                <?php foreach ($announcements as $announcement): ?>
                    <div class="announcement-card <?= $announcement['is_active'] ? '' : 'inactive' ?>">
                        <div class="announcement-header">
                            <div>
                                <div class="announcement-title"><?= htmlspecialchars($announcement['title']) ?></div>
                            </div>
                            <div class="announcement-badges">
                                <span class="badge badge-<?= $announcement['type'] ?>"><?= strtoupper($announcement['type']) ?></span>
                                <span class="badge badge-<?= $announcement['priority'] ?>"><?= strtoupper($announcement['priority']) ?></span>
                                <?php if (!$announcement['is_active']): ?>
                                    <span class="badge" style="background: #cbd5e0; color: #2d3748;">INACTIVE</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="announcement-content">
                            <?= nl2br(htmlspecialchars($announcement['content'])) ?>
                        </div>
                        <div class="announcement-meta">
                            <strong>By:</strong> <?= htmlspecialchars($announcement['admin_username']) ?> | 
                            <strong>Created:</strong> <?= date('M d, Y g:i A', strtotime($announcement['created_at'])) ?>
                            <?php if ($announcement['expires_at']): ?>
                                | <strong>Expires:</strong> <?= date('M d, Y g:i A', strtotime($announcement['expires_at'])) ?>
                            <?php endif; ?>
                        </div>
                        <div class="announcement-actions">
                            <button class="btn <?= $announcement['is_active'] ? 'btn-secondary' : 'btn-success' ?>" 
                                    onclick="toggleAnnouncement(<?= $announcement['id'] ?>, <?= $announcement['is_active'] ? 0 : 1 ?>)">
                                <?= $announcement['is_active'] ? 'Deactivate' : 'Activate' ?>
                            </button>
                            <button class="btn btn-danger" 
                                    onclick="deleteAnnouncement(<?= $announcement['id'] ?>)">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Create Announcement
        document.getElementById('createAnnouncementForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('<?= site_url("admin/announcements/create") ?>', {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    showConfirmModal('Success', result.message, function() {
                        location.reload();
                    }, 'OK', '');
                } else {
                    showConfirmModal('Error', result.message, function() {}, 'OK', '');
                }
            } catch (error) {
                showConfirmModal('Error', 'An error occurred', function() {}, 'OK', '');
            }
        });

        // Toggle Announcement
        async function toggleAnnouncement(announcementId, status) {
            const formData = new FormData();
            formData.append('status', status);
            
            try {
                const response = await fetch(`<?= site_url("admin/announcements/") ?>${announcementId}/toggle`, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    location.reload();
                } else {
                    showConfirmModal('Error', result.message, function() {}, 'OK', '');
                }
            } catch (error) {
                showConfirmModal('Error', 'An error occurred', function() {}, 'OK', '');
            }
        }

        // Delete Announcement
        async function deleteAnnouncement(announcementId) {
            showConfirmModal(
                'Delete Announcement',
                'Are you sure you want to delete this announcement? This action cannot be undone.',
                async function() {
                    try {
                        const response = await fetch(`<?= site_url("admin/announcements/") ?>${announcementId}/delete`, {
                            method: 'POST'
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            showConfirmModal('Success', result.message, function() {
                                location.reload();
                            }, 'OK', '');
                        } else {
                            showConfirmModal('Error', result.message, function() {}, 'OK', '');
                        }
                    } catch (error) {
                        showConfirmModal('Error', 'An error occurred while deleting the announcement', function() {}, 'OK', '');
                    }
                },
                'Delete',
                'Cancel'
            );
        }

        // Send Mass Notification
        document.getElementById('massNotificationForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const form = this;
            showConfirmModal(
                'Send Mass Notification',
                'Send this notification to ALL users?',
                async function() {
                    const formData = new FormData(form);
                    
                    try {
                        const response = await fetch('<?= site_url("admin/send-mass-notification") ?>', {
                            method: 'POST',
                            body: formData
                        });
                        
                        const result = await response.json();
                        
                        if (result.success) {
                            showConfirmModal('Success', result.message, function() {
                                form.reset();
                            }, 'OK', '');
                        } else {
                            showConfirmModal('Error', result.message, function() {}, 'OK', '');
                        }
                    } catch (error) {
                        showConfirmModal('Error', 'An error occurred', function() {}, 'OK', '');
                    }
                },
                'Send',
                'Cancel'
            );
        });
    </script>

    <?php include __DIR__ . '/../components/ConfirmModal.php'; ?>
</body>
</html>
