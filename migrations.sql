-- POLYSKILLS Database Updates for Enhancements

-- 1. Create Email Verifications Table
CREATE TABLE IF NOT EXISTS `email_verifications` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- 2. Modify Users Table to ensure pending status is respected for verification
-- (Already has status pending and email_verified_at)

-- 3. Trainer Status Tracking
-- Let's add a status to the trainers table to track approval independently of user login status if needed, 
-- or we can just use the user's status. Let's add an explicit approval column to trainers.
ALTER TABLE `trainers` ADD COLUMN `approval_status` ENUM('pending', 'approved', 'rejected', 'suspended') DEFAULT 'pending';

-- 4. Course Chapters (Hierarchical Layer)
CREATE TABLE IF NOT EXISTS `course_chapters` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `module_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT,
  `order_index` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`module_id`) REFERENCES `course_modules`(`id`) ON DELETE CASCADE
);

-- 5. Modify Course Lessons to point to Chapters instead of Modules
-- Since we are migrating an existing system, we add chapter_id and optionally drop module_id later, 
-- but we must disable foreign key checks first.
SET FOREIGN_KEY_CHECKS=0;

-- Drop foreign key constraint for module_id from course_lessons (if it's named automatically, this can be tricky in raw SQL without knowing the exact constraint name, 
-- but we can just add chapter_id and leave module_id as nullable for legacy).
ALTER TABLE `course_lessons` ADD COLUMN `chapter_id` INT NULL AFTER `module_id`;
ALTER TABLE `course_lessons` ADD CONSTRAINT `fk_lesson_chapter` FOREIGN KEY (`chapter_id`) REFERENCES `course_chapters`(`id`) ON DELETE CASCADE;

-- 6. Trainer Approvals/Requests Log
CREATE TABLE IF NOT EXISTS `trainer_activity_logs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `trainer_id` INT NOT NULL,
  `activity_type` VARCHAR(100) NOT NULL,
  `description` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`trainer_id`) REFERENCES `trainers`(`id`) ON DELETE CASCADE
);

SET FOREIGN_KEY_CHECKS=1;
