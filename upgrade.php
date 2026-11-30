<?php
declare(strict_types=1);
$configFile=__DIR__.'/config/config.php';
if(!is_file($configFile)){http_response_code(503);exit('Configure ACEDRA first.');}
$config=require $configFile;
$lock=__DIR__.'/storage/installed.lock';
if(!is_file($lock)){
 try{$probe=new PDO('mysql:host='.$config['db']['host'].';dbname='.$config['db']['name'].';charset=utf8mb4',$config['db']['user'],$config['db']['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$existingSchema=(bool)$probe->query("SHOW TABLES LIKE 'schools'")->fetchColumn();}
 catch(Throwable $e){$existingSchema=false;}
 if(!$existingSchema){http_response_code(403);exit('No existing ACEDRA database was detected. Run the first-time installer only for a genuinely new database.');}
}
$message='';$done=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
 $expected=(string)($config['app']['setup_key']??'');$provided=(string)($_POST['setup_key']??'');
 if(strlen($expected)<24||!hash_equals($expected,$provided))$message='Invalid setup key.';
 else try{
  $pdo=new PDO('mysql:host='.$config['db']['host'].';dbname='.$config['db']['name'].';charset=utf8mb4',$config['db']['user'],$config['db']['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
  $versionFile=__DIR__.'/storage/schema-version.txt';
  $schemaVersion=is_file($versionFile)?trim((string)file_get_contents($versionFile)):'';
  if(!in_array($schemaVersion,['2026-11-modules','2026-12-website-studio','2027-01-cbt-randomization','2027-02-objective-practice','2027-03-live-room-controls','2027-04-landing-migration-requests','2027-05-student-transfers'],true)){
   $sql=file_get_contents(__DIR__.'/database/upgrade-2026-11.sql');
   foreach(preg_split('/;\\s*(?:\\r?\\n|$)/',$sql) as $statement){$statement=trim($statement);if($statement!=='')$pdo->exec($statement);}
  }
  $websiteTable=$pdo->query("SHOW TABLES LIKE 'school_website_configs'")->fetchAll();
  if(!$websiteTable){
   $websiteSql=file_get_contents(__DIR__.'/database/upgrade-2026-12.sql');
   foreach(preg_split('/;\\s*(?:\\r?\\n|$)/',$websiteSql) as $statement){$statement=trim($statement);if($statement!=='')$pdo->exec($statement);}
  }
  $userColumns=$pdo->query("SHOW COLUMNS FROM users LIKE 'two_factor_enabled'")->fetchAll();if(!$userColumns)$pdo->exec("ALTER TABLE users ADD COLUMN two_factor_enabled TINYINT(1) NOT NULL DEFAULT 0 AFTER status");$verifiedColumn=$pdo->query("SHOW COLUMNS FROM users LIKE 'email_verified_at'")->fetchAll();if(!$verifiedColumn){$pdo->exec("ALTER TABLE users ADD COLUMN email_verified_at DATETIME NULL AFTER two_factor_enabled");$pdo->exec("UPDATE users SET email_verified_at=NOW() WHERE email_verified_at IS NULL");}
  if(!$pdo->query("SHOW COLUMNS FROM classes LIKE 'class_teacher_id'")->fetchColumn())$pdo->exec("ALTER TABLE classes ADD COLUMN class_teacher_id BIGINT UNSIGNED NULL AFTER capacity, ADD CONSTRAINT fk_class_teacher FOREIGN KEY(class_teacher_id) REFERENCES users(id) ON DELETE SET NULL");
  $roleColumn=$pdo->query("SHOW COLUMNS FROM users LIKE 'role'")->fetch(PDO::FETCH_ASSOC);if($roleColumn&&(!str_contains((string)$roleColumn['Type'],"'vice_principal'")||!str_contains((string)$roleColumn['Type'],"'hostel_manager'"))){$pdo->exec("ALTER TABLE users MODIFY role ENUM('super_admin','school_admin','vice_principal','teacher','student','parent','accountant','hostel_manager','librarian') NOT NULL");}
  foreach(['topic'=>"ALTER TABLE cbt_questions ADD COLUMN topic VARCHAR(160) NULL",'image_url'=>"ALTER TABLE cbt_questions ADD COLUMN image_url VARCHAR(1000) NULL",'source_year'=>"ALTER TABLE cbt_questions ADD COLUMN source_year SMALLINT UNSIGNED NULL",'source_label'=>"ALTER TABLE cbt_questions ADD COLUMN source_label VARCHAR(180) NULL",'source_url'=>"ALTER TABLE cbt_questions ADD COLUMN source_url VARCHAR(1000) NULL"] as $column=>$ddl){if(!$pdo->query("SHOW COLUMNS FROM cbt_questions LIKE ".$pdo->quote($column))->fetchColumn())$pdo->exec($ddl);}
  // These migration files use CREATE TABLE IF NOT EXISTS, so rerun them on every
  // upgrade attempt. This safely completes a previous partially-applied migration.
  $cbtSql=file_get_contents(__DIR__.'/database/upgrade-2027-01.sql');
  foreach(preg_split('/;\\s*(?:\\r?\\n|$)/',$cbtSql) as $statement){$statement=trim($statement);if($statement!=='')$pdo->exec($statement);}
  $objectiveSql=file_get_contents(__DIR__.'/database/upgrade-2027-02.sql');
  foreach(preg_split('/;\\s*(?:\\r?\\n|$)/',$objectiveSql) as $statement){$statement=trim($statement);if($statement!=='')$pdo->exec($statement);}
  // Additive live-room controls. Existing examination rooms and attempts remain intact.
  foreach([
   'instant_results'=>"ALTER TABLE cbt_exam_rooms ADD COLUMN instant_results TINYINT(1) NOT NULL DEFAULT 0",
   'results_released_at'=>"ALTER TABLE cbt_exam_rooms ADD COLUMN results_released_at DATETIME NULL",
   'ended_at'=>"ALTER TABLE cbt_exam_rooms ADD COLUMN ended_at DATETIME NULL"
  ] as $column=>$ddl){if(!$pdo->query("SHOW COLUMNS FROM cbt_exam_rooms LIKE ".$pdo->quote($column))->fetchColumn())$pdo->exec($ddl);}
  $landingSql=file_get_contents(__DIR__.'/database/upgrade-2027-04.sql');
  foreach(preg_split('/;\\s*(?:\\r?\\n|$)/',$landingSql) as $statement){$statement=trim($statement);if($statement!=='')$pdo->exec($statement);}
  $transferSql=file_get_contents(__DIR__.'/database/upgrade-2027-05.sql');
  foreach(preg_split('/;\\s*(?:\\r?\\n|$)/',$transferSql) as $statement){$statement=trim($statement);if($statement!=='')$pdo->exec($statement);}
  file_put_contents(__DIR__.'/storage/schema-version.txt',"2027-05-student-transfers\n",LOCK_EX);$done=true;$message='ACEDRA database upgrades completed, including live exam controls, migration request intake and student transfer history. Delete upgrade.php from the server now.';
 }catch(Throwable $e){error_log($e->getMessage());$message=($config['app']['debug']??false)?$e->getMessage():'Upgrade failed. Check PHP and database logs.';}
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Upgrade ACEDRA</title><link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/css/platform.css"></head><body class="install-body"><main class="auth-card"><div class="eyebrow">ACEDRA · DATABASE UPGRADE</div><h1>Enable the new modules.</h1><p>Back up your database first. This upgrade safely applies any missing ACEDRA schema updates, including the school website studio, without deleting school records.</p><?php if($message):?><div class="flash <?=$done?'success':'error'?>"><?=htmlspecialchars($message,ENT_QUOTES,'UTF-8')?></div><?php endif;?><?php if(!$done):?><form method="post" class="form-stack"><label>Platform setup key<input type="password" name="setup_key" required autocomplete="off"></label><button class="button primary">Run database upgrade</button></form><?php else:?><p>Remove this upgrade script from your hosting account immediately.</p><?php endif;?></main></body></html>