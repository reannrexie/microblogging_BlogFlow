-- Add bio column to users table
-- Run this in phpMyAdmin or MySQL command line

USE mockdata;

ALTER TABLE users 
ADD COLUMN bio TEXT NULL AFTER email;

-- Verify the change
DESCRIBE users;
