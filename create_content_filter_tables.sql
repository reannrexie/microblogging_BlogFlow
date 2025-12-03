-- Table for flagged content
CREATE TABLE IF NOT EXISTS flagged_content (
    flag_id INT PRIMARY KEY AUTO_INCREMENT,
    post_id INT NOT NULL,
    user_id INT NOT NULL,
    flag_type VARCHAR(50) NOT NULL COMMENT 'hate_speech, sexual_content, violence, misinformation',
    matched_keywords TEXT NULL COMMENT 'Keywords that triggered the flag',
    status VARCHAR(20) DEFAULT 'pending' COMMENT 'pending, reviewed, dismissed',
    reviewed_by INT NULL,
    reviewed_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_flag_type (flag_type),
    INDEX idx_created (created_at)
);

-- Table for filter keywords
CREATE TABLE IF NOT EXISTS filter_keywords (
    keyword_id INT PRIMARY KEY AUTO_INCREMENT,
    keyword VARCHAR(255) NOT NULL,
    category VARCHAR(50) NOT NULL COMMENT 'hate_speech, sexual_content, violence, misinformation',
    severity VARCHAR(20) DEFAULT 'medium' COMMENT 'low, medium, high',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_active (is_active)
);

-- Insert default filter keywords
INSERT INTO filter_keywords (keyword, category, severity) VALUES
-- Hate Speech
('nigger', 'hate_speech', 'high'),
('faggot', 'hate_speech', 'high'),
('nazi', 'hate_speech', 'medium'),
('hitler', 'hate_speech', 'medium'),
('kill yourself', 'hate_speech', 'high'),
('kys', 'hate_speech', 'high'),

-- Sexual Content
('porn', 'sexual_content', 'medium'),
('nude', 'sexual_content', 'medium'),
('xxx', 'sexual_content', 'high'),
('sex tape', 'sexual_content', 'high'),
('dick pic', 'sexual_content', 'high'),
('pussy', 'sexual_content', 'medium'),

-- Violence
('kill you', 'violence', 'high'),
('murder', 'violence', 'high'),
('bomb threat', 'violence', 'high'),
('shoot up', 'violence', 'high'),
('mass shooting', 'violence', 'high'),
('terrorist', 'violence', 'medium'),

-- Misinformation
('covid hoax', 'misinformation', 'high'),
('fake news', 'misinformation', 'low'),
('conspiracy', 'misinformation', 'low'),
('election fraud', 'misinformation', 'medium');
