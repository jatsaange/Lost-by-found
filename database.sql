CREATE DATABASE IF NOT EXISTS find_lost_items CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE find_lost_items;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('user','moderator','admin') NOT NULL DEFAULT 'user',
 language VARCHAR(10) NOT NULL DEFAULT 'en',
 font_size ENUM('small','medium','large') NOT NULL DEFAULT 'medium',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 last_login_at DATETIME NULL,
 INDEX(role)
) ENGINE=InnoDB;

CREATE TABLE connection_history (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NULL,
 ip_address VARCHAR(45) NOT NULL,
 user_agent VARCHAR(255) NULL,
 connected_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
 INDEX(user_id, connected_at)
) ENGINE=InnoDB;

CREATE TABLE items (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NULL,
 type ENUM('lost','found') NOT NULL,
 title VARCHAR(120) NOT NULL,
 category VARCHAR(60) NOT NULL,
 description_public VARCHAR(500) NOT NULL,
 secret_detail VARCHAR(255) NULL,
 location_name VARCHAR(180) NOT NULL,
 latitude DECIMAL(10,7) NOT NULL,
 longitude DECIMAL(10,7) NOT NULL,
 image_path VARCHAR(255) NULL,
 status ENUM('pending','published','claimed','closed','rejected') NOT NULL DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
 INDEX(type,status,created_at), INDEX(category), INDEX(latitude,longitude)
) ENGINE=InnoDB;

CREATE TABLE notifications (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NOT NULL,
 item_id BIGINT UNSIGNED NULL,
 title VARCHAR(160) NOT NULL,
 message VARCHAR(500) NOT NULL,
 is_read TINYINT(1) NOT NULL DEFAULT 0,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE SET NULL,
 INDEX(user_id,is_read,created_at)
) ENGINE=InnoDB;

CREATE TABLE reports (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 reporter_id INT UNSIGNED NOT NULL,
 item_id BIGINT UNSIGNED NOT NULL,
 reason VARCHAR(255) NOT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (reporter_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users (name,email,password_hash,role) VALUES
('Administrator','admin@example.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC2x8eHjQ7Kf4rG9m5u2','admin');
