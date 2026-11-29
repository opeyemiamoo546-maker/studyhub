<?php
declare(strict_types=1);
$configFile=__DIR__.'/config/config.php';
if(!is_file($configFile)){http_response_code(503);exit('Create config/config.php from config/config.example.php first.');}
$config=require $configFile;$message='';$done=false;
if($_SERVER['REQUEST_METHOD']==='POST'){
 $provided=(string)($_POST['setup_key']??'');$expected=(string)($config['app']['setup_key']??'');
 if(strlen($expected)<24 || str_starts_with($expected,'REPLACE-') || !hash_equals($expected,$provided)){$message='Invalid setup key. Set a long unique setup_key in config/config.php.';}
 elseif(!filter_var($_POST['email']??'',FILTER_VALIDATE_EMAIL)){$message='Enter a valid Super Admin email.';}
 elseif(strlen((string)($_POST['password']??''))<12){$message='Use a password with at least 12 characters.';}
 else{
  try{
   $pdo=new PDO('mysql:host='.$config['db']['host'].';dbname='.$config['db']['name'].';charset=utf8mb4',$config['db']['user'],$config['db']['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
   $exists=$pdo->query("SHOW TABLES LIKE 'schools'")->fetchColumn();
   if($exists){$message='The database already has a SchoolPilot schema. Installer stopped to protect existing data.';}
   else{
    $sql=file_get_contents(__DIR__.'/database/production-schema.sql');
    foreach(preg_split('/;\\s*(?:\\r?\\n|$)/',$sql) as $statement){$statement=trim($statement);if($statement!=='')$pdo->exec($statement);}
    $s=$pdo->prepare("INSERT INTO users(school_id,full_name,email,password_hash,role,status,email_verified_at) VALUES(NULL,?,?,?,'super_admin','active',NOW())");
    $s->execute([trim($_POST['name']??'Platform Owner'),strtolower(trim($_POST['email'])),password_hash($_POST['password'],PASSWORD_DEFAULT)]);
    file_put_contents(__DIR__.'/storage/installed.lock',date(DATE_ATOM));
    $done=true;$message='Installation completed. Delete install.php now, then sign in to your Super Admin account.';
   }
  }catch(Throwable $e){$message=($config['app']['debug']??false)?$e->getMessage():'Installation failed. Check database access and PHP error logs.';error_log($e->getMessage());}
 }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Install SchoolPilot</title><link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="assets/css/platform.css"></head><body class="install-body"><main class="auth-card"><div class="eyebrow">SCHOOLPILOT · FIRST-TIME SETUP</div><h1>Set up your platform.</h1><p>Connect your database and create the first platform owner account.</p><?php if($message):?><div class="flash <?=$done?'success':'error'?>"><?=htmlspecialchars($message,ENT_QUOTES,'UTF-8')?></div><?php endif;?><?php if(!$done):?><form method="post" class="form-stack"><label>One-time setup key<input type="password" name="setup_key" required autocomplete="off"></label><label>Platform owner name<input name="name" required value="Platform Owner"></label><label>Email address<input type="email" name="email" required></label><label>Password (12+ characters)<input type="password" name="password" minlength="12" required></label><button class="button primary">Install SchoolPilot</button></form><?php else:?><a class="button primary" href="index.php?page=login">Go to sign in</a><?php endif;?></main></body></html>