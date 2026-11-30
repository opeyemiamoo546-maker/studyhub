-- SchoolPilot multi-tenant schema. Every tenant-owned record carries school_id.
CREATE TABLE schools (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(180) NOT NULL,slug VARCHAR(100) NOT NULL UNIQUE,
 motto VARCHAR(255),email VARCHAR(190),phone VARCHAR(50),address TEXT,logo_path VARCHAR(255),favicon_path VARCHAR(255),
 primary_color CHAR(7) NOT NULL DEFAULT '#1E2640',accent_color CHAR(7) NOT NULL DEFAULT '#DC9750',
 website_title VARCHAR(180),welcome_title VARCHAR(255),welcome_message TEXT,school_type VARCHAR(60) NOT NULL DEFAULT 'Secondary school',
 timezone VARCHAR(80) NOT NULL DEFAULT 'Africa/Lagos',status ENUM('active','suspended','pending') NOT NULL DEFAULT 'active',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE school_domains(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,domain VARCHAR(253) NOT NULL UNIQUE,is_primary TINYINT(1) NOT NULL DEFAULT 0,verified_at DATETIME,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE users(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NULL,full_name VARCHAR(160) NOT NULL,email VARCHAR(190) NOT NULL,password_hash VARCHAR(255) NOT NULL,role ENUM('super_admin','school_admin','vice_principal','teacher','student','parent','accountant','hostel_manager','librarian') NOT NULL,phone VARCHAR(50),status ENUM('active','invited','disabled') NOT NULL DEFAULT 'active',two_factor_enabled TINYINT(1) NOT NULL DEFAULT 0,email_verified_at DATETIME NULL,last_login_at DATETIME,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,UNIQUE KEY uq_user_school_email(school_id,email),INDEX idx_user_email(email),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE school_settings(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,setting_key VARCHAR(100) NOT NULL,setting_value LONGTEXT,UNIQUE KEY uq_school_setting(school_id,setting_key),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE academic_sessions(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,name VARCHAR(30) NOT NULL,starts_on DATE,ends_on DATE,is_current TINYINT(1) NOT NULL DEFAULT 0,UNIQUE KEY uq_session(school_id,name),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE classes(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,name VARCHAR(80) NOT NULL,level_name VARCHAR(50),arm VARCHAR(30),capacity SMALLINT UNSIGNED,class_teacher_id BIGINT UNSIGNED NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,UNIQUE KEY uq_class(school_id,name),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(class_teacher_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE subjects(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,name VARCHAR(120) NOT NULL,code VARCHAR(30),UNIQUE KEY uq_subject(school_id,name),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE students(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,user_id BIGINT UNSIGNED,class_id BIGINT UNSIGNED,admission_no VARCHAR(60) NOT NULL,first_name VARCHAR(80) NOT NULL,last_name VARCHAR(80) NOT NULL,middle_name VARCHAR(80),gender ENUM('female','male','other','unspecified') NOT NULL DEFAULT 'unspecified',date_of_birth DATE,email VARCHAR(190),phone VARCHAR(50),address TEXT,admission_date DATE,status ENUM('active','pending','graduated','withdrawn','suspended') NOT NULL DEFAULT 'active',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,UNIQUE KEY uq_admission(school_id,admission_no),INDEX idx_students(school_id,class_id,last_name),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL,FOREIGN KEY(class_id) REFERENCES classes(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE staff_profiles(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,user_id BIGINT UNSIGNED NOT NULL,staff_no VARCHAR(60) NOT NULL,department VARCHAR(100),job_title VARCHAR(100),employment_date DATE,qualification VARCHAR(180),status ENUM('active','on_leave','resigned') NOT NULL DEFAULT 'active',UNIQUE KEY uq_staff_no(school_id,staff_no),UNIQUE KEY uq_staff_user(school_id,user_id),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE guardians(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,user_id BIGINT UNSIGNED,full_name VARCHAR(160) NOT NULL,email VARCHAR(190),phone VARCHAR(50),address TEXT,relationship VARCHAR(40),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE student_guardians(student_id BIGINT UNSIGNED NOT NULL,guardian_id BIGINT UNSIGNED NOT NULL,is_primary TINYINT(1) NOT NULL DEFAULT 0,PRIMARY KEY(student_id,guardian_id),FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE,FOREIGN KEY(guardian_id) REFERENCES guardians(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE attendance(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,student_id BIGINT UNSIGNED NOT NULL,class_id BIGINT UNSIGNED,attendance_date DATE NOT NULL,status ENUM('present','absent','late','excused') NOT NULL,note VARCHAR(255),marked_by BIGINT UNSIGNED,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,UNIQUE KEY uq_attendance(student_id,attendance_date),INDEX idx_attendance(school_id,attendance_date),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE,FOREIGN KEY(class_id) REFERENCES classes(id) ON DELETE SET NULL,FOREIGN KEY(marked_by) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE assessments(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,class_id BIGINT UNSIGNED,subject_id BIGINT UNSIGNED NOT NULL,title VARCHAR(180) NOT NULL,assessment_type ENUM('ca','exam','quiz','cbt') NOT NULL DEFAULT 'exam',term VARCHAR(40) NOT NULL,session_name VARCHAR(30) NOT NULL,max_score DECIMAL(6,2) NOT NULL DEFAULT 100,exam_date DATE,status ENUM('draft','published','closed') NOT NULL DEFAULT 'draft',created_by BIGINT UNSIGNED,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(class_id) REFERENCES classes(id) ON DELETE SET NULL,FOREIGN KEY(subject_id) REFERENCES subjects(id) ON DELETE CASCADE,FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE assessment_scores(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,assessment_id BIGINT UNSIGNED NOT NULL,student_id BIGINT UNSIGNED NOT NULL,score DECIMAL(6,2) NOT NULL DEFAULT 0,remarks VARCHAR(255),entered_by BIGINT UNSIGNED,UNIQUE KEY uq_assessment_student(assessment_id,student_id),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE,FOREIGN KEY(entered_by) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE assignments(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,class_id BIGINT UNSIGNED,subject_id BIGINT UNSIGNED,teacher_id BIGINT UNSIGNED,title VARCHAR(180) NOT NULL,instructions TEXT,due_at DATETIME,status ENUM('draft','published','closed') NOT NULL DEFAULT 'draft',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(class_id) REFERENCES classes(id) ON DELETE SET NULL,FOREIGN KEY(subject_id) REFERENCES subjects(id) ON DELETE SET NULL,FOREIGN KEY(teacher_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE assignment_submissions(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,assignment_id BIGINT UNSIGNED NOT NULL,student_id BIGINT UNSIGNED NOT NULL,submission_text LONGTEXT,file_path VARCHAR(255),score DECIMAL(6,2),feedback TEXT,submitted_at DATETIME NOT NULL,graded_at DATETIME,UNIQUE KEY uq_submission(assignment_id,student_id),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE announcements(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,title VARCHAR(180) NOT NULL,body TEXT NOT NULL,audience ENUM('all','staff','students','parents') NOT NULL DEFAULT 'all',published_at DATETIME,created_by BIGINT UNSIGNED,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX idx_announce(school_id,published_at),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE invoices(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,student_id BIGINT UNSIGNED NOT NULL,invoice_no VARCHAR(60) NOT NULL,title VARCHAR(180) NOT NULL,amount DECIMAL(12,2) NOT NULL,amount_paid DECIMAL(12,2) NOT NULL DEFAULT 0,due_date DATE,status ENUM('unpaid','partial','paid','cancelled') NOT NULL DEFAULT 'unpaid',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,UNIQUE KEY uq_invoice(school_id,invoice_no),INDEX idx_invoice(school_id,status),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE payments(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,invoice_id BIGINT UNSIGNED NOT NULL,reference VARCHAR(120) NOT NULL,amount DECIMAL(12,2) NOT NULL,method VARCHAR(40) NOT NULL DEFAULT 'manual',status ENUM('pending','successful','failed','reversed') NOT NULL DEFAULT 'pending',paid_at DATETIME,recorded_by BIGINT UNSIGNED,UNIQUE KEY uq_payment_ref(school_id,reference),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(invoice_id) REFERENCES invoices(id) ON DELETE CASCADE,FOREIGN KEY(recorded_by) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE audit_logs(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED,user_id BIGINT UNSIGNED,action VARCHAR(100) NOT NULL,entity_type VARCHAR(80),entity_id BIGINT UNSIGNED,ip_address VARCHAR(45),details JSON,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX idx_audit(school_id,created_at),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE SET NULL,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE school_domains ADD COLUMN verification_token VARCHAR(80) NULL;


CREATE TABLE admission_applications(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,application_no VARCHAR(60) NOT NULL,student_name VARCHAR(180) NOT NULL,date_of_birth DATE,gender VARCHAR(20),class_applied VARCHAR(80),guardian_name VARCHAR(160) NOT NULL,guardian_email VARCHAR(190),guardian_phone VARCHAR(50),notes TEXT,status ENUM('submitted','reviewing','accepted','rejected','enrolled') NOT NULL DEFAULT 'submitted',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,UNIQUE KEY uq_application(school_id,application_no),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE timetable_entries(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,class_id BIGINT UNSIGNED NOT NULL,subject_id BIGINT UNSIGNED NOT NULL,teacher_id BIGINT UNSIGNED,day_of_week TINYINT UNSIGNED NOT NULL,start_time TIME NOT NULL,end_time TIME NOT NULL,room VARCHAR(80),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(class_id) REFERENCES classes(id) ON DELETE CASCADE,FOREIGN KEY(subject_id) REFERENCES subjects(id) ON DELETE CASCADE,FOREIGN KEY(teacher_id) REFERENCES users(id) ON DELETE SET NULL,INDEX idx_timetable(school_id,class_id,day_of_week)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE cbt_questions(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,subject_id BIGINT UNSIGNED NOT NULL,class_id BIGINT UNSIGNED,question_text TEXT NOT NULL,option_a TEXT NOT NULL,option_b TEXT NOT NULL,option_c TEXT,option_d TEXT,correct_option ENUM('A','B','C','D') NOT NULL,explanation TEXT,marks DECIMAL(6,2) NOT NULL DEFAULT 1,status ENUM('draft','published') NOT NULL DEFAULT 'draft',created_by BIGINT UNSIGNED,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,topic VARCHAR(160),image_url VARCHAR(1000),source_year SMALLINT UNSIGNED,source_label VARCHAR(180),source_url VARCHAR(1000),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(subject_id) REFERENCES subjects(id) ON DELETE CASCADE,FOREIGN KEY(class_id) REFERENCES classes(id) ON DELETE SET NULL,FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,INDEX idx_cbt(school_id,subject_id,status)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE cbt_exams(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,title VARCHAR(180) NOT NULL,subject_id BIGINT UNSIGNED NOT NULL,class_id BIGINT UNSIGNED,duration_minutes SMALLINT UNSIGNED NOT NULL DEFAULT 30,total_questions SMALLINT UNSIGNED NOT NULL DEFAULT 20,status ENUM('draft','published','closed') NOT NULL DEFAULT 'draft',starts_at DATETIME,ends_at DATETIME,created_by BIGINT UNSIGNED,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(subject_id) REFERENCES subjects(id) ON DELETE CASCADE,FOREIGN KEY(class_id) REFERENCES classes(id) ON DELETE SET NULL,FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE cbt_exam_questions(exam_id BIGINT UNSIGNED NOT NULL,question_id BIGINT UNSIGNED NOT NULL,sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,PRIMARY KEY(exam_id,question_id),FOREIGN KEY(exam_id) REFERENCES cbt_exams(id) ON DELETE CASCADE,FOREIGN KEY(question_id) REFERENCES cbt_questions(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE cbt_attempts(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,exam_id BIGINT UNSIGNED NOT NULL,student_id BIGINT UNSIGNED NOT NULL,started_at DATETIME NOT NULL,submitted_at DATETIME,score DECIMAL(8,2),status ENUM('in_progress','submitted','graded') NOT NULL DEFAULT 'in_progress',UNIQUE KEY uq_exam_attempt(exam_id,student_id),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(exam_id) REFERENCES cbt_exams(id) ON DELETE CASCADE,FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS cbt_attempt_questions (
 attempt_id BIGINT UNSIGNED NOT NULL,
 question_id BIGINT UNSIGNED NOT NULL,
 sort_order SMALLINT UNSIGNED NOT NULL DEFAULT 0,
 option_order CHAR(4) NOT NULL DEFAULT 'ABCD',
 PRIMARY KEY(attempt_id,question_id),
 UNIQUE KEY uq_cbt_attempt_order(attempt_id,sort_order),
 FOREIGN KEY(attempt_id) REFERENCES cbt_attempts(id) ON DELETE CASCADE,
 FOREIGN KEY(question_id) REFERENCES cbt_questions(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE cbt_answers(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,attempt_id BIGINT UNSIGNED NOT NULL,question_id BIGINT UNSIGNED NOT NULL,selected_option ENUM('A','B','C','D') NOT NULL,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(attempt_id) REFERENCES cbt_attempts(id) ON DELETE CASCADE,FOREIGN KEY(question_id) REFERENCES cbt_questions(id) ON DELETE CASCADE,UNIQUE KEY uq_attempt_answer(attempt_id,question_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE library_books(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,isbn VARCHAR(40),title VARCHAR(180) NOT NULL,author VARCHAR(160),category VARCHAR(100),copies_total SMALLINT UNSIGNED NOT NULL DEFAULT 1,copies_available SMALLINT UNSIGNED NOT NULL DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE library_loans(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,book_id BIGINT UNSIGNED NOT NULL,student_id BIGINT UNSIGNED NOT NULL,issued_at DATE NOT NULL,due_at DATE NOT NULL,returned_at DATE,status ENUM('borrowed','returned','overdue') NOT NULL DEFAULT 'borrowed',FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(book_id) REFERENCES library_books(id) ON DELETE CASCADE,FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE transport_routes(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,name VARCHAR(120) NOT NULL,vehicle VARCHAR(100),driver_name VARCHAR(160),driver_phone VARCHAR(50),fee DECIMAL(12,2) NOT NULL DEFAULT 0,status ENUM('active','inactive') NOT NULL DEFAULT 'active',FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE student_transport(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,student_id BIGINT UNSIGNED NOT NULL,route_id BIGINT UNSIGNED NOT NULL,start_date DATE NOT NULL,status ENUM('active','inactive') NOT NULL DEFAULT 'active',UNIQUE KEY uq_student_transport(school_id,student_id),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE,FOREIGN KEY(route_id) REFERENCES transport_routes(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE payroll_records(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,user_id BIGINT UNSIGNED NOT NULL,period VARCHAR(30) NOT NULL,basic_pay DECIMAL(12,2) NOT NULL,allowances DECIMAL(12,2) NOT NULL DEFAULT 0,deductions DECIMAL(12,2) NOT NULL DEFAULT 0,net_pay DECIMAL(12,2) NOT NULL,payment_status ENUM('draft','approved','paid') NOT NULL DEFAULT 'draft',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE school_messages(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,sender_id BIGINT UNSIGNED NOT NULL,recipient_id BIGINT UNSIGNED NOT NULL,subject VARCHAR(180),body TEXT NOT NULL,read_at DATETIME,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(sender_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(recipient_id) REFERENCES users(id) ON DELETE CASCADE,INDEX idx_messages(school_id,recipient_id,read_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE school_notifications(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,user_id BIGINT UNSIGNED NOT NULL,title VARCHAR(180) NOT NULL,body VARCHAR(500),target_url VARCHAR(255),read_at DATETIME,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,INDEX idx_notifications(school_id,user_id,read_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE grade_scales(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,grade VARCHAR(5) NOT NULL,min_score DECIMAL(5,2) NOT NULL,max_score DECIMAL(5,2) NOT NULL,remark VARCHAR(80),UNIQUE KEY uq_grade(school_id,grade),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS hostel_rooms(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,hostel_name VARCHAR(120) NOT NULL,room_name VARCHAR(80) NOT NULL,capacity SMALLINT UNSIGNED NOT NULL DEFAULT 1,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS hostel_allocations(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,room_id BIGINT UNSIGNED NOT NULL,student_id BIGINT UNSIGNED NOT NULL,session_name VARCHAR(30) NOT NULL,status ENUM('active','ended') NOT NULL DEFAULT 'active',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,UNIQUE KEY uq_hostel_student(school_id,student_id,session_name),FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(room_id) REFERENCES hostel_rooms(id) ON DELETE CASCADE,FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS inventory_items(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,item_name VARCHAR(160) NOT NULL,category VARCHAR(100),unit VARCHAR(30) NOT NULL DEFAULT 'unit',quantity DECIMAL(12,2) NOT NULL DEFAULT 0,reorder_level DECIMAL(12,2) NOT NULL DEFAULT 0,location VARCHAR(120),updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS inventory_transactions(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,item_id BIGINT UNSIGNED NOT NULL,user_id BIGINT UNSIGNED,transaction_type ENUM('stock_in','stock_out','adjustment') NOT NULL,quantity DECIMAL(12,2) NOT NULL,note VARCHAR(255),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,FOREIGN KEY(item_id) REFERENCES inventory_items(id) ON DELETE CASCADE,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE user_security_tokens(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id BIGINT UNSIGNED NOT NULL,school_id BIGINT UNSIGNED NULL,purpose ENUM('password_reset','login_otp','email_verify') NOT NULL,token_hash CHAR(64) NOT NULL,expires_at DATETIME NOT NULL,used_at DATETIME,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX idx_security_token(token_hash,purpose,expires_at),INDEX idx_security_user(user_id,purpose),FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE login_attempts(id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NULL,email VARCHAR(190) NOT NULL,ip_address VARCHAR(45) NOT NULL,attempted_at DATETIME NOT NULL,INDEX idx_login_throttle(email,ip_address,attempted_at),INDEX idx_login_school(school_id,attempted_at)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE IF NOT EXISTS school_website_configs (id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,draft_json LONGTEXT NOT NULL,published_json LONGTEXT NULL,theme_key VARCHAR(30) NOT NULL DEFAULT 'heritage',published_at DATETIME NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,UNIQUE KEY uq_website_school(school_id),CONSTRAINT fk_website_school FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ACEDRA objective practice and teacher-led exam rooms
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
 started_at DATETIME NULL, ends_at DATETIME NULL, instant_results TINYINT(1) NOT NULL DEFAULT 0, results_released_at DATETIME NULL, ended_at DATETIME NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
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

-- ACEDRA student class transfer history
CREATE TABLE IF NOT EXISTS student_transfers (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,school_id BIGINT UNSIGNED NOT NULL,student_id BIGINT UNSIGNED NULL,
 student_name VARCHAR(180) NOT NULL,admission_no VARCHAR(60) NOT NULL,from_class_id BIGINT UNSIGNED NULL,
 from_class_name VARCHAR(80) NOT NULL,to_class_id BIGINT UNSIGNED NULL,to_class_name VARCHAR(80) NOT NULL,
 academic_session_id BIGINT UNSIGNED NULL,session_name VARCHAR(30) NULL,transfer_date DATE NOT NULL,
 reason VARCHAR(180) NOT NULL,notes TEXT NULL,transferred_by BIGINT UNSIGNED NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_student_transfer_school_date(school_id,transfer_date),INDEX idx_student_transfer_student(school_id,student_id),
 CONSTRAINT fk_student_transfer_school FOREIGN KEY(school_id) REFERENCES schools(id) ON DELETE CASCADE,
 CONSTRAINT fk_student_transfer_student FOREIGN KEY(student_id) REFERENCES students(id) ON DELETE SET NULL,
 CONSTRAINT fk_student_transfer_from_class FOREIGN KEY(from_class_id) REFERENCES classes(id) ON DELETE SET NULL,
 CONSTRAINT fk_student_transfer_to_class FOREIGN KEY(to_class_id) REFERENCES classes(id) ON DELETE SET NULL,
 CONSTRAINT fk_student_transfer_session FOREIGN KEY(academic_session_id) REFERENCES academic_sessions(id) ON DELETE SET NULL,
 CONSTRAINT fk_student_transfer_user FOREIGN KEY(transferred_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
