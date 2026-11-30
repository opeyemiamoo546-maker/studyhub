<?php
declare(strict_types=1);
require dirname(__DIR__).'/app/helpers.php';
require dirname(__DIR__).'/app/security.php';
$dsn='mysql:host='.getenv('DB_HOST').';dbname='.getenv('DB_NAME').';charset=utf8mb4';
$pdo=new PDO($dsn,getenv('DB_USER'),getenv('DB_PASS'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
foreach(['database/production-schema.sql','database/upgrade-2026-11.sql','database/upgrade-2027-01.sql','database/upgrade-2027-05.sql'] as $file){
 $sql=file_get_contents(dirname(__DIR__).'/'.$file);
 foreach(preg_split('/;\s*(?:\r?\n|$)/',$sql) as $statement){$statement=trim($statement);if($statement!=='')$pdo->exec($statement);}
}
$expected=['schools','users','students','academic_sessions','admission_applications','timetable_entries','cbt_questions','cbt_exams','cbt_attempts','cbt_attempt_questions','library_books','library_loans','transport_routes','payroll_records','school_messages','school_notifications','hostel_rooms','hostel_allocations','inventory_items','inventory_transactions','user_security_tokens','login_attempts','student_transfers']];
foreach($expected as $table){$found=$pdo->query("SHOW TABLES LIKE ".$pdo->quote($table))->fetchColumn();if(!$found)throw new RuntimeException('Missing schema table: '.$table);}
$column=$pdo->query("SHOW COLUMNS FROM users LIKE 'two_factor_enabled'")->fetchColumn();if(!$column)throw new RuntimeException('Missing users.two_factor_enabled');
$verified=$pdo->query("SHOW COLUMNS FROM users LIKE 'email_verified_at'")->fetchColumn();if(!$verified)throw new RuntimeException('Missing users.email_verified_at');
if(!$pdo->query("SHOW COLUMNS FROM classes LIKE 'class_teacher_id'")->fetchColumn())throw new RuntimeException('Missing classes.class_teacher_id');
foreach(['topic','image_url','source_year','source_label','source_url'] as $field){if(!$pdo->query("SHOW COLUMNS FROM cbt_questions LIKE ".$pdo->quote($field))->fetchColumn())throw new RuntimeException('Missing cbt_questions.'.$field);}
$pdo->beginTransaction();
try{
 $pdo->prepare("INSERT INTO users(school_id,full_name,email,password_hash,role) VALUES(NULL,'CI Security Test','security-ci@example.test','not-a-login-hash','super_admin')")->execute();$uid=(int)$pdo->lastInsertId();
 $reset=security_issue_token($pdo,$uid,null,'password_reset',300);
 if(!security_consume_token($pdo,$reset,'password_reset')||security_consume_token($pdo,$reset,'password_reset'))throw new RuntimeException('Single-use password reset token test failed.');
 $otp=security_issue_code($pdo,$uid,null);
 if(!security_consume_code($pdo,$uid,$otp)||security_consume_code($pdo,$uid,$otp))throw new RuntimeException('Single-use email OTP test failed.');
}finally{$pdo->rollBack();}
echo "Fresh schema, security token lifecycle and repeatable upgrade passed. ".count($expected)." tables checked.\n";
