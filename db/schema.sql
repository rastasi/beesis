-- BeeSis adatbázis séma (UTF-8)

DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS topics;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS messages;

-- legacy táblák (régi séma)
DROP TABLE IF EXISTS nicks;
DROP TABLE IF EXISTS forums;
DROP TABLE IF EXISTS forums_cat;
DROP TABLE IF EXISTS privats;
DROP TABLE IF EXISTS admins;

CREATE TABLE users (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(120) DEFAULT '',
    signature TEXT,
    avatar VARCHAR(255) DEFAULT '',
    website VARCHAR(255) DEFAULT '',
    last_seen_at INT DEFAULT 0,
    last_seen_label VARCHAR(40) DEFAULT '',
    online TINYINT DEFAULT 0,
    INDEX idx_username (username)
) DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

CREATE TABLE categories (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT
) DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

CREATE TABLE topics (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    description TEXT,
    owner VARCHAR(50) NOT NULL,
    category_id INT NOT NULL,
    last_post_at INT DEFAULT 0,
    INDEX idx_category (category_id)
) DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

CREATE TABLE posts (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    topic_id INT NOT NULL,
    author VARCHAR(50) NOT NULL,
    parent_author VARCHAR(50) DEFAULT '',
    parent_date VARCHAR(40) DEFAULT '',
    content TEXT,
    created_at VARCHAR(40) NOT NULL,
    modified_at VARCHAR(40) DEFAULT '',
    INDEX idx_topic (topic_id)
) DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

CREATE TABLE messages (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    sender VARCHAR(50) NOT NULL,
    recipient VARCHAR(50) NOT NULL,
    sent_at VARCHAR(40) NOT NULL,
    content TEXT,
    read_status TINYINT DEFAULT 0,
    INDEX idx_recipient (recipient)
) DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
