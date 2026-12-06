-- Jahan Paiwand AI consultant — additive migration
-- No existing tables or records are modified.
-- Select the target database in your SQL client before running this migration.

CREATE TABLE IF NOT EXISTS ai_sources (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  url VARCHAR(2048) NOT NULL,
  topic VARCHAR(150) DEFAULT '',
  country VARCHAR(100) DEFAULT '',
  language VARCHAR(10) DEFAULT 'fa',
  is_official TINYINT DEFAULT 0,
  is_active TINYINT DEFAULT 1,
  last_checked_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ai_sources_active_topic (is_active, topic),
  INDEX idx_ai_sources_country (country)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ai_usage (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  session_key VARCHAR(64) NOT NULL,
  ip_hash VARCHAR(64) NOT NULL,
  provider VARCHAR(50) NOT NULL,
  model VARCHAR(150) NOT NULL,
  status VARCHAR(30) NOT NULL,
  input_chars INT DEFAULT 0,
  output_chars INT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ai_usage_session_date (session_key, created_at),
  INDEX idx_ai_usage_ip_date (ip_hash, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS ai_conversations (
  id BIGINT AUTO_INCREMENT PRIMARY KEY,
  session_key VARCHAR(64) NOT NULL,
  role VARCHAR(20) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  expires_at DATETIME NOT NULL,
  INDEX idx_ai_conversations_session_expiry (session_key, expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO settings (setting_key, value_en, value_fa) VALUES
  ('ai_enabled', 'false', 'false'),
  ('ai_provider', 'groq', 'groq'),
  ('ai_model', 'llama-3.3-70b-versatile', 'llama-3.3-70b-versatile'),
  ('ai_daily_limit', '30', '30'),
  ('ai_rate_limit_per_ip', '10', '10'),
  ('ai_max_output_tokens', '700', '700')
ON DUPLICATE KEY UPDATE setting_key=setting_key;
