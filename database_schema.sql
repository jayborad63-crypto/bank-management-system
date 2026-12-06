-- Enable strict mode for better security
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- Create users table
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `is_verified` tinyint(1) DEFAULT 0,
  `verification_token` varchar(100) DEFAULT NULL,
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create login_attempts table
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `attempt_time` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `ip_address` (`ip_address`),
  KEY `attempt_time` (`attempt_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create security_logs table
CREATE TABLE IF NOT EXISTS `security_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `ip_address` (`ip_address`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create user_documents table
CREATE TABLE IF NOT EXISTS `user_documents` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `document_type` enum('aadhaar','pan') NOT NULL,
  `filename` varchar(255) NOT NULL,
  `uploaded_at` datetime NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `is_verified` tinyint(1) DEFAULT 0,
  `verification_notes` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `user_documents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create login_attempts table for brute force protection
CREATE TABLE IF NOT EXISTS `login_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `ip_address` varchar(45) NOT NULL,
  `attempt_time` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ip_address` (`ip_address`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create security_logs table
CREATE TABLE IF NOT EXISTS `security_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `details` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `ip_address` (`ip_address`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add foreign key constraints
ALTER TABLE `user_documents`
  ADD CONSTRAINT `user_documents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

-- Create index on frequently queried fields
CREATE INDEX idx_user_documents_user_type ON user_documents(user_id, document_type);

-- Add security-related stored procedures
DELIMITER //

-- Procedure to log security events
CREATE PROCEDURE `log_security_event`(
    IN p_user_id INT,
    IN p_ip_address VARCHAR(45),
    IN p_action VARCHAR(100),
    IN p_details TEXT
)
BEGIN
    INSERT INTO security_logs (user_id, ip_address, action, details)
    VALUES (p_user_id, p_ip_address, p_action, p_details);
END //

-- Procedure to check login attempts
CREATE PROCEDURE `check_login_attempts`(
    IN p_ip_address VARCHAR(45),
    IN p_max_attempts INT,
    IN p_lockout_minutes INT,
    OUT p_is_locked BOOLEAN
)
BEGIN
    DECLARE attempt_count INT;
    DECLARE last_attempt DATETIME;
    
    -- Count recent failed attempts
    SELECT COUNT(*), MAX(attempt_time) 
    INTO attempt_count, last_attempt
    FROM login_attempts 
    WHERE ip_address = p_ip_address 
    AND attempt_time > DATE_SUB(NOW(), INTERVAL p_lockout_minutes MINUTE);
    
    -- Check if account is locked
    IF attempt_count >= p_max_attempts AND 
       last_attempt > DATE_SUB(NOW(), INTERVAL p_lockout_minutes MINUTE) THEN
        SET p_is_locked = TRUE;
    ELSE
        SET p_is_locked = FALSE;
    END IF;
END //

DELIMITER ;

-- Create event to clean up old login attempts
CREATE EVENT IF NOT EXISTS `cleanup_login_attempts`
ON SCHEDULE EVERY 1 HOUR
DO
    DELETE FROM login_attempts 
    WHERE attempt_time < DATE_SUB(NOW(), INTERVAL 24 HOUR);

-- Create event to clean up old security logs
CREATE EVENT IF NOT EXISTS `cleanup_security_logs`
ON SCHEDULE EVERY 1 DAY
DO
    DELETE FROM security_logs 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);

-- Create a view for admin to view document uploads
CREATE OR REPLACE VIEW `v_document_uploads` AS
SELECT 
    ud.id,
    u.username,
    u.email,
    ud.document_type,
    ud.filename,
    ud.uploaded_at,
    ud.is_verified,
    ud.verification_notes
FROM 
    user_documents ud
JOIN 
    users u ON ud.user_id = u.id
ORDER BY 
    ud.uploaded_at DESC;

-- Add comments for documentation
ALTER TABLE `user_documents` COMMENT 'Stores user-uploaded identity documents like Aadhaar and PAN cards';
ALTER TABLE `login_attempts` COMMENT 'Tracks failed login attempts for brute force protection';
ALTER TABLE `security_logs` COMMENT 'Logs security-related events for auditing purposes';

COMMIT;
