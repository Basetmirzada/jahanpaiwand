-- ============================================================
-- JahanPaiwand (جهان پیوند) — Immigration Website Database
-- DB: raham_db | Charset: utf8mb4_unicode_ci
-- ============================================================
CREATE DATABASE IF NOT EXISTS raham_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE raham_db;

CREATE TABLE IF NOT EXISTS admin_users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  username   VARCHAR(100) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS services (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  icon           VARCHAR(100),
  image          VARCHAR(255),
  title_en       VARCHAR(255) NOT NULL,
  title_fa       VARCHAR(255) NOT NULL,
  description_en TEXT,
  description_fa TEXT,
  detail_en      LONGTEXT,
  detail_fa      LONGTEXT,
  sort_order     INT DEFAULT 0,
  active         TINYINT DEFAULT 1,
  created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS news (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  image      VARCHAR(255),
  title_en   VARCHAR(255) NOT NULL,
  title_fa   VARCHAR(255) NOT NULL,
  summary_en TEXT,
  summary_fa TEXT,
  body_en    LONGTEXT,
  body_fa    LONGTEXT,
  category   VARCHAR(100),
  active     TINYINT DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS countries (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  flag             VARCHAR(255),
  image            VARCHAR(255),
  name_en          VARCHAR(100) NOT NULL,
  name_fa          VARCHAR(100) NOT NULL,
  visa_info_en     TEXT,
  visa_info_fa     TEXT,
  requirements_en  TEXT,
  requirements_fa  TEXT,
  active           TINYINT DEFAULT 1,
  created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contacts (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(150),
  email      VARCHAR(150),
  phone      VARCHAR(50),
  country    VARCHAR(100),
  message    TEXT,
  is_read    TINYINT DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  setting_key VARCHAR(100) NOT NULL UNIQUE,
  value_en    TEXT,
  value_fa    TEXT
);

-- ── Default admin: baset / password
DELETE FROM admin_users WHERE username IN ('admin@nova.af','admin@jahanpaiwand.com','admin','baset');
INSERT INTO admin_users (username, password) VALUES
  ('baset', '$2y$10$vpbPDmVyNdmA1DGTmQW0g.8odmAw4qzkpcla2GzM8LiaM6ejtHOBW');

-- ── Sample services
INSERT INTO services (icon,title_en,title_fa,description_en,description_fa) VALUES
('✈️','Study Visa','ویزای تحصیلی','Get your student visa processed fast and professionally.','ویزای تحصیلی خود را سریع و حرفه‌ای دریافت کنید.'),
('🏠','Residency','اقامت','Permanent and temporary residency solutions.','راه‌حل‌های اقامت دائم و موقت.'),
('💼','Work Permit','مجوز کار','Work permit applications for all countries.','درخواست مجوز کار برای تمام کشورها.');

-- ── Sample countries
INSERT INTO countries (name_en,name_fa,visa_info_en,visa_info_fa) VALUES
('Austria','اتریش','Austria offers multiple visa categories including student, work, and family reunification.','اتریش انواع ویزا از جمله تحصیلی، کاری و اجتماع خانواده ارائه می‌دهد.'),
('Germany','آلمان','Germany is a top destination for skilled workers and students.','آلمان یکی از مقاصد برتر برای کارگران ماهر و دانشجویان است.'),
('Turkey','ترکیه','Turkey provides easy access visas and residency programs.','ترکیه ویزاهای آسان و برنامه‌های اقامتی ارائه می‌دهد.'),
('Iran','ایران','Consulting services for Iranians seeking immigration abroad.','خدمات مشاوره برای ایرانیان متقاضی مهاجرت.');

-- ── Sample news
INSERT INTO news (title_en,title_fa,summary_en,summary_fa,body_en,body_fa,category) VALUES
('New Immigration Rules 2026','قوانین جدید مهاجرت ۲۰۲۶','Major changes to immigration policies across Europe.','تغییرات عمده در سیاست‌های مهاجرتی اروپا.','Full details about the new rules...','جزئیات کامل قوانین جدید...','news'),
('Study in Austria Guide','راهنمای تحصیل در اتریش','Everything you need to know about studying in Austria.','همه چیزی که باید درباره تحصیل در اتریش بدانید.','Full guide content...','محتوای راهنمای کامل...','guide');

-- ── Settings (JahanPaiwand branding)
INSERT INTO settings (setting_key,value_en,value_fa) VALUES
-- Branding & Logos
('site_title',        'JahanPaiwand Immigration',       'جهان پیوند مهاجرت'),
('site_logo',         '',                                ''),
('logo_white',        '',                                ''),
('logo_footer',       '',                                ''),
('logo_mobile',       '',                                ''),
('logo_admin',        '',                                ''),
('favicon',           '',                                ''),
-- Hero Section
('hero_title',        'Your Journey Starts Here',        'سفر شما اینجا شروع می‌شود'),
('hero_subtitle',     'Professional immigration consulting for a better future.',
                      'مشاوره حرفه‌ای مهاجرت برای آینده‌ای بهتر.'),
('hero_bg',           '',                                ''),
('hero_image',        '',                                ''),
-- About Section
('about_mission',     'Our mission is to make immigration simple, transparent, and successful for every client.',
                      'ماموریت ما ساده، شفاف و موفق کردن فرآیند مهاجرت برای هر مشتری است.'),
('about_image',       '',                                ''),
-- Contact Information
('contact_email',     'info@jahanpaiwand.com',           'info@jahanpaiwand.com'),
('contact_phone',     '+43 123 456 789',                 '+43 123 456 789'),
('contact_address',   'Vienna, Austria',                 'وین، اتریش'),
('working_hours_wd',  'Mon – Fri: 8:00 AM – 6:00 PM',   'شنبه تا پنجشنبه: ۸ صبح – ۶ عصر'),
('working_hours_sat', 'Saturday: 9:00 AM – 1:00 PM',    'جمعه: ۹ صبح – ۱ ظهر'),
-- Footer
('footer_tagline',    'Professional immigration and visa consulting for a better future.',
                      'مشاوره حرفه‌ای مهاجرت و ویزا برای آینده‌ای بهتر.'),
('footer_copyright',  'JahanPaiwand Immigration — All rights reserved',
                      'جهان پیوند مهاجرت — تمام حقوق محفوظ است'),
-- Social Media
('social_facebook',   '',                                ''),
('social_instagram',  '',                                ''),
('social_twitter',    '',                                ''),
('social_linkedin',   '',                                ''),
('social_whatsapp',   '',                                ''),
('social_telegram',   '',                                ''),
-- SEO
('seo_description',   'Professional immigration and visa consulting services. Study visa, work permit, residency — JahanPaiwand.',
                      'خدمات حرفه‌ای مشاوره مهاجرت و ویزا. ویزای تحصیلی، مجوز کار، اقامت — جهان پیوند.'),
('seo_keywords',      'immigration consulting, visa, Austria, Germany, work permit, residency',
                      'مشاوره مهاجرت، ویزا، اتریش، آلمان، مجوز کار، اقامت'),
('seo_og_image',      '',                                '')
ON DUPLICATE KEY UPDATE value_en=VALUES(value_en), value_fa=VALUES(value_fa);
