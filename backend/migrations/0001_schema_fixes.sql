-- Migration: Fix schema mismatches found during integration testing
-- Run this script in MySQL (phpMyAdmin or mysql CLI) while connected to the `graduation_clearance` database.

-- 1) Add `user_id` to `students` if missing
ALTER TABLE students
  ADD COLUMN IF NOT EXISTS user_id INT NULL AFTER student_id;

-- 2) Create `departments` table if missing and insert default departments
CREATE TABLE IF NOT EXISTS departments (
  department_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO departments (name) VALUES
('Library'),
('Finance'),
('Dean'),
('Sports'),
('Hostel');

-- 3) Ensure `clearance_status` has department column (string) or add it
-- If your `clearance_status` table uses `department_id`, adjust accordingly.
ALTER TABLE clearance_status
  ADD COLUMN IF NOT EXISTS department VARCHAR(50) NOT NULL DEFAULT '';

-- 4) Populate missing clearance_status rows for each application × department
INSERT IGNORE INTO clearance_status (application_id, department, cleared, comment)
SELECT ca.application_id, d.name, 'pending', ''
FROM clearance_applications ca
CROSS JOIN departments d
LEFT JOIN clearance_status cs ON cs.application_id = ca.application_id AND cs.department = d.name
WHERE cs.application_id IS NULL;

-- 5) Optional: add foreign key relation from students.user_id to users.user_id
-- Uncomment and run if you want the FK enforced and if `users.user_id` exists.
-- ALTER TABLE students
--   ADD CONSTRAINT fk_students_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL;

-- End of migration
