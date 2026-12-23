CREATE DATABASE IF NOT EXISTS od_request_system
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE od_request_system;

CREATE TABLE IF NOT EXISTS departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  department_name VARCHAR(100) NOT NULL,
  department_code VARCHAR(20) NOT NULL UNIQUE,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','staff','hod','principal') NOT NULL,
  full_name VARCHAR(150) NOT NULL,
  roll_number VARCHAR(50) NULL,
  department_id INT NULL,
  year INT NULL,
  class_section VARCHAR(50) NULL,
  email VARCHAR(150) NULL,
  phone VARCHAR(30) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_users_role (role),
  KEY idx_users_dept (department_id),
  CONSTRAINT fk_users_dept FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS od_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  department_id INT NOT NULL,
  od_title VARCHAR(200) NOT NULL,
  od_description TEXT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  status ENUM('PENDING','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING',
  submitted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  hod_id INT NULL,
  hod_decision ENUM('APPROVED','REJECTED') NULL,
  hod_decision_date DATETIME NULL,
  hod_rejection_reason TEXT NULL,
  principal_id INT NULL,
  principal_decision ENUM('APPROVED','REJECTED') NULL,
  principal_decision_date DATETIME NULL,
  principal_override_reason TEXT NULL,
  is_overridden TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  KEY idx_od_student (student_id),
  KEY idx_od_dept (department_id),
  KEY idx_od_status (status),
  CONSTRAINT fk_od_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_od_dept FOREIGN KEY (department_id) REFERENCES departments(id),
  CONSTRAINT fk_od_hod FOREIGN KEY (hod_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_od_principal FOREIGN KEY (principal_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS od_request_hours (
  id INT AUTO_INCREMENT PRIMARY KEY,
  od_request_id INT NOT NULL,
  od_date DATE NOT NULL,
  hour_number TINYINT NOT NULL,
  KEY idx_hr_od (od_request_id),
  UNIQUE KEY uniq_od_date_hour (od_request_id, od_date, hour_number),
  CONSTRAINT fk_hr_od FOREIGN KEY (od_request_id) REFERENCES od_requests(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  recipient_user_id INT NOT NULL,
  od_request_id INT NULL,
  notification_type VARCHAR(50) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_notif_recipient (recipient_user_id, is_read),
  CONSTRAINT fk_notif_user FOREIGN KEY (recipient_user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_notif_od FOREIGN KEY (od_request_id) REFERENCES od_requests(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS od_decision_history (
  id INT AUTO_INCREMENT PRIMARY KEY,
  od_request_id INT NOT NULL,
  decision_by_user_id INT NOT NULL,
  role VARCHAR(20) NOT NULL,
  previous_status VARCHAR(20) NULL,
  new_status VARCHAR(20) NOT NULL,
  decision_reason TEXT NULL,
  decision_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_hist_od (od_request_id),
  CONSTRAINT fk_hist_od FOREIGN KEY (od_request_id) REFERENCES od_requests(id) ON DELETE CASCADE,
  CONSTRAINT fk_hist_user FOREIGN KEY (decision_by_user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;