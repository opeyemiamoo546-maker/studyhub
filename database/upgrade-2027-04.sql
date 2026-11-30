CREATE TABLE IF NOT EXISTS school_migration_requests (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 school_name VARCHAR(180) NOT NULL,
 phone VARCHAR(50) NOT NULL,
 email VARCHAR(190) NULL,
 file_path VARCHAR(255) NOT NULL,
 status ENUM('new','contacted','completed','declined') NOT NULL DEFAULT 'new',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_migration_status(status,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
