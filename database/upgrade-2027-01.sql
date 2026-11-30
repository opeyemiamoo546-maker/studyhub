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
