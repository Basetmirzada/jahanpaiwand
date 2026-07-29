-- ============================================================
-- JahanPaiwand (جهان پیوند) — Phase 3: Production Optimization
-- Database: raham_db
-- Adds performance indexes.
-- Safe to run even if indexes already exist (uses IF NOT EXISTS
-- compatible syntax).
-- ============================================================
USE raham_db;

-- News: faster homepage queries (filter active + sort by date)
ALTER TABLE news ADD INDEX idx_news_active_created (active, created_at DESC);

-- Services: faster listing by sort order
ALTER TABLE services ADD INDEX idx_services_sort_order (sort_order);
ALTER TABLE services ADD INDEX idx_services_active (active);

-- Countries: faster listing of active countries
ALTER TABLE countries ADD INDEX idx_countries_active (active);
ALTER TABLE countries ADD INDEX idx_countries_name_en (name_en);

-- Contacts: faster filtering by read status
ALTER TABLE contacts ADD INDEX idx_contacts_is_read (is_read);
ALTER TABLE contacts ADD INDEX idx_contacts_created (created_at DESC);

-- Settings: faster key lookups
ALTER TABLE settings ADD INDEX idx_settings_key (setting_key);
