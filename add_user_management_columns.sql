-- Add columns for user management features
ALTER TABLE users 
ADD COLUMN is_verifiedd TINYINT(1) DEFAULT 0 COMMENT 'Blue badge verified status',
ADD COLUMN is_shadow_banned TINYINT(1) DEFAULT 0 COMMENT 'Shadow ban status',
ADD COLUMN ban_type VARCHAR(20) NULL COMMENT 'permanent, temporary, or NULL',
ADD COLUMN ban_expires_at TIMESTAMP NULL COMMENT 'When temporary ban expires',
ADD COLUMN ban_reason TEXT NULL COMMENT 'Reason for ban';
