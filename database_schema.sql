-- ================================================================================
-- CLINIC MANAGEMENT SYSTEM - DATABASE SCHEMA
-- Target Database: MySQL / MariaDB (XAMPP)
-- ================================================================================

-- 1. Departments Table
-- CREATE TABLE IF NOT EXISTS `departments` (
--   `id` INT AUTO_INCREMENT PRIMARY KEY,
--   `name` VARCHAR(100) NOT NULL,
--   `description` TEXT,
--   `status` ENUM('active', 'not_active') DEFAULT 'active',
--   `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
-- ) ;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


-- 2. Users Table (Authentication)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(150) DEFAULT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role_id` INT NOT NULL,
  `status` ENUM('active', 'not_active', 'blocked') DEFAULT 'active',
  `last_login` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ;

CREATE TABLE IF NOT EXISTS `roles` (
  `role_id` INT AUTO_INCREMENT PRIMARY KEY,
  `role_name` VARCHAR(50) NOT NULL
) ;

CREATE Table if NOT EXISTS `user_roles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` int,
  `role_id` int
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`role_id`) REFERENCES `roles`(`role_id`) ON DELETE RESTRICT


) ;

-- 3. Doctors Table
CREATE TABLE IF NOT EXISTS `doctors` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNIQUE,
  -- `department_id` INT,
  `name` VARCHAR(150) NOT NULL,
  `specialty` VARCHAR(100),
  `license_number` VARCHAR(50) UNIQUE,
  `phone` VARCHAR(20),
  `bio` TEXT,
  `image_path` VARCHAR(255),
  `status` ENUM('active', 'not_active') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE RESTRICT
) ;

-- 4. Patients Table
CREATE TABLE IF NOT EXISTS `patients` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNIQUE,
  `name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(20),
  `dob` DATE,
  `gender` ENUM('male', 'female'),
  `address` TEXT,
  `status` ENUM('active', 'not_active') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ;

-- 5. Doctor Schedules (Weekly Templates)
CREATE TABLE IF NOT EXISTS `doctor_schedules` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `doctor_id` INT NOT NULL,
  `day_of_week` ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday') NOT NULL,
  `start_time` TIME NOT NULL,
  `end_time` TIME NOT NULL,
  `slot_duration` INT DEFAULT 30, -- in minutes
  `is_available` TINYINT(1) DEFAULT 1,
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE CASCADE
) ;

-- 6. Appointments Table (Planned)
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `planned_date` DATE NOT NULL,
  `planned_time` TIME NOT NULL,
  `type` VARCHAR(50) NOT NULL DEFAULT 'Consultation', -- e.g., Follow-up, Routine, Emergency
  `reason` TEXT,
  `status` ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
  `rescheduled_from` INT DEFAULT NULL,
  `rescheduled_to` INT DEFAULT NULL,
  `cancellation_reason` TEXT,
  `cancelled_by` INT DEFAULT NULL,
  `cancelled_at` DATETIME DEFAULT NULL,
  `created_by` INT DEFAULT NULL, -- user_id of creator
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`rescheduled_from`) REFERENCES `appointments`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`rescheduled_to`) REFERENCES `appointments`(`id`) ON DELETE SET NULL
) ;

-- 7. Visits Table (Actual Execution)
CREATE TABLE IF NOT EXISTS `visits` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `appointment_id` INT UNIQUE DEFAULT NULL, -- NULL for walk-ins
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `visit_date` DATE NOT NULL,
  `checkin_time` TIME DEFAULT NULL,
  `queue_position` INT DEFAULT NULL,
  `status` ENUM('waiting', 'in_progress', 'holding', 'completed', 'cancelled') DEFAULT 'waiting',
  `type` ENUM('Appointment', 'Walk-in') NOT NULL,
  `priority` INT DEFAULT 0,
 
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`appointment_id`) REFERENCES `appointments`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE RESTRICT
) ;
-- 8. Patient Files (Master Container for each Patient)
CREATE TABLE IF NOT EXISTS `patient_files` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL COMMENT 'The doctor who opened this master file',
  `file_number` VARCHAR(50) UNIQUE NOT NULL COMMENT 'Unique medical record number (MRN)',
  `status` ENUM('active', 'archived', 'transferred') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE RESTRICT
) ;

-- 9. Unified Clinical Records (Internal Notes + External Reports)
CREATE TABLE IF NOT EXISTS `clinical_records` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `record_type` ENUM('encounter_note', 'formal_report') NOT NULL DEFAULT 'formal_report',
  `visit_id` INT NOT NULL COMMENT 'Link to the specific clinic visit',
  `patient_id` INT NOT NULL,
  `patient_file_id` INT NOT NULL COMMENT 'Link to the master patient file',
  `doctor_id` INT NOT NULL,
  `title` VARCHAR(255) DEFAULT NULL COMMENT 'Only for reports (e.g., Surgery Summary)',
  -- Clinical Data (SOAP)
  `subjective` TEXT, -- Patient's reported symptoms
  `objective` TEXT, -- Doctor's observations and vitals
  `assessment` TEXT, -- Diagnosis (ICD codes)
  `plan` TEXT, -- Treatment plan
  
  -- Narrative Content (Mainly for formal reports)
  `content` LONGTEXT COMMENT 'The formal narrative that goes into a printed report',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  FOREIGN KEY (`visit_id`) REFERENCES `visits`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`patient_file_id`) REFERENCES `patient_files`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE RESTRICT
) ;

-- 11. Orders (Lab/Imaging/Pharmacy)
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `visit_id` INT NOT NULL,
  `patient_id` INT NOT NULL,
  `doctor_id` INT NOT NULL,
  `order_type` ENUM('lab', 'imaging', 'pharmacy') NOT NULL,
  `test_name` VARCHAR(255) NOT NULL, -- or medication name
  `priority` ENUM('Routine', 'STAT') DEFAULT 'Routine',
  `indication` TEXT,
  `status` ENUM('pending', 'in_progress', 'resulted', 'reviewed', 'cancelled') DEFAULT 'pending',
  `results_data` TEXT, -- Path to file or raw text result
  `interpretation` TEXT,
  `next_step` TEXT,
  `ordered_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `reviewed_by` INT DEFAULT NULL, -- doctor_id
  FOREIGN KEY (`visit_id`) REFERENCES `visits`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`doctor_id`) REFERENCES `doctors`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`reviewed_by`) REFERENCES `doctors`(`id`) ON DELETE SET NULL
) ;


-- 12. Activity Log (Audit Trail)
CREATE TABLE IF NOT EXISTS `activity_log` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT DEFAULT NULL,
  `action_type` VARCHAR(50) NOT NULL, -- e.g., Login, Update, Create, Delete
  `entity_type` VARCHAR(50), -- e.g., Patient, Appointment, Visit
  `entity_id` INT,
  `description` TEXT,
  `ip_address` VARCHAR(45),
  `user_agent` TEXT,
  `timestamp` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ;



-- 13. Password Resets
CREATE TABLE IF NOT EXISTS `password_resets` (
  `email` VARCHAR(150) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `expires_at` DATETIME NOT NULL,
  `used` TINYINT(1) DEFAULT 0,
  PRIMARY KEY (`email`, `token`)
) ;




-- 14. Clinic Holidays
CREATE TABLE IF NOT EXISTS `clinic_holidays` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `holiday_date` DATE NOT NULL UNIQUE,
  `name` VARCHAR(100) NOT NULL,
  `affects_all_doctors` TINYINT(1) DEFAULT 1,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ;

-- 15. Notifications Queue
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `title` VARCHAR(255),
  `message` TEXT NOT NULL,
  `type` ENUM('Email', 'SMS', 'In-App') NOT NULL,
  `status` ENUM('Pending', 'Sent', 'Failed') DEFAULT 'Pending',
  `attempts` INT DEFAULT 0,
  `error_log` TEXT,
  `scheduled_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `sent_at` DATETIME DEFAULT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ;

-- ================================================================================
-- ACCOUNTING & FINANCIAL MANAGEMENT TABLES (INVOICE-BASED SYSTEM)
-- ================================================================================

-- 16. Payment Methods
-- Stores how money was paid/received
CREATE TABLE IF NOT EXISTS `payment_methods` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL UNIQUE COMMENT 'Cash, Card, Transfer, Wallet, Insurance',
  `bank_num` VARCHAR(50) DEFAULT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ;


-- 17. Service Catalog
-- Defines clinic billable services (consultation, follow-up, ultrasound, etc.)
CREATE TABLE IF NOT EXISTS `service_catalog` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  -- `department_id` INT DEFAULT NULL,
  `name` VARCHAR(150) NOT NULL COMMENT 'Consultation, Follow-up, Ultrasound, Lab Test, etc.',
  `default_price` DECIMAL(10, 2) NOT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  -- FOREIGN KEY (`department_id`) REFERENCES `departments`(`id`) ON DELETE SET NULL,
  INDEX idx_status (`status`)
) ;

-- 18. Invoices
-- One invoice per financial case (usually per visit, but can be independent)
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `invoice_number` VARCHAR(50) UNIQUE NOT NULL,
  `patient_id` INT NOT NULL,
  `payment_method_id` INT DEFAULT NULL COMMENT 'Payment method used for invoice',
  `appointment_id` INT DEFAULT NULL COMMENT 'Null to allow non invoices',
  `payment_refrence` VARCHAR(50) DEFAULT NULL,
  `issued_by` INT NOT NULL COMMENT 'Reception/Admin user who created invoice',
  `issued_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('draft', 'issued', 'partially_paid', 'paid', 'cancelled', 'refunded','edited') DEFAULT 'paid',
  `subtotal` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  `discount_amount` DECIMAL(10, 2) DEFAULT 0.00,
  `total_amount` DECIMAL(10, 2) NOT NULL DEFAULT 0.00,
  `notes` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`appointment_id`) REFERENCES `appointments`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`issued_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods`(`id`) ON DELETE RESTRICT,
  INDEX idx_invoice_number (`invoice_number`),
  INDEX idx_patient_id (`patient_id`),
  INDEX idx_status (`status`),
  INDEX idx_issued_at (`issued_at`)
) ;

-- 19. Invoice Items
-- Line items inside invoice (services, meds, tests, etc.)
CREATE TABLE IF NOT EXISTS `invoice_items` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `invoice_id` INT NOT NULL,
  `service_id` INT DEFAULT NULL COMMENT 'Reference to service_catalog, nullable for custom items',
  `description` VARCHAR(255) NOT NULL,
  `qty` INT NOT NULL DEFAULT 1,
  `unit_price` DECIMAL(10, 2) NOT NULL,
  `line_total` DECIMAL(10, 2) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`service_id`) REFERENCES `service_catalog`(`id`) ON DELETE RESTRICT,
  INDEX idx_invoice_id (`invoice_id`)
) ;

-- 20. Payments
-- Records actual money received (cash in). Supports partial payments.
CREATE TABLE IF NOT EXISTS `payments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `invoice_id` INT NOT NULL,
  `patient_id` INT NOT NULL,
  `amount` DECIMAL(10, 2) NOT NULL,
  `method_id` INT NOT NULL,
  `paid_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `received_by` INT NOT NULL COMMENT 'Reception/Admin who received payment',
  `reference_no` VARCHAR(100) DEFAULT NULL COMMENT 'Transfer slip ID, check number, etc.',
  `notes` TEXT,
  `status` ENUM('completed', 'voided') DEFAULT 'completed',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`invoice_id`) REFERENCES `invoices`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`method_id`) REFERENCES `payment_methods`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`received_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
  INDEX idx_invoice_id (`invoice_id`),
  INDEX idx_patient_id (`patient_id`),
  INDEX idx_paid_at (`paid_at`),
  INDEX idx_status (`status`)
) ;

-- 21. Expenses
-- Records money going out (cash out): rent, supplies, salaries, etc.
CREATE TABLE IF NOT EXISTS `expenses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `category` ENUM('rent', 'supplies', 'salary', 'maintenance', 'utilities', 'other') NOT NULL,
  `amount` DECIMAL(10, 2) NOT NULL,
  `method_id` INT NOT NULL COMMENT 'Cash/Transfer, etc.',
  `paid_to` VARCHAR(255) DEFAULT NULL COMMENT 'Vendor/person name',
  `reason` TEXT NOT NULL,
  `expense_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `recorded_by` INT NOT NULL,
  `reference_no` VARCHAR(100) DEFAULT NULL COMMENT 'Invoice number, receipt number, etc.',
  `status` ENUM('recorded', 'voided') DEFAULT 'recorded',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`method_id`) REFERENCES `payment_methods`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`recorded_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
  INDEX idx_expense_date (`expense_date`),
  INDEX idx_category (`category`),
  INDEX idx_status (`status`)
) ;

-- 22. Cash Ledger
-- Single source of truth for cash in/out movements (journal)
-- Every payment and expense creates a row here
CREATE TABLE IF NOT EXISTS `cash_ledger` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `txn_type` ENUM('in', 'out') NOT NULL,
  `amount` DECIMAL(10, 2) NOT NULL,
  `currency` VARCHAR(10) DEFAULT 'YER',
  `method_id` INT NOT NULL,
  `source_table` ENUM('payments', 'expenses', 'refunds', 'adjustment') NOT NULL,
  `source_id` INT NOT NULL COMMENT 'ID of the record in source_table',
  `patient_id` INT DEFAULT NULL,
  `visit_id` INT DEFAULT NULL,
  `recorded_by` INT NOT NULL,
  `txn_datetime` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `description` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`method_id`) REFERENCES `payment_methods`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`patient_id`) REFERENCES `patients`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`visit_id`) REFERENCES `visits`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`recorded_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
  INDEX idx_txn_datetime (`txn_datetime`),
  INDEX idx_txn_type (`txn_type`),
  INDEX idx_source (`source_table`, `source_id`),
  INDEX idx_patient_id (`patient_id`)
) ;

-- 23. Refunds
-- If patient gets money back (return payment)
CREATE TABLE IF NOT EXISTS `refunds` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `payment_id` INT NOT NULL,
  `amount` DECIMAL(10, 2) NOT NULL,
  `refunded_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `refunded_by` INT NOT NULL,
  `reason` TEXT NOT NULL,
  `status` ENUM('completed', 'voided') DEFAULT 'completed',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`payment_id`) REFERENCES `payments`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`refunded_by`) REFERENCES `users`(`id`) ON DELETE RESTRICT,
  INDEX idx_payment_id (`payment_id`),
  INDEX idx_refunded_at (`refunded_at`)
) ;
