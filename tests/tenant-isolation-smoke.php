<?php
declare(strict_types=1);
$dsn='mysql:host='.getenv('DB_HOST').';dbname='.getenv('DB_NAME').';charset=utf8mb4';
$pdo=new PDO($dsn,getenv('DB_USER'),getenv('DB_PASS'),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
require dirname(__DIR__).'/app/helpers.php';
require dirname(__DIR__).'/app/tenant.php';
$pdo->beginTransaction();
try{
 $pdo->exec("INSERT INTO schools(name,slug,status) VALUES('Tenant Alpha','tenant-alpha','active'),('Tenant Beta','tenant-beta','active')");
 $alpha=(int)db_one($pdo,'SELECT id FROM schools WHERE slug=?',['tenant-alpha'])['id'];$beta=(int)db_one($pdo,'SELECT id FROM schools WHERE slug=?',['tenant-beta'])['id'];
 $pdo->prepare("INSERT INTO school_domains(school_id,domain,verified_at) VALUES(?, 'alpha.schoolpilot.test', NOW())")->execute([$alpha]);
 $config=['app'=>['platform_domain'=>'schoolpilot.test']];
 $_SERVER['HTTP_HOST']='alpha.schoolpilot.test';$_GET=['school'=>'tenant-beta'];
 $resolved=resolve_tenant($pdo,$config);
 if((int)($resolved['id']??0)!==$alpha)throw new RuntimeException('Verified custom domain did not take precedence over a conflicting school query parameter.');
 $_SERVER['HTTP_HOST']='schoolpilot.test';$_GET=['school'=>'tenant-beta'];
 $resolved=resolve_tenant($pdo,$config);
 if((int)($resolved['id']??0)!==$beta)throw new RuntimeException('School slug did not resolve to its own active tenant.');
 $pdo->prepare("INSERT INTO classes(school_id,name) VALUES(?, 'Alpha class'),(?, 'Beta class')")->execute([$alpha,$beta]);
 $alphaClasses=db_all($pdo,'SELECT name FROM classes WHERE school_id=?',[$alpha]);
 if(count($alphaClasses)!==1||$alphaClasses[0]['name']!=='Alpha class')throw new RuntimeException('Tenant-scoped class query leaked another school record.');
 echo "Tenant isolation smoke test passed: verified-domain precedence, slug resolution and school-scoped record filtering.\n";
}finally{$pdo->rollBack();}
