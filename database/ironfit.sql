-- IRONFIT Gym Management - CMPS246 Web Programming project.
-- CAUTION: re-import drops the existing IRONFIT tables and resets their data.
CREATE DATABASE IF NOT EXISTS ironfit CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ironfit;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS memberships;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS classes;
DROP TABLE IF EXISTS plans;
DROP TABLE IF EXISTS trainers;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('member','admin') NOT NULL DEFAULT 'member',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(70) NOT NULL UNIQUE,
  description VARCHAR(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB;
CREATE TABLE trainers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  specialty VARCHAR(120) NOT NULL,
  bio TEXT NOT NULL,
  experience_years TINYINT UNSIGNED NOT NULL DEFAULT 1,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;
CREATE TABLE plans (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL UNIQUE,
  monthly_price DECIMAL(8,2) NOT NULL,
  description VARCHAR(240) NOT NULL,
  perks TEXT NOT NULL,
  featured TINYINT(1) NOT NULL DEFAULT 0,
  allows_classes TINYINT(1) NOT NULL DEFAULT 1,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  CONSTRAINT chk_price CHECK(monthly_price >= 0)
) ENGINE=InnoDB;
CREATE TABLE classes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  trainer_id INT NOT NULL,
  title VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  starts_at DATETIME NOT NULL,
  duration_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 60,
  capacity SMALLINT UNSIGNED NOT NULL DEFAULT 12,
  level ENUM('All levels','Beginner','Intermediate','Advanced') NOT NULL DEFAULT 'All levels',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_class_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
  CONSTRAINT fk_class_trainer FOREIGN KEY (trainer_id) REFERENCES trainers(id) ON DELETE RESTRICT,
  CONSTRAINT chk_capacity CHECK(capacity > 0),
  INDEX idx_class_starts (starts_at),
  INDEX idx_class_category (category_id)
) ENGINE=InnoDB;
CREATE TABLE memberships (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  plan_id INT NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE NOT NULL,
  status ENUM('active','cancelled') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_membership_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_membership_plan FOREIGN KEY (plan_id) REFERENCES plans(id) ON DELETE RESTRICT,
  CONSTRAINT chk_membership_dates CHECK(end_date >= start_date),
  INDEX idx_member_user_status (user_id, status, end_date)
) ENGINE=InnoDB;
CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  class_id INT NOT NULL,
  status ENUM('booked','cancelled') NOT NULL DEFAULT 'booked',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_booking (user_id, class_id),
  CONSTRAINT fk_booking_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_booking_class FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE,
  INDEX idx_bookings_class_status (class_id, status)
) ENGINE=InnoDB;
CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  sender_name VARCHAR(100) NOT NULL,
  sender_email VARCHAR(150) NOT NULL,
  subject VARCHAR(160) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_message_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- LOCAL-DEMO TEST ACCOUNTS ONLY. Change before any public hosting.
-- admin@ironfit.test / Admin123!
-- member@ironfit.test / Member123!
INSERT INTO users(full_name,email,password_hash,role) VALUES
('IRONFIT Administrator','admin@ironfit.test','$2y$12$Ow26ASQKnsvNzp9AB8T24.WBYiFe11nKrl5xRwqTCLEs/gxZgCVrW','admin'),
('Alex Morgan','member@ironfit.test','$2y$12$DEGsQ8dRr3uH2DXN1H.7AOTjLVQuGstiClZaNXCuce77zhHnFhhPe','member');
INSERT INTO categories(name,description) VALUES
('Strength','Resistance training, power and lifting'),
('Cardio','Conditioning, endurance and stamina'),
('Boxing','Boxing fundamentals and fitness drills'),
('HIIT','High-intensity interval training'),
('Mobility','Stretching, flexibility and recovery');
INSERT INTO trainers(full_name,specialty,bio,experience_years) VALUES
('Karim Haddad','Strength & conditioning','Karim helps members build confident lifting technique and sustainable strength habits.',7),
('Sarah Mansour','HIIT & functional training','Sarah creates energetic sessions with smart progressions for every fitness level.',5),
('Omar Khalil','Boxing & athletic conditioning','Omar teaches boxing basics, footwork and conditioning with an emphasis on form.',8),
('Lina Darwish','Mobility & recovery','Lina guides mobility, low-impact conditioning and recovery sessions.',6);
INSERT INTO plans(name,monthly_price,description,perks,featured,allows_classes) VALUES
('Basic',35.00,'Everything you need to start strong.','Gym floor access|Locker rooms|Member dashboard|Standard support',0,0),
('Plus',55.00,'For members who love training together.','Everything in Basic|Unlimited group class bookings|Progress dashboard|Priority support',1,1),
('Elite',85.00,'A complete fitness experience.','Everything in Plus|Personal trainer consultation|Fitness assessment|Guest pass (demo benefit)',0,1);
INSERT INTO memberships(user_id,plan_id,start_date,end_date,status) VALUES
(2,2,CURDATE(),DATE_ADD(CURDATE(), INTERVAL 1 MONTH),'active');
-- Class dates are relative to your first import so bookings work during a live demo.
INSERT INTO classes(category_id,trainer_id,title,description,starts_at,duration_minutes,capacity,level) VALUES
(1,1,'Power Hour','Build foundational strength with compound exercises, coaching and technique.',DATE_ADD(CURDATE(), INTERVAL 3 DAY) + INTERVAL 18 HOUR,60,12,'All levels'),
(3,3,'Boxing Fundamentals','Practice punching combinations, footwork and conditioning drills.',DATE_ADD(CURDATE(), INTERVAL 4 DAY) + INTERVAL 17 HOUR,55,15,'Beginner'),
(4,2,'HIIT Burn','A high-energy circuit with short work intervals and built-in rest.',DATE_ADD(CURDATE(), INTERVAL 5 DAY) + INTERVAL 18 HOUR,45,14,'Intermediate'),
(2,2,'Cardio Circuit','A coached session combining steady efforts with short cardio intervals.',DATE_ADD(CURDATE(), INTERVAL 6 DAY) + INTERVAL 9 HOUR,50,16,'All levels'),
(5,4,'Mobility Reset','Improve comfortable movement through slow, controlled stretching routines.',DATE_ADD(CURDATE(), INTERVAL 7 DAY) + INTERVAL 10 HOUR,50,12,'All levels'),
(1,1,'Strength Lab','Progress your squat, hinge, push and pull patterns with expert guidance.',DATE_ADD(CURDATE(), INTERVAL 9 DAY) + INTERVAL 18 HOUR,60,10,'Intermediate');
INSERT INTO bookings(user_id,class_id,status) VALUES (2,1,'booked');
