-- Online Doctor Appointment System - Modernized Schema & Seed Data
-- Engine: InnoDB | Charset: utf8mb4_unicode_ci

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `doctor` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `doctor`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `doctorspecialize`;
DROP TABLE IF EXISTS `appointment`;
DROP TABLE IF EXISTS `blog`;
DROP TABLE IF EXISTS `doctor`;
DROP TABLE IF EXISTS `blogcategory`;
DROP TABLE IF EXISTS `city`;
DROP TABLE IF EXISTS `hospital`;
DROP TABLE IF EXISTS `specialize`;
DROP TABLE IF EXISTS `patient`;
DROP TABLE IF EXISTS `feedback`;
DROP TABLE IF EXISTS `setting`;
DROP TABLE IF EXISTS `user`;
DROP TABLE IF EXISTS `admin`;

SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- Table: `admin`
-- --------------------------------------------------------
CREATE TABLE `admin` (
  `aid` INT(11) NOT NULL AUTO_INCREMENT,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`aid`),
  UNIQUE KEY `uq_admin_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admin` (`aid`, `email`, `password`) VALUES
(1, 'admin@medcare.local', '$2y$12$.Zse8kf6nvKSn2.L40YxieOnQCTZf.TsaEwe0uLJm8pLoBoXCP9bG');

-- --------------------------------------------------------
-- Table: `city`
-- --------------------------------------------------------
CREATE TABLE `city` (
  `cityid` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  PRIMARY KEY (`cityid`),
  UNIQUE KEY `uq_city_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `city` (`cityid`, `name`) VALUES
(1, 'Lahore'),
(2, 'Karachi'),
(3, 'Islamabad'),
(4, 'Multan'),
(5, 'Faisalabad'),
(6, 'Rawalpindi');

-- --------------------------------------------------------
-- Table: `hospital`
-- --------------------------------------------------------
CREATE TABLE `hospital` (
  `hospitalid` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `logo` VARCHAR(255) NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`hospitalid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `hospital` (`hospitalid`, `name`, `phone`, `address`, `logo`, `status`) VALUES
(1, 'MedCare Central Hospital', '+92 42 3576 1900', '42 Gulberg III, Main Boulevard, Lahore', 'hospital-medcare-central.jpg', 1),
(2, 'Horizon Medical Institute', '+92 51 2804 410', 'Sector F-8 Markaz, Islamabad', 'hospital-horizon-medical.jpg', 1),
(3, 'Crescent Health Complex', '+92 21 3493 8820', 'Clifton Block 4, Karachi', 'hospital-crescent-health.jpg', 1),
(4, 'City Heart & Neuro Center', '+92 61 4512 300', 'Nishtar Road, Multan', 'hospital-medcare-central.jpg', 1);

-- --------------------------------------------------------
-- Table: `specialize`
-- --------------------------------------------------------
CREATE TABLE `specialize` (
  `specializeid` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `description` VARCHAR(1000) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`specializeid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `specialize` (`specializeid`, `name`, `description`, `image`) VALUES
(1, 'Cardiology', 'Comprehensive heart care including ECG diagnostics, hypertension management, and preventive cardiovascular screening.', 'dept-cardiology.jpg'),
(2, 'Neurology', 'Expert diagnosis and treatment for migraines, stroke recovery, epilepsy, and complex nervous system disorders.', 'dept-neurology.jpg'),
(3, 'Orthopedics', 'Specialized care for joint pain, sports injuries, fracture management, and minimally invasive orthopedic rehabilitation.', 'dept-orthopedics.jpg'),
(4, 'Pediatrics', 'Compassionate primary and preventive healthcare for infants, children, and adolescents in a family-friendly setting.', 'dept-pediatrics.jpg'),
(5, 'Dermatology', 'Clinical skin, hair, and nail care covering eczema, acne therapy, allergy testing, and preventive screenings.', 'dept-dermatology.jpg'),
(6, 'Dental Care', 'Modern restorative, cosmetic, and preventive dentistry with digital imaging and pain-free clinical procedures.', 'dept-dental-care.jpg');

-- --------------------------------------------------------
-- Table: `doctor`
-- --------------------------------------------------------
CREATE TABLE `doctor` (
  `doctorid` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `specializeid` INT(11) DEFAULT NULL,
  `hospitalid` INT(11) DEFAULT NULL,
  `cityid` INT(11) DEFAULT NULL,
  `username` VARCHAR(120) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`doctorid`),
  UNIQUE KEY `uq_doctor_email` (`email`),
  KEY `idx_doctor_specialize` (`specializeid`),
  KEY `idx_doctor_hospital` (`hospitalid`),
  KEY `idx_doctor_city` (`cityid`),
  CONSTRAINT `fk_doctor_specialize` FOREIGN KEY (`specializeid`) REFERENCES `specialize` (`specializeid`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_doctor_hospital` FOREIGN KEY (`hospitalid`) REFERENCES `hospital` (`hospitalid`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_doctor_city` FOREIGN KEY (`cityid`) REFERENCES `city` (`cityid`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `doctor` (`doctorid`, `name`, `email`, `image`, `address`, `phone`, `specializeid`, `hospitalid`, `cityid`, `username`, `password`, `status`) VALUES
(1, 'Dr. Sarah Mitchell', 'sarah.mitchell@medcare.local', 'dr-sarah-mitchell.jpg', 'Suite 204, MedCare Central Hospital, Lahore', '+92 300 4128901', 1, 1, 1, 'dr.sarah', '$2y$12$NTUZ8poXUykwIQAVPKh3fuV9k8D0Oazht6qugz3nIZd39YGzwmhV6', 1),
(2, 'Dr. Imran Qureshi', 'imran.qureshi@medcare.local', 'dr-imran-qureshi.jpg', 'Suite 108, Horizon Medical Institute, Islamabad', '+92 321 5541209', 2, 2, 3, 'dr.imran', '$2y$12$NTUZ8poXUykwIQAVPKh3fuV9k8D0Oazht6qugz3nIZd39YGzwmhV6', 1),
(3, 'Dr. Elena Rostova', 'elena.rostova@medcare.local', 'dr-elena-rostova.jpg', 'Wing B, Crescent Health Complex, Karachi', '+92 333 9821440', 4, 3, 2, 'dr.elena', '$2y$12$NTUZ8poXUykwIQAVPKh3fuV9k8D0Oazht6qugz3nIZd39YGzwmhV6', 1),
(4, 'Dr. Tariq Mahmood', 'tariq.mahmood@medcare.local', 'dr-tariq-mahmood.jpg', 'Floor 3, City Heart & Neuro Center, Multan', '+92 301 7743120', 3, 4, 4, 'dr.tariq', '$2y$12$NTUZ8poXUykwIQAVPKh3fuV9k8D0Oazht6qugz3nIZd39YGzwmhV6', 1),
(5, 'Dr. Daniel Brooks', 'daniel.brooks@medcare.local', 'dr-daniel-brooks.jpg', 'Suite 310, MedCare Central Hospital, Lahore', '+92 345 6190822', 6, 1, 1, 'dr.daniel', '$2y$12$NTUZ8poXUykwIQAVPKh3fuV9k8D0Oazht6qugz3nIZd39YGzwmhV6', 1),
(6, 'Dr. Ayesha Siddiqui', 'ayesha.siddiqui@medcare.local', 'dr-ayesha-siddiqui.jpg', 'Suite 115, Horizon Medical Institute, Islamabad', '+92 312 8834510', 5, 2, 3, 'dr.ayesha', '$2y$12$NTUZ8poXUykwIQAVPKh3fuV9k8D0Oazht6qugz3nIZd39YGzwmhV6', 1),
(7, 'Dr. Claire Bennett', 'claire.bennett@medcare.local', 'dr-claire-bennett.jpg', 'Wing A, Crescent Health Complex, Karachi', '+92 302 4491780', 1, 3, 2, 'dr.claire', '$2y$12$NTUZ8poXUykwIQAVPKh3fuV9k8D0Oazht6qugz3nIZd39YGzwmhV6', 1);

-- --------------------------------------------------------
-- Table: `doctorspecialize`
-- --------------------------------------------------------
CREATE TABLE `doctorspecialize` (
  `dspecializeid` INT(11) NOT NULL AUTO_INCREMENT,
  `doctorid` INT(11) NOT NULL,
  `specializeid` INT(11) NOT NULL,
  PRIMARY KEY (`dspecializeid`),
  KEY `idx_ds_doctor` (`doctorid`),
  KEY `idx_ds_specialize` (`specializeid`),
  CONSTRAINT `fk_ds_doctor` FOREIGN KEY (`doctorid`) REFERENCES `doctor` (`doctorid`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ds_specialize` FOREIGN KEY (`specializeid`) REFERENCES `specialize` (`specializeid`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `doctorspecialize` (`dspecializeid`, `doctorid`, `specializeid`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 4),
(4, 4, 3),
(5, 5, 6),
(6, 6, 5),
(7, 7, 1);

-- --------------------------------------------------------
-- Table: `patient`
-- --------------------------------------------------------
CREATE TABLE `patient` (
  `patientid` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) DEFAULT NULL,
  `phone` VARCHAR(40) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  `reason` VARCHAR(255) NOT NULL,
  `username` VARCHAR(120) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `status` TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`patientid`),
  UNIQUE KEY `uq_patient_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `patient` (`patientid`, `name`, `email`, `phone`, `address`, `reason`, `username`, `password`, `status`) VALUES
(1, 'Ali Raza', 'ali.raza@medcare.local', '+92 300 1122334', 'Model Town, Lahore', 'Routine cardiac checkup', 'ali.raza', '$2y$12$ZAveUYzXWt.ZN.NnjTnFG.bxi7FLQEi3M3YHfatsHJnvIKAoHVG9e', 1),
(2, 'Sana Tariq', 'sana.tariq@medcare.local', '+92 321 9988776', 'F-10 Sector, Islamabad', 'Migraine consultation', 'sana.tariq', '$2y$12$ZAveUYzXWt.ZN.NnjTnFG.bxi7FLQEi3M3YHfatsHJnvIKAoHVG9e', 1),
(3, 'Hamza Bilal', 'hamza.bilal@medcare.local', '+92 333 4455667', 'Gulshan-e-Iqbal, Karachi', 'Pediatric vaccination follow-up', 'hamza.bilal', '$2y$12$ZAveUYzXWt.ZN.NnjTnFG.bxi7FLQEi3M3YHfatsHJnvIKAoHVG9e', 1);

-- --------------------------------------------------------
-- Table: `appointment`
-- --------------------------------------------------------
CREATE TABLE `appointment` (
  `appointid` INT(11) NOT NULL AUTO_INCREMENT,
  `doctorid` INT(11) DEFAULT NULL,
  `patientid` INT(11) DEFAULT NULL,
  `patientname` VARCHAR(150) NOT NULL,
  `patientphone` VARCHAR(40) NOT NULL,
  `time` VARCHAR(60) NOT NULL,
  `date` VARCHAR(40) NOT NULL,
  `specializeid` INT(11) DEFAULT NULL,
  `status` VARCHAR(30) NOT NULL DEFAULT 'Pending',
  PRIMARY KEY (`appointid`),
  KEY `idx_appt_doctor` (`doctorid`),
  KEY `idx_appt_patient` (`patientid`),
  KEY `idx_appt_specialize` (`specializeid`),
  CONSTRAINT `fk_appt_doctor` FOREIGN KEY (`doctorid`) REFERENCES `doctor` (`doctorid`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_appt_patient` FOREIGN KEY (`patientid`) REFERENCES `patient` (`patientid`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_appt_specialize` FOREIGN KEY (`specializeid`) REFERENCES `specialize` (`specializeid`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `appointment` (`appointid`, `doctorid`, `patientid`, `patientname`, `patientphone`, `time`, `date`, `specializeid`, `status`) VALUES
(1, 1, 1, 'Ali Raza', '+92 300 1122334', '10:00 AM', '2026-12-13', 1, 'Confirmed'),
(2, 2, 2, 'Sana Tariq', '+92 321 9988776', '11:30 AM', '2026-12-13', 2, 'Pending'),
(3, 3, 3, 'Hamza Bilal', '+92 333 4455667', '02:00 PM', '2026-12-14', 4, 'Confirmed'),
(4, 4, 1, 'Ali Raza', '+92 300 1122334', '04:15 PM', '2026-12-15', 3, 'Pending'),
(5, 5, 2, 'Sana Tariq', '+92 321 9988776', '09:30 AM', '2026-12-16', 6, 'Confirmed'),
(6, 6, 3, 'Hamza Bilal', '+92 333 4455667', '05:00 PM', '2026-12-17', 5, 'Pending');

-- --------------------------------------------------------
-- Table: `blogcategory`
-- --------------------------------------------------------
CREATE TABLE `blogcategory` (
  `blogid` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  PRIMARY KEY (`blogid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `blogcategory` (`blogid`, `name`) VALUES
(1, 'Heart & Wellness'),
(2, 'Digital Healthcare'),
(3, 'Family & Pediatrics');

-- --------------------------------------------------------
-- Table: `blog`
-- --------------------------------------------------------
CREATE TABLE `blog` (
  `bid` INT(11) NOT NULL AUTO_INCREMENT,
  `thumbnail` VARCHAR(255) NOT NULL,
  `date` VARCHAR(40) NOT NULL,
  `title` VARCHAR(250) NOT NULL,
  `author` VARCHAR(150) NOT NULL,
  `shortdescription` VARCHAR(500) NOT NULL,
  `longdescription` TEXT NOT NULL,
  `blogid` INT(11) DEFAULT NULL,
  PRIMARY KEY (`bid`),
  KEY `idx_blog_category` (`blogid`),
  CONSTRAINT `fk_blog_category` FOREIGN KEY (`blogid`) REFERENCES `blogcategory` (`blogid`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `blog` (`bid`, `thumbnail`, `date`, `title`, `author`, `shortdescription`, `longdescription`, `blogid`) VALUES
(1, 'blog-preventive-cardiology.jpg', '2026-12-08', '5 Daily Habits That Protect Your Cardiovascular Health', 'Dr. Sarah Mitchell', 'Simple, evidence-based lifestyle adjustments—from blood pressure tracking to balanced nutrition—can reduce long-term heart risk.', 'Preventive cardiology begins with consistent daily routines. Regular blood pressure monitoring, 30 minutes of moderate aerobic movement, reduced sodium intake, and annual lipid screenings empower patients to catch silent cardiovascular risks early before symptoms ever appear.', 1),
(2, 'blog-digital-telehealth.jpg', '2026-12-10', 'How Online Appointment Scheduling Cuts Clinic Wait Times', 'Dr. Imran Qureshi', 'Digital triage and pre-booked specialist slots allow hospitals to deliver calmer, faster, and more focused patient consultations.', 'Modern clinical scheduling replaces crowded waiting rooms with predictable arrival windows. By matching patients to the right specialist department ahead of time, clinicians review relevant history earlier and dedicate more face-to-face minutes to diagnosis and care planning.', 2),
(3, 'blog-pediatric-wellness.jpg', '2026-12-12', 'Seasonal Immunity Guide for School-Age Children', 'Dr. Elena Rostova', 'Practical pediatric advice on hydration, sleep hygiene, and timely immunization checks as winter temperatures drop.', 'Supporting children through seasonal weather shifts relies on steady sleep schedules, nutrient-rich meals, regular hand hygiene, and staying current with pediatric wellness checkups. Early evaluation of persistent coughs or fevers prevents minor infections from disrupting school routines.', 3);

-- --------------------------------------------------------
-- Table: `feedback`
-- --------------------------------------------------------
CREATE TABLE `feedback` (
  `fid` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `feedback` TEXT NOT NULL,
  `subject` VARCHAR(200) NOT NULL,
  PRIMARY KEY (`fid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `feedback` (`fid`, `name`, `email`, `feedback`, `subject`) VALUES
(1, 'Zainab Farooq', 'zainab.farooq@example.com', 'Booking a cardiology slot with Dr. Sarah Mitchell took less than two minutes and the clinic check-in was seamless.', 'Smooth Appointment Experience'),
(2, 'Omar Khalid', 'omar.khalid@example.com', 'Would love to see weekend dental slots expanded at MedCare Central Hospital.', 'Weekend Dental Hours Inquiry');

-- --------------------------------------------------------
-- Table: `setting`
-- --------------------------------------------------------
CREATE TABLE `setting` (
  `sid` INT(11) NOT NULL AUTO_INCREMENT,
  `phone` VARCHAR(40) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `logo` VARCHAR(255) NOT NULL,
  `name` VARCHAR(150) NOT NULL,
  `facebook` VARCHAR(255) NOT NULL,
  `linkdin` VARCHAR(255) NOT NULL,
  `google` VARCHAR(255) NOT NULL,
  `insta` VARCHAR(255) NOT NULL,
  `address` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`sid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `setting` (`sid`, `phone`, `email`, `logo`, `name`, `facebook`, `linkdin`, `google`, `insta`, `address`) VALUES
(1, '+92 42 3576 1900', 'care@medcareclinic.local', 'medcare-logo.png', 'MedCare Clinic', 'https://facebook.com', 'https://linkedin.com', 'https://medcareclinic.local', 'https://instagram.com', '42 Gulberg III, Main Boulevard, Lahore');

-- --------------------------------------------------------
-- Table: `user`
-- --------------------------------------------------------
CREATE TABLE `user` (
  `userid` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`userid`),
  UNIQUE KEY `uq_user_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `user` (`userid`, `name`, `email`, `password`) VALUES
(1, 'Front Desk Coordinator', 'desk@medcare.local', '$2y$12$uObyfzx5K56u7brn8697Muv5ZYnnkgxbSF1hJkWjpC9NeGXbJjY6u'),
(2, 'Clinic Operations Lead', 'ops@medcare.local', '$2y$12$uObyfzx5K56u7brn8697Muv5ZYnnkgxbSF1hJkWjpC9NeGXbJjY6u');
