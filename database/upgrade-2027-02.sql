CREATE TABLE IF NOT EXISTS cbt_practice_sessions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, school_id BIGINT UNSIGNED NOT NULL, student_id BIGINT UNSIGNED NOT NULL,
 started_at DATETIME NOT NULL, submitted_at DATETIME NULL, score DECIMAL(8,2) NULL, total_marks DECIMAL(8,2) NOT NULL DEFAULT 120,
 status ENUM('in_progress','submitted') NOT NULL DEFAULT 'in_progress',
 INDEX idx_practice_student(school_id,student_id,started_at),
 FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,
 FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS cbt_practice_items (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, session_id BIGINT UNSIGNED NOT NULL, subject_id BIGINT UNSIGNED NOT NULL,
 question_id BIGINT UNSIGNED NOT NULL, sort_order SMALLINT UNSIGNED NOT NULL, option_order CHAR(4) NOT NULL DEFAULT 'ABCD',
 UNIQUE KEY uq_practice_question(session_id,question_id), UNIQUE KEY uq_practice_order(session_id,sort_order),
 FOREIGN KEY(session_id) REFERENCES cbt_practice_sessions(id) ON DELETE CASCADE,
 FOREIGN KEY(subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
 FOREIGN KEY(question_id) REFERENCES cbt_questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS cbt_practice_answers (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, session_id BIGINT UNSIGNED NOT NULL, question_id BIGINT UNSIGNED NOT NULL,
 selected_option ENUM('A','B','C','D') NOT NULL, UNIQUE KEY uq_practice_answer(session_id,question_id),
 FOREIGN KEY(session_id) REFERENCES cbt_practice_sessions(id) ON DELETE CASCADE,
 FOREIGN KEY(question_id) REFERENCES cbt_questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS cbt_exam_rooms (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, school_id BIGINT UNSIGNED NOT NULL, class_id BIGINT UNSIGNED NULL,
 subject_id BIGINT UNSIGNED NOT NULL, created_by BIGINT UNSIGNED NOT NULL, title VARCHAR(180) NOT NULL,
 exam_code VARCHAR(16) NOT NULL, duration_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 60,
 question_count SMALLINT UNSIGNED NOT NULL DEFAULT 40, status ENUM('waiting','started','ended') NOT NULL DEFAULT 'waiting',
 started_at DATETIME NULL, ends_at DATETIME NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY uq_exam_code_school(school_id,exam_code), INDEX idx_room_status(school_id,status),
 FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,
 FOREIGN KEY(class_id) REFERENCES classes(id) ON DELETE SET NULL,
 FOREIGN KEY(subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
 FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS cbt_exam_room_questions (
 room_id BIGINT UNSIGNED NOT NULL, question_id BIGINT UNSIGNED NOT NULL, sort_order SMALLINT UNSIGNED NOT NULL,
 PRIMARY KEY(room_id,question_id), UNIQUE KEY uq_room_question_order(room_id,sort_order),
 FOREIGN KEY(room_id) REFERENCES cbt_exam_rooms(id) ON DELETE CASCADE,
 FOREIGN KEY(question_id) REFERENCES cbt_questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS cbt_exam_room_members (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, room_id BIGINT UNSIGNED NOT NULL, school_id BIGINT UNSIGNED NOT NULL,
 student_id BIGINT UNSIGNED NOT NULL, joined_at DATETIME NOT NULL, submitted_at DATETIME NULL,
 score DECIMAL(8,2) NULL, status ENUM('waiting','in_progress','submitted') NOT NULL DEFAULT 'waiting',
 UNIQUE KEY uq_room_student(room_id,student_id), INDEX idx_room_member_status(room_id,status),
 FOREIGN KEY(room_id) REFERENCES cbt_exam_rooms(id) ON DELETE CASCADE,
 FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,
 FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS cbt_exam_room_items (
 member_id BIGINT UNSIGNED NOT NULL, question_id BIGINT UNSIGNED NOT NULL, sort_order SMALLINT UNSIGNED NOT NULL,
 option_order CHAR(4) NOT NULL DEFAULT 'ABCD', PRIMARY KEY(member_id,question_id),
 UNIQUE KEY uq_room_member_order(member_id,sort_order),
 FOREIGN KEY(member_id) REFERENCES cbt_exam_room_members(id) ON DELETE CASCADE,
 FOREIGN KEY(question_id) REFERENCES cbt_questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS cbt_exam_room_answers (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, member_id BIGINT UNSIGNED NOT NULL, question_id BIGINT UNSIGNED NOT NULL,
 selected_option ENUM('A','B','C','D') NOT NULL, UNIQUE KEY uq_room_member_answer(member_id,question_id),
 FOREIGN KEY(member_id) REFERENCES cbt_exam_room_members(id) ON DELETE CASCADE,
 FOREIGN KEY(question_id) REFERENCES cbt_questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
