<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filter Keywords Management</title>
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

        .btn-secondary {
            background: #718096;
            color: white;
        }

        .btn-secondary:hover {
            background: #4a5568;
        }

        .add-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .add-section h2 {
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
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 15px;
        }

        .keywords-section {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .keywords-section h2 {
            color: #667eea;
            margin-bottom: 15px;
        }

        .category-group {
            margin-bottom: 30px;
        }

        .category-header {
            background: #f7fafc;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .category-title {
            font-size: 18px;
            font-weight: bold;
            color: #2d3748;
        }

        .keyword-count {
            font-size: 14px;
            color: #718096;
        }

        .keywords-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 10px;
        }

        .keyword-card {
            background: #f7fafc;
            padding: 12px;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-left: 4px solid #667eea;
        }

        .keyword-card.inactive {
            opacity: 0.5;
            border-left-color: #cbd5e0;
        }

        .keyword-info {
            flex: 1;
        }

        .keyword-text {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 3px;
        }

        .keyword-severity {
            font-size: 11px;
            text-transform: uppercase;
            font-weight: bold;
        }

        .severity-low {
            color: #48bb78;
        }

        .severity-medium {
            color: #f6ad55;
        }

        .severity-high {
            color: #f56565;
        }

        .keyword-actions {
            display: flex;
            gap: 5px;
        }

        .icon-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            border-radius: 3px;
            transition: all 0.2s;
        }

        .icon-btn:hover {
            background: #e2e8f0;
        }

        .icon-btn.toggle {
            color: #48bb78;
        }

        .icon-btn.delete {
            color: #f56565;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }

        .stat-label {
            font-size: 14px;
            color: #718096;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <?php include 'app/views/components/Header.php'; ?>
    
    <div class="container">
        <div class="header">
            <h1>🔍 Filter Keywords Management</h1>
            <div class="nav-buttons">
                <a href="<?= site_url('users/user-page') ?>" class="btn btn-secondary">Back to Feed</a>
                <a href="<?= site_url('admin/members') ?>" class="btn btn-secondary">Manage Users</a>
                <a href="<?= site_url('admin/flagged-content') ?>" class="btn btn-primary">View Flagged Content</a>
            </div>
        </div>

        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= count($keywords) ?></div>
                <div class="stat-label">Total Keywords</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= count(array_filter($keywords, fn($k) => $k['is_active'])) ?></div>
                <div class="stat-label">Active</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= count(array_filter($keywords, fn($k) => $k['severity'] === 'high')) ?></div>
                <div class="stat-label">High Severity</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= count(array_unique(array_column($keywords, 'category'))) ?></div>
                <div class="stat-label">Categories</div>
            </div>
        </div>

        <!-- Add Keyword Section -->
        <div class="add-section">
            <h2>➕ Add New Keyword</h2>
            <form id="addKeywordForm">
                <div class="form-row">
                    <div class="form-group">
                        <label>Keyword</label>
                        <input type="text" name="keyword" required placeholder="Enter keyword or phrase">
                    </div>
                    <div class="form-group">
                        <label>Category</label>
                        <select name="category">
                            <option value="hate_speech">Hate Speech</option>
                            <option value="violence">Violence</option>
                            <option value="sexual_content">Sexual Content</option>
                            <option value="misinformation">Misinformation</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Severity</label>
                        <select name="severity">
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-success">Add Keyword</button>
            </form>
        </div>

        <!-- Keywords List -->
        <div class="keywords-section">
            <h2>📝 Keyword List</h2>
            
            <?php
            // Group keywords by category
            $grouped = [];
            foreach ($keywords as $keyword) {
                $category = $keyword['category'];
                if (!isset($grouped[$category])) {
                    $grouped[$category] = [];
                }
                $grouped[$category][] = $keyword;
            }
            ?>

            <?php if (empty($keywords)): ?>
                <p style="color: #718096; text-align: center; padding: 20px;">No keywords configured yet.</p>
            <?php else: ?>
                <?php foreach ($grouped as $category => $items): ?>
                    <div class="category-group">
                        <div class="category-header">
                            <div>
                                <span class="category-title">
                                    <?php
                                    $category_names = [
                                        'hate_speech' => '🚫 Hate Speech',
                                        'violence' => '⚔️ Violence',
                                        'sexual_content' => '🔞 Sexual Content',
                                        'misinformation' => '📰 Misinformation'
                                    ];
                                    echo $category_names[$category] ?? ucfirst(str_replace('_', ' ', $category));
                                    ?>
                                </span>
                            </div>
                            <span class="keyword-count"><?= count($items) ?> keywords</span>
                        </div>
                        <div class="keywords-grid">
                            <?php foreach ($items as $keyword): ?>
                                <div class="keyword-card <?= $keyword['is_active'] ? '' : 'inactive' ?>">
                                    <div class="keyword-info">
                                        <div class="keyword-text"><?= htmlspecialchars($keyword['keyword']) ?></div>
                                        <div class="keyword-severity severity-<?= $keyword['severity'] ?>">
                                            <?= strtoupper($keyword['severity']) ?>
                                        </div>
                                    </div>
                                    <div class="keyword-actions">
                                        <button class="icon-btn toggle" 
                                                onclick="toggleKeyword(<?= $keyword['keyword_id'] ?>, <?= $keyword['is_active'] ? 0 : 1 ?>)"
                                                title="<?= $keyword['is_active'] ? 'Deactivate' : 'Activate' ?>">
                                            <i class="fas fa-<?= $keyword['is_active'] ? 'toggle-on' : 'toggle-off' ?>"></i>
                                        </button>
                                        <button class="icon-btn delete" 
                                                onclick="deleteKeyword(<?= $keyword['keyword_id'] ?>, '<?= htmlspecialchars($keyword['keyword']) ?>')"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Add Keyword
        document.getElementById('addKeywordForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('<?= site_url("admin/filter-keywords/add") ?>', {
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
        });

        // Toggle Keyword
        async function toggleKeyword(keywordId, status) {
            const formData = new FormData();
            formData.append('is_active', status);
            
            try {
                const response = await fetch(`<?= site_url("admin/filter-keywords/") ?>${keywordId}/toggle`, {
                    method: 'POST',
                    body: formData
                });
                
                const result = await response.json();
                
                if (result.success) {
                    location.reload();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                alert('An error occurred');
            }
        }

        // Delete Keyword
        function deleteKeyword(keywordId, keyword) {
            if (!confirm(`Delete keyword "${keyword}"?`)) {
                return;
            }
            
            fetch(`<?= site_url("admin/filter-keywords/") ?>${keywordId}/delete`, {
                method: 'POST'
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    location.reload();
                } else {
                    alert('Error: ' + result.message);
                }
            })
            .catch(() => alert('An error occurred'));
        }
    </script>
</body>
</html>
