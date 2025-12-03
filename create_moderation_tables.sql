-- Add reports table for content moderation
CREATE TABLE IF NOT EXISTS reports (
    report_id INT PRIMARY KEY AUTO_INCREMENT,
    post_id INT NOT NULL,
    reporter_id INT NOT NULL,
    reason VARCHAR(100) NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    admin_action VARCHAR(50) NULL,
    admin_id INT NULL,
    admin_notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    INDEX idx_post_id (post_id),
    INDEX idx_reporter_id (reporter_id),
    INDEX idx_admin_id (admin_id),
    INDEX idx_reports_status (status),
    INDEX idx_reports_created (created_at DESC)
);

-- Add banned hashtags table
CREATE TABLE IF NOT EXISTS banned_hashtags (
    id INT PRIMARY KEY AUTO_INCREMENT,
    hashtag VARCHAR(100) UNIQUE NOT NULL,
    banned_by INT NOT NULL,
    reason TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_banned_by (banned_by)
);
