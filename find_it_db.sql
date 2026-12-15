CREATE DATABASE IF NOT EXISTS find_it_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE find_it_db;

CREATE TABLE users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  college_id VARCHAR(50) NOT NULL UNIQUE,
  department VARCHAR(100) NOT NULL,
  year_name VARCHAR(30) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  icon VARCHAR(40) DEFAULT 'box'
) ENGINE=InnoDB;

CREATE TABLE locations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE items (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  report_id VARCHAR(30) NOT NULL UNIQUE,
  report_type ENUM('lost','found') NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  name VARCHAR(150) NOT NULL,
  colour VARCHAR(60),
  public_description TEXT,
  private_description TEXT,
  lost_or_found_date DATE NOT NULL,
  location_id INT UNSIGNED NULL,
  location_name VARCHAR(150),
  current_location VARCHAR(150),
  current_location_type VARCHAR(40),
  photo VARCHAR(255),
  status VARCHAR(30) NOT NULL DEFAULT 'Active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (location_id) REFERENCES locations(id),
  INDEX idx_report_type_status (report_type, status),
  INDEX idx_name_category (name, category_id)
) ENGINE=InnoDB;

CREATE TABLE claims (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  claim_id VARCHAR(30) NOT NULL UNIQUE,
  item_id INT UNSIGNED NOT NULL,
  claimant_id INT UNSIGNED NOT NULL,
  ownership_description TEXT NOT NULL,
  proof_details TEXT,
  status ENUM('Pending','Accepted','Rejected','Completed') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
  FOREIGN KEY (claimant_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_claim_status (status)
) ENGINE=InnoDB;

CREATE TABLE messages (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  sender_id INT UNSIGNED NOT NULL,
  receiver_id INT UNSIGNED NOT NULL,
  item_id INT UNSIGNED NULL,
  subject VARCHAR(150),
  body TEXT NOT NULL,
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL,
  body TEXT,
  link VARCHAR(255),
  is_read TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_notification (user_id, title, body),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE item_matches (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  lost_item_id INT UNSIGNED NOT NULL,
  found_item_id INT UNSIGNED NOT NULL,
  score TINYINT UNSIGNED NOT NULL DEFAULT 0,
  status VARCHAR(30) NOT NULL DEFAULT 'Possible Match',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY unique_match (lost_item_id, found_item_id),
  FOREIGN KEY (lost_item_id) REFERENCES items(id) ON DELETE CASCADE,
  FOREIGN KEY (found_item_id) REFERENCES items(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE return_records (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  item_id INT UNSIGNED NOT NULL,
  claim_id INT UNSIGNED NULL,
  returned_by INT UNSIGNED NOT NULL,
  returned_to INT UNSIGNED NOT NULL,
  return_location VARCHAR(150),
  return_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  feedback TEXT,
  FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
  FOREIGN KEY (claim_id) REFERENCES claims(id) ON DELETE SET NULL,
  FOREIGN KEY (returned_by) REFERENCES users(id),
  FOREIGN KEY (returned_to) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE admin_activity_logs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  admin_id INT UNSIGNED NOT NULL,
  action VARCHAR(150) NOT NULL,
  details TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO categories (name, icon) VALUES
 ('ID Cards','id-card'),('Wallets','wallet'),('Phones','phone'),('Keys','key'),
 ('Bags','bag'),('Books','book'),('Water Bottles','bottle'),('Electronic Accessories','plug'),
 ('Jewellery','gem'),('Clothing','shirt'),('Other','box');

INSERT INTO locations (name) VALUES
 ('Library'),('Main Block'),('College Canteen'),('Security Office'),('Sports Complex'),
 ('Auditorium'),('Parking Area'),('Lab Block'),('Hostel'),('Other');

INSERT INTO users (full_name, college_id, department, year_name, email, password_hash, role)
VALUES ('System Administrator','ADMIN001','Administration','Staff','admin@findit.local',
'$2y$10$q/.FwF30bPHxa4LYHleCKOehyQoqRQzWiQqjO2VCHC3hUyCLMOdBW','admin');
