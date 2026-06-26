-- POLYSKILLS Recruitment Module Migration
-- Adds job vacancy posting and approval system

USE `polyskills_db`;

-- 1. Job Categories Table
CREATE TABLE IF NOT EXISTS `job_categories` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default job categories
INSERT INTO `job_categories` (`name`, `description`) VALUES
('Information Technology', 'Software development, network administration, cybersecurity, and IT support'),
('Healthcare', 'Medical professionals, nursing, pharmacy, and healthcare administration'),
('Finance & Accounting', 'Banking, accounting, financial analysis, and investment'),
('Education', 'Teaching, training, academic research, and educational administration'),
('Engineering', 'Civil, mechanical, electrical, and software engineering'),
('Marketing & Sales', 'Digital marketing, sales, advertising, and public relations'),
('Human Resources', 'Recruitment, employee relations, training, and HR administration'),
('Administration', 'Office management, executive assistance, and administrative support'),
('Customer Service', 'Client support, call center, and customer relations'),
('Manufacturing', 'Production, quality control, and industrial operations'),
('Hospitality & Tourism', 'Hotel management, tourism, and food services'),
('Agriculture', 'Farming, agribusiness, and agricultural technology'),
('Logistics & Supply Chain', 'Transportation, warehousing, and distribution'),
('Legal', 'Law, legal advisory, and compliance'),
('Creative Arts', 'Design, photography, writing, and creative services');

-- 2. Job Vacancies Table
CREATE TABLE IF NOT EXISTS `job_vacancies` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `employer_id` INT NOT NULL,
  `category_id` INT NOT NULL,
  `job_title` VARCHAR(255) NOT NULL,
  `job_description` TEXT NOT NULL,
  `responsibilities` TEXT,
  `qualifications` TEXT,
  `benefits` TEXT,
  `number_of_positions` INT DEFAULT 1,
  `employment_type` ENUM('full_time', 'part_time', 'contract', 'internship', 'temporary') NOT NULL,
  `work_location` VARCHAR(255) NOT NULL,
  `salary` VARCHAR(100),
  `application_deadline` DATE NOT NULL,
  `expected_start_date` DATE,
  `application_method_email` VARCHAR(255),
  `application_method_whatsapp` VARCHAR(20),
  `application_method_website` VARCHAR(255),
  `application_method_office` TEXT,
  `status` ENUM('pending', 'approved', 'rejected', 'modification_requested') DEFAULT 'pending',
  `rejection_reason` TEXT,
  `modification_request` TEXT,
  `posted_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `approved_date` TIMESTAMP NULL,
  `approved_by` INT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`employer_id`) REFERENCES `employers`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`category_id`) REFERENCES `job_categories`(`id`) ON DELETE RESTRICT,
  FOREIGN KEY (`approved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  INDEX `idx_status` (`status`),
  INDEX `idx_employer` (`employer_id`),
  INDEX `idx_category` (`category_id`),
  INDEX `idx_deadline` (`application_deadline`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Required Documents Table
CREATE TABLE IF NOT EXISTS `required_documents` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `vacancy_id` INT NOT NULL,
  `document_type` ENUM('cv', 'national_id', 'degree', 'diploma', 'certificates', 'portfolio', 'recommendation_letter', 'cover_letter', 'passport_photo') NOT NULL,
  `is_required` BOOLEAN DEFAULT TRUE,
  `description` VARCHAR(255),
  FOREIGN KEY (`vacancy_id`) REFERENCES `job_vacancies`(`id`) ON DELETE CASCADE,
  INDEX `idx_vacancy` (`vacancy_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Job Applications Table
CREATE TABLE IF NOT EXISTS `job_applications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `vacancy_id` INT NOT NULL,
  `job_seeker_id` INT NOT NULL,
  `cover_letter` TEXT,
  `expected_salary` VARCHAR(100),
  `availability_date` DATE,
  `status` ENUM('submitted', 'under_review', 'shortlisted', 'interview_scheduled', 'offered', 'rejected', 'withdrawn') DEFAULT 'submitted',
  `employer_notes` TEXT,
  `applied_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`vacancy_id`) REFERENCES `job_vacancies`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`job_seeker_id`) REFERENCES `job_seekers`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_application` (`vacancy_id`, `job_seeker_id`),
  INDEX `idx_status` (`status`),
  INDEX `idx_vacancy` (`vacancy_id`),
  INDEX `idx_job_seeker` (`job_seeker_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Application Documents Table
CREATE TABLE IF NOT EXISTS `application_documents` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `application_id` INT NOT NULL,
  `document_type` ENUM('cv', 'national_id', 'degree', 'diploma', 'certificates', 'portfolio', 'recommendation_letter', 'cover_letter', 'passport_photo', 'other') NOT NULL,
  `file_path` VARCHAR(255) NOT NULL,
  `uploaded_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`application_id`) REFERENCES `job_applications`(`id`) ON DELETE CASCADE,
  INDEX `idx_application` (`application_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Vacancy Status History Table
CREATE TABLE IF NOT EXISTS `vacancy_status_history` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `vacancy_id` INT NOT NULL,
  `old_status` VARCHAR(50),
  `new_status` VARCHAR(50) NOT NULL,
  `changed_by` INT NOT NULL,
  `change_reason` TEXT,
  `changed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`vacancy_id`) REFERENCES `job_vacancies`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`changed_by`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_vacancy` (`vacancy_id`),
  INDEX `idx_changed_at` (`changed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Vacancy Comments Table
CREATE TABLE IF NOT EXISTS `vacancy_comments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `vacancy_id` INT NOT NULL,
  `user_id` INT NOT NULL,
  `comment` TEXT NOT NULL,
  `is_internal` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`vacancy_id`) REFERENCES `job_vacancies`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_vacancy` (`vacancy_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Vacancy Notifications Table
CREATE TABLE IF NOT EXISTS `vacancy_notifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `vacancy_id` INT,
  `notification_type` ENUM('vacancy_submitted', 'vacancy_approved', 'vacancy_rejected', 'modification_requested', 'application_submitted', 'application_received', 'application_reviewed', 'interview_scheduled', 'offer_sent') NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `message` TEXT NOT NULL,
  `is_read` BOOLEAN DEFAULT FALSE,
  `link` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`vacancy_id`) REFERENCES `job_vacancies`(`id`) ON DELETE CASCADE,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_read` (`is_read`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Customer Support Reviews Table (for tracking approval actions)
CREATE TABLE IF NOT EXISTS `customer_support_reviews` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `vacancy_id` INT NOT NULL,
  `support_officer_id` INT NOT NULL,
  `action` ENUM('approved', 'rejected', 'modification_requested') NOT NULL,
  `comments` TEXT,
  `reviewed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`vacancy_id`) REFERENCES `job_vacancies`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`support_officer_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  INDEX `idx_vacancy` (`vacancy_id`),
  INDEX `idx_officer` (`support_officer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
