<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flagged Content Review</title>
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
            display: inline-block;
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

        .btn-warning {
            background: #f6ad55;
            color: white;
        }

        .btn-warning:hover {
            background: #ed8936;
        }

        .btn-secondary {
            background: #718096;
            color: white;
        }

        .btn-secondary:hover {
            background: #4a5568;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-value {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
        }

        .stat-label {
            font-size: 14px;
            color: #718096;
            margin-top: 5px;
        }

        .flagged-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .flagged-section h2 {
            color: #667eea;
            margin-bottom: 15px;
        }

        .flag-card {
            background: #f7fafc;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 4px solid #f56565;
        }

        .flag-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 15px;
        }

        .flag-info {
            flex: 1;
        }

        .flag-user {
            font-weight: bold;
            color: #2d3748;
            margin-bottom: 5px;
        }

        .flag-date {
            font-size: 12px;
            color: #718096;
        }

        .flag-badges {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-hate {
            background: #fed7d7;
            color: #c53030;
        }

        .badge-violence {
            background: #feebc8;
            color: #c05621;
        }

        .badge-sexual {
            background: #e9d8fd;
            color: #6b46c1;
        }

        .badge-misinfo {
            background: #bee3f8;
            color: #2c5282;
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

        .post-content {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #e2e8f0;
        }

        .post-text {
            color: #2d3748;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .post-meta {
            font-size: 12px;
            color: #718096;
        }

        .keywords-detected {
            background: #fff5f5;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            border: 1px solid #fc8181;
        }

        .keywords-title {
            font-weight: bold;
            color: #c53030;
            margin-bottom: 5px;
        }

        .keyword-tag {
            display: inline-block;
            background: #feb2b2;
            color: #742a2a;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 12px;
            margin-right: 5px;
            margin-bottom: 5px;
        }

        .flag-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #718096;
        }

        .empty-state i {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <?php include 'app/views/components/Header.php'; ?>
    
    <div class="container">
        <div class="header">
            <h1>🚩 Flagged Content Review</h1>
            <div class="nav-buttons">
                <a href="<?= site_url('users/user-page') ?>" class="btn btn-secondary">Back to Feed</a>
                <a href="<?= site_url('admin/members') ?>" class="btn btn-secondary">Manage Users</a>
                <a href="<?= site_url('admin/filter-keywords') ?>" class="btn btn-primary">Manage Keywords</a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= count($flagged_content) ?></div>
                <div class="stat-label">Pending Review</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= count(array_filter($flagged_content, fn($f) => ($f['severity'] ?? '') === 'high')) ?></div>
                <div class="stat-label">High Severity</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= count(array_unique(array_column($flagged_content, 'flag_type'))) ?></div>
                <div class="stat-label">Categories Detected</div>
            </div>
        </div>

        <!-- Flagged Content List -->
        <div class="flagged-section">
            <h2>⚠️ Content Awaiting Review</h2>
            
            <?php if (empty($flagged_content)): ?>
                <div class="empty-state">
                    <i class="fas fa-check-circle"></i>
                    <h3>All Clear!</h3>
                    <p>No flagged content pending review.</p>
                </div>
            <?php else: ?>
                <?php foreach ($flagged_content as $flag): ?>
                    <div class="flag-card">
                        <div class="flag-header">
                            <div class="flag-info">
                                <div class="flag-user">
                                    <i class="fas fa-user"></i> <?= htmlspecialchars($flag['username']) ?>
                                </div>
                                <div class="flag-date">
                                    Flagged: <?= date('M d, Y g:i A', strtotime($flag['created_at'])) ?>
                                    <?php if ($flag['post_created_at']): ?>
                                        | Posted: <?= date('M d, Y g:i A', strtotime($flag['post_created_at'])) ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="flag-badges">
                                <?php
                                $category_class = [
                                    'hate_speech' => 'badge-hate',
                                    'violence' => 'badge-violence',
                                    'sexual_content' => 'badge-sexual',
                                    'misinformation' => 'badge-misinfo'
                                ];
                                $category_label = [
                                    'hate_speech' => 'Hate Speech',
                                    'violence' => 'Violence',
                                    'sexual_content' => 'Sexual',
                                    'misinformation' => 'Misinfo'
                                ];
                                ?>
                                <span class="badge <?= $category_class[$flag['flag_type'] ?? ''] ?? 'badge-hate' ?>">
                                    <?= $category_label[$flag['flag_type'] ?? ''] ?? ucfirst(str_replace('_', ' ', $flag['flag_type'] ?? 'unknown')) ?>
                                </span>
                                <span class="badge badge-<?= $flag['severity'] ?? 'medium' ?>">
                                    <?= strtoupper($flag['severity'] ?? 'medium') ?>
                                </span>
                            </div>
                        </div>

                        <?php if ($flag['content']): ?>
                            <div class="post-content">
                                <div class="post-text"><?= nl2br(htmlspecialchars($flag['content'])) ?></div>
                                <div class="post-meta">
                                    <i class="fas fa-file-alt"></i> Post ID: <?= $flag['post_id'] ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($flag['matched_keywords']): ?>
                            <div class="keywords-detected">
                                <div class="keywords-title">
                                    <i class="fas fa-exclamation-circle"></i> Detected Keywords:
                                </div>
                                <?php
                                $keywords = json_decode($flag['matched_keywords'], true);
                                if (is_array($keywords)) {
                                    foreach ($keywords as $keyword) {
                                        echo '<span class="keyword-tag">' . htmlspecialchars($keyword) . '</span>';
                                    }
                                }
                                ?>
                            </div>
                        <?php endif; ?>

                        <div class="flag-actions">
                            <button class="btn btn-success" onclick="reviewFlag(<?= $flag['flag_id'] ?>, 'approved')">
                                <i class="fas fa-check"></i> Approve (Safe)
                            </button>
                            <button class="btn btn-warning" onclick="reviewFlag(<?= $flag['flag_id'] ?>, 'warned')">
                                <i class="fas fa-exclamation-triangle"></i> Warn User
                            </button>
                            <button class="btn btn-danger" onclick="reviewFlag(<?= $flag['flag_id'] ?>, 'removed')">
                                <i class="fas fa-trash"></i> Remove Content
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        async function reviewFlag(flagId, action) {
            const actions = {
                'approved': 'approve this content as safe',
                'warned': 'warn the user about this content',
                'removed': 'remove this content'
            };
            
            if (!confirm(`Are you sure you want to ${actions[action]}?`)) {
                return;
            }
            
            const formData = new FormData();
            formData.append('action', action);
            
            try {
                const response = await fetch(`<?= site_url("admin/flagged-content/") ?>${flagId}/review`, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert(result.message);
                    location.reload();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('An error occurred');
            }
        }
    </script>
</body>
</html>
