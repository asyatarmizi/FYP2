-- Database Schema for Spam & Phishing Detection System
-- Updated Schema with AI Analysis Support

CREATE DATABASE IF NOT EXISTS `spam-phishing_db`;
USE `spam-phishing_db`;

-- Table to store analysis history
CREATE TABLE IF NOT EXISTS analyses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email_content TEXT NOT NULL,
    sender_email VARCHAR(255) DEFAULT NULL,
    sender_name VARCHAR(255) DEFAULT NULL,
    subject VARCHAR(500) DEFAULT NULL,
    risk_score INT NOT NULL DEFAULT 0,
    classification ENUM('Safe', 'Suspicious', 'Phishing') NOT NULL DEFAULT 'Safe',
    suspicious_keywords TEXT DEFAULT NULL,
    suspicious_urls TEXT DEFAULT NULL,
    analysis_details TEXT DEFAULT NULL,
    ai_powered TINYINT(1) DEFAULT 0 COMMENT '1 if AI analysis was used, 0 for rule-based only',
    ai_summary TEXT DEFAULT NULL COMMENT 'AI-generated analysis summary',
    ai_confidence INT DEFAULT NULL COMMENT 'AI confidence score (0-100)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_classification (classification),
    INDEX idx_risk_score (risk_score),
    INDEX idx_created_at (created_at),
    INDEX idx_ai_powered (ai_powered),
    FULLTEXT idx_email_content (email_content),
    FULLTEXT idx_subject (subject)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table to store suspicious patterns (for future enhancement)
CREATE TABLE IF NOT EXISTS suspicious_patterns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pattern_type ENUM('keyword', 'url_domain', 'sender_pattern') NOT NULL,
    pattern_value VARCHAR(500) NOT NULL,
    severity ENUM('low', 'medium', 'high') DEFAULT 'medium',
    description TEXT DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_pattern (pattern_type, pattern_value),
    INDEX idx_pattern_type (pattern_type),
    INDEX idx_severity (severity),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table to store system settings/configuration
CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_setting_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table to store analysis statistics (for analytics)
CREATE TABLE IF NOT EXISTS analysis_stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date DATE NOT NULL,
    total_analyses INT DEFAULT 0,
    safe_count INT DEFAULT 0,
    suspicious_count INT DEFAULT 0,
    phishing_count INT DEFAULT 0,
    ai_powered_count INT DEFAULT 0,
    avg_risk_score DECIMAL(5,2) DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_date (date),
    INDEX idx_date (date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default suspicious keywords
-- Urgency and Pressure Tactics
INSERT INTO suspicious_patterns (pattern_type, pattern_value, severity, description) VALUES
('keyword', 'urgent action required', 'high', 'Common phishing urgency tactic'),
('keyword', 'click here immediately', 'high', 'Phishing urgency with call-to-action'),
('keyword', 'act now or lose', 'high', 'Urgency and fear tactic'),
('keyword', 'urgent response needed', 'high', 'Urgency indicator'),
('keyword', 'time sensitive', 'high', 'Creates false urgency'),
('keyword', 'expires today', 'high', 'Time pressure scam'),
('keyword', 'limited time only', 'medium', 'Scarcity tactic'),
('keyword', 'last chance', 'high', 'Final deadline pressure'),
('keyword', 'immediate attention required', 'high', 'False urgency'),
('keyword', 'act immediately', 'high', 'Urgent action demand'),

-- Account and Verification Scams
('keyword', 'verify your account', 'high', 'Common account verification phishing'),
('keyword', 'suspended account', 'high', 'Account suspension threat'),
('keyword', 'account verification', 'high', 'Account verification phishing'),
('keyword', 'verify now', 'high', 'Urgent verification request'),
('keyword', 'confirm your identity', 'high', 'Identity verification phishing'),
('keyword', 'account locked', 'high', 'Account lock threat'),
('keyword', 'account disabled', 'high', 'Account disable threat'),
('keyword', 'account closure', 'high', 'Account closure threat'),
('keyword', 'verify your email', 'high', 'Email verification scam'),
('keyword', 'reactivate your account', 'high', 'Account reactivation scam'),

-- Payment and Financial Scams
('keyword', 'update payment information', 'high', 'Payment info phishing'),
('keyword', 'payment failed', 'high', 'Payment failure scam'),
('keyword', 'payment overdue', 'high', 'Payment due scam'),
('keyword', 'update billing', 'high', 'Billing update scam'),
('keyword', 'payment method expired', 'high', 'Payment expiration scam'),
('keyword', 'refund pending', 'medium', 'Refund scam'),
('keyword', 'tax refund', 'medium', 'Tax refund scam'),
('keyword', 'overdue invoice', 'medium', 'Invoice scam'),
('keyword', 'wire transfer', 'high', 'Wire transfer scam'),
('keyword', 'western union', 'high', 'Money transfer scam'),

-- Prize and Lottery Scams
('keyword', 'win a prize', 'high', 'Prize/scam notification'),
('keyword', 'congratulations you won', 'high', 'Prize winner scam'),
('keyword', 'you are a winner', 'high', 'Lottery winner scam'),
('keyword', 'claim your prize', 'high', 'Prize claim scam'),
('keyword', 'lottery winner', 'high', 'Lottery scam'),
('keyword', 'jackpot winner', 'high', 'Jackpot scam'),
('keyword', 'free money', 'high', 'Money scam indicator'),
('keyword', 'cash prize', 'high', 'Cash prize scam'),

-- Classic Scam Patterns
('keyword', 'nigerian prince', 'high', 'Classic scam pattern'),
('keyword', 'inheritance', 'high', 'Inheritance scam'),
('keyword', 'unclaimed funds', 'high', 'Unclaimed money scam'),
('keyword', 'foreign investment', 'high', 'Investment scam'),
('keyword', 'secret investment', 'high', 'Secret investment scam'),

-- Security and Threat Alerts
('keyword', 'unusual activity', 'medium', 'Security alert phishing'),
('keyword', 'security alert', 'medium', 'Security alert phishing'),
('keyword', 'security breach', 'high', 'Security breach scam'),
('keyword', 'unauthorized access', 'high', 'Unauthorized access alert'),
('keyword', 'suspicious login', 'medium', 'Login alert scam'),
('keyword', 'password expired', 'high', 'Password expiration scam'),
('keyword', 'change your password', 'medium', 'Password change request'),

-- Call-to-Action and Links
('keyword', 'click below', 'medium', 'Suspicious call-to-action'),
('keyword', 'click here', 'medium', 'Generic suspicious link'),
('keyword', 'click this link', 'high', 'Direct link request'),
('keyword', 'follow this link', 'medium', 'Link following request'),
('keyword', 'visit this page', 'medium', 'Page visit request'),
('keyword', 'download here', 'medium', 'Download link request'),

-- Social Engineering
('keyword', 'limited time offer', 'medium', 'Urgency/scarcity tactic'),
('keyword', 'exclusive offer', 'medium', 'Exclusive deal scam'),
('keyword', 'special promotion', 'medium', 'Promotion scam'),
('keyword', 'guaranteed returns', 'high', 'Investment guarantee scam'),
('keyword', 'risk-free', 'medium', 'Risk-free claim'),
('keyword', 'no risk', 'medium', 'No risk guarantee');

-- URL Shortening Services and Suspicious Domains
INSERT INTO suspicious_patterns (pattern_type, pattern_value, severity, description) VALUES
('url_domain', 'bit.ly', 'medium', 'URL shortening service'),
('url_domain', 'tinyurl.com', 'medium', 'URL shortening service'),
('url_domain', 'goo.gl', 'medium', 'URL shortening service'),
('url_domain', 't.co', 'medium', 'URL shortening service'),
('url_domain', 'short.link', 'medium', 'URL shortening service'),
('url_domain', 'is.gd', 'medium', 'URL shortening service'),
('url_domain', 'v.gd', 'medium', 'URL shortening service'),
('url_domain', 'ow.ly', 'medium', 'URL shortening service'),
('url_domain', 'buff.ly', 'medium', 'URL shortening service'),
('url_domain', 'rebrand.ly', 'medium', 'URL shortening service'),
('url_domain', 'tiny.cc', 'medium', 'URL shortening service'),
('url_domain', 'clck.ru', 'medium', 'URL shortening service'),
('url_domain', '.tk', 'high', 'Suspicious top-level domain'),
('url_domain', '.ml', 'high', 'Suspicious top-level domain'),
('url_domain', '.ga', 'high', 'Suspicious top-level domain'),
('url_domain', '.cf', 'high', 'Suspicious top-level domain'),
('url_domain', '.gq', 'high', 'Suspicious top-level domain'),
('url_domain', '.xyz', 'medium', 'Less trusted TLD'),
('url_domain', '.top', 'medium', 'Less trusted TLD'),
('url_domain', '.online', 'medium', 'Less trusted TLD');

-- Sender Pattern Indicators
INSERT INTO suspicious_patterns (pattern_type, pattern_value, severity, description) VALUES
('sender_pattern', 'noreply', 'low', 'No-reply sender'),
('sender_pattern', 'no-reply', 'low', 'No-reply sender'),
('sender_pattern', 'donotreply', 'low', 'Do not reply sender'),
('sender_pattern', 'support', 'medium', 'Generic support email'),
('sender_pattern', 'security', 'medium', 'Generic security email'),
('sender_pattern', 'admin', 'medium', 'Generic admin email'),
('sender_pattern', 'service', 'medium', 'Generic service email'),
('sender_pattern', 'notification', 'low', 'Generic notification'),
('sender_pattern', 'alert', 'medium', 'Generic alert email'),
('sender_pattern', 'system', 'medium', 'System-generated email');

-- Insert default system settings
INSERT INTO system_settings (setting_key, setting_value, description) VALUES
('ollama_enabled', '1', 'Enable/disable Ollama AI analysis'),
('ollama_url', 'http://localhost:11434', 'Ollama API URL'),
('ollama_model', 'llama3.2', 'Default Ollama model to use'),
('analysis_retention_days', '90', 'Number of days to keep analysis history'),
('enable_statistics', '1', 'Enable analysis statistics tracking');
