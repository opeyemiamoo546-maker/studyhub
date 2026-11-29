<?php
declare(strict_types=1);
define('ROOT', dirname(__DIR__));
$configFile = ROOT.'/config/config.php';
if (!is_file($configFile)) { http_response_code(503); exit('SchoolPilot is not configured. Copy config/config.example.php to config/config.php and enter your database settings.'); }
$config = require $configFile;
date_default_timezone_set($config['app']['timezone'] ?? 'Africa/Lagos');
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_name($config['app']['session_name'] ?? 'SCHOOLPILOTSESSID');
session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>$isHttps,'httponly'=>true,'samesite'=>'Lax']);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_once ROOT.'/app/helpers.php';
require_once ROOT.'/app/tenant.php';
require_once ROOT.'/app/auth.php';
require_once ROOT.'/app/security.php';
try {
 $dsn='mysql:host='.$config['db']['host'].';dbname='.$config['db']['name'].';charset='.($config['db']['charset']??'utf8mb4');
 $pdo=new PDO($dsn,$config['db']['user'],$config['db']['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
} catch (Throwable $e) { http_response_code(503); error_log($e->getMessage()); exit(($config['app']['debug']??false)?'Database connection failed: '.h($e->getMessage()):'SchoolPilot cannot connect to its database. Check config/config.php.'); }
$tenant = resolve_tenant($pdo,$config);
