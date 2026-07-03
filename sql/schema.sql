-- Staff Task Tracker Database Schema

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff') NOT NULL DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    assigned_to INT,
    status ENUM('pending', 'in_progress', 'done') NOT NULL DEFAULT 'pending',
    priority ENUM('low', 'medium', 'high') NOT NULL DEFAULT 'medium',
    due_date DATE,
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_assigned_to (assigned_to),
    INDEX idx_status (status),
    INDEX idx_created_by (created_by),
    INDEX idx_due_date (due_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS task_attachments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (task_id) REFERENCES tasks(id) ON DELETE CASCADE,
    INDEX idx_task_id (task_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed Data --

-- Admin users
INSERT INTO users (name, email, password_hash, role) VALUES
('Admin User', 'admin@example.com', '$2y$10$ZW1haWwiMjAyN3xjNDUzMGIpJ9hyQv5FYhk0DQlxEMjYaEI3rLlmq', 'admin'),
('Super Admin', 'superadmin@example.com', '$2y$10$ZW1haWwiMjAyN3xjNDUzMGIpJ9hyQv5FYhk0DQlxEMjYaEI3rLlmq', 'admin');

-- Staff users
INSERT INTO users (name, email, password_hash, role) VALUES
('John Doe', 'john@example.com', '$2y$10$ZW1haWwiMjAyN3xjNDUzMGIpJ9hyQv5FYhk0DQlxEMjYaEI3rLlmq', 'staff'),
('Jane Smith', 'jane@example.com', '$2y$10$ZW1haWwiMjAyN3xjNDUzMGIpJ9hyQv5FYhk0DQlxEMjYaEI3rLlmq', 'staff'),
('Bob Wilson', 'bob@example.com', '$2y$10$ZW1haWwiMjAyN3xjNDUzMGIpJ9hyQv5FYhk0DQlxEMjYaEI3rLlmq', 'staff'),
('Alice Brown', 'alice@example.com', '$2y$10$ZW1haWwiMjAyN3xjNDUzMGIpJ9hyQv5FYhk0DQlxEMjYaEI3rLlmq', 'staff');

-- Sample tasks
INSERT INTO tasks (title, description, assigned_to, status, priority, due_date, created_by) VALUES
('Fix login bug', 'Users unable to reset password', 3, 'pending', 'high', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 1),
('Design dashboard', 'Create wireframes for admin dashboard', 4, 'in_progress', 'high', DATE_ADD(CURDATE(), INTERVAL 5 DAY), 1),
('Update documentation', 'Add API documentation for v2', 5, 'pending', 'medium', DATE_ADD(CURDATE(), INTERVAL 7 DAY), 1),
('Optimize database queries', 'Slow queries on task listing', 6, 'in_progress', 'high', DATE_ADD(CURDATE(), INTERVAL 3 DAY), 1),
('Client presentation prep', 'Prepare slides for meeting', 3, 'done', 'medium', DATE_ADD(CURDATE(), INTERVAL -1 DAY), 2),
('Code review', 'Review pull requests', 4, 'pending', 'medium', DATE_ADD(CURDATE(), INTERVAL 1 DAY), 2),
('Implement caching', 'Add Redis caching layer', 5, 'pending', 'high', DATE_ADD(CURDATE(), INTERVAL 10 DAY), 1),
('Mobile app testing', 'Test on iOS and Android', 6, 'in_progress', 'low', DATE_ADD(CURDATE(), INTERVAL 4 DAY), 2),
('Write unit tests', 'Coverage for payment module', 3, 'pending', 'medium', DATE_ADD(CURDATE(), INTERVAL 6 DAY), 1),
('Deploy to staging', 'Release version 3.1 to staging', 4, 'pending', 'high', DATE_ADD(CURDATE(), INTERVAL 2 DAY), 1);

-- Note: All seed passwords are "password123" hashed with password_hash()
