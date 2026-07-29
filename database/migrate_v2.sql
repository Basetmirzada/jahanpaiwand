-- ============================================================
-- JahanPaiwand Phase 2 — Safe Settings Migration
-- Run this against raham_db to add new settings keys.
-- Uses ON DUPLICATE KEY UPDATE so it never destroys data.
-- ============================================================
USE raham_db;

INSERT INTO settings (setting_key, value_en, value_fa) VALUES
  ('logo_white',        '', ''),
  ('logo_footer',       '', ''),
  ('logo_mobile',       '', ''),
  ('logo_admin',        '', ''),
  ('favicon',           '', ''),
  ('hero_image',        '', ''),
  ('working_hours_wd',  'Mon - Fri: 8:00 AM - 6:00 PM',  'شنبه تا پنجشنبه: ۸ صبح - ۶ عصر'),
  ('working_hours_sat', 'Saturday: 9:00 AM - 1:00 PM',   'جمعه: ۹ صبح - ۱ ظهر'),
  ('footer_tagline',    'Professional immigration and visa consulting for a better future.', 'مشاوره حرفه‌ای مهاجرت و ویزا برای آینده‌ای بهتر.'),
  ('footer_copyright',  'JahanPaiwand Immigration — All rights reserved', 'جهان پیوند مهاجرت — تمام حقوق محفوظ است'),
  ('social_facebook',   '', ''),
  ('social_instagram',  '', ''),
  ('social_twitter',    '', ''),
  ('social_linkedin',   '', ''),
  ('social_whatsapp',   '', ''),
  ('social_telegram',   '', ''),
  ('seo_description',   'Professional immigration and visa consulting services. Study visa, work permit, residency — JahanPaiwand.', 'خدمات حرفه‌ای مشاوره مهاجرت و ویزا. ویزای تحصیلی، مجوز کار، اقامت — جهان پیوند.'),
  ('seo_keywords',      'immigration consulting, visa, Austria, Germany, work permit, residency', 'مشاوره مهاجرت، ویزا، اتریش، آلمان، مجوز کار، اقامت'),
  ('seo_og_image',      '', '')
ON DUPLICATE KEY UPDATE
  value_en = IF(value_en = '', VALUES(value_en), value_en),
  value_fa = IF(value_fa = '', VALUES(value_fa), value_fa);

-- Verify
SELECT setting_key, value_en FROM settings ORDER BY setting_key;
