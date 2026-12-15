-- database/schema.sql — MySQL (utf8mb4), ilmiy_portal bazasi tuzilmasi (§5.3)
-- Import: mysql -u root -p < database/schema.sql  (yoki phpMyAdmin)
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS ilmiy_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ilmiy_portal;
-- Qayta import qilishda toza holat (bog'lanish teskari tartibda)
DROP TABLE IF EXISTS login_attempts;
DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS files;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS versions;
DROP TABLE IF EXISTS articles;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;

-- Foydalanuvchilar (3 rol: admin / editor(muharrir) / author(muallif))
CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('admin','editor','author') NOT NULL DEFAULT 'author',
  phone VARCHAR(30) NULL,
  bio TEXT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ===== Predmet jadvallari (kamida 3 ta talab qilinadi — bizda 4 ta) =====
-- 1) Yo'nalishlar
CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE,
  slug VARCHAR(140) NOT NULL UNIQUE,
  description TEXT NULL,
  icon VARCHAR(20) NOT NULL DEFAULT '📰',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_cat_slug (slug)
) ENGINE=InnoDB;

-- 2) Maqolalar (asosiy jadval)
CREATE TABLE articles (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(280) NOT NULL UNIQUE,
  category_id INT UNSIGNED NOT NULL,
  author_id INT UNSIGNED NOT NULL,
  abstract TEXT NOT NULL,
  keywords VARCHAR(500) NULL,
  body MEDIUMTEXT NOT NULL,
  status ENUM('draft','in_review','revision_needed','accepted','rejected','published','archived') NOT NULL DEFAULT 'draft',
  featured TINYINT(1) NOT NULL DEFAULT 0,
  reading_time INT UNSIGNED NOT NULL DEFAULT 1,
  view_count INT UNSIGNED NOT NULL DEFAULT 0,
  published_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_art_status (status),
  INDEX idx_art_cat (category_id),
  INDEX idx_art_author (author_id),
  INDEX idx_art_title (title),
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
  FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 3) Versiyalar (maqolaning har bir tahriri; raqam takrorlanmaydi)
CREATE TABLE versions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  article_id INT UNSIGNED NOT NULL,
  version_number INT UNSIGNED NOT NULL,
  change_note VARCHAR(500) NOT NULL,
  content_snapshot MEDIUMTEXT NULL,
  created_by INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_article_version (article_id, version_number),
  INDEX idx_ver_article (article_id),
  FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 4) Taqrizlar
CREATE TABLE reviews (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  article_id INT UNSIGNED NOT NULL,
  version_id INT UNSIGNED NULL,
  reviewer_id INT UNSIGNED NOT NULL,
  relevance_score TINYINT UNSIGNED NOT NULL,
  quality_score TINYINT UNSIGNED NOT NULL,
  originality_score TINYINT UNSIGNED NOT NULL,
  decision ENUM('accept','revision','reject') NOT NULL,
  comment TEXT NOT NULL,
  suggestions TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_rev_article (article_id),
  INDEX idx_rev_decision (decision),
  CONSTRAINT chk_scores CHECK (relevance_score BETWEEN 1 AND 5 AND quality_score BETWEEN 1 AND 5 AND originality_score BETWEEN 1 AND 5),
  FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE CASCADE,
  FOREIGN KEY (version_id) REFERENCES versions(id) ON DELETE SET NULL,
  FOREIGN KEY (reviewer_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ===== Yordamchi jadvallar (3 ta predmet jadvali minimumiga kiritilmaydi, §5.3) =====
CREATE TABLE files (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  article_id INT UNSIGNED NULL,
  uploader_id INT UNSIGNED NOT NULL,
  kind ENUM('image','pdf','video') NOT NULL,
  original_name VARCHAR(255) NOT NULL,
  stored_name VARCHAR(255) NOT NULL,
  mime VARCHAR(100) NOT NULL,
  size INT UNSIGNED NOT NULL,
  title VARCHAR(255) NOT NULL,
  description TEXT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_file_article (article_id),
  INDEX idx_file_kind (kind),
  FOREIGN KEY (article_id) REFERENCES articles(id) ON DELETE SET NULL,
  FOREIGN KEY (uploader_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE contact_messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  subject VARCHAR(255) NULL,
  message TEXT NOT NULL,
  mail_status ENUM('sent','failed','logged') NOT NULL DEFAULT 'logged',
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  ip VARCHAR(45) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE login_attempts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL,
  ip VARCHAR(45) NULL,
  success TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_attempts (email, ip, created_at)
) ENGINE=InnoDB;
