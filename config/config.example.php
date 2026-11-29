<?php
declare(strict_types=1);
/* Copy to config.php and replace every placeholder. Never commit config.php. */
return [
 'db'=>['host'=>'localhost','name'=>'schoolpilot','user'=>'root','pass'=>'','charset'=>'utf8mb4'],
 'app'=>[
  'name'=>'SchoolPilot','base_url'=>'http://localhost/studyhub','platform_domain'=>'schoolpilot.example.com',
  'setup_key'=>'REPLACE-WITH-A-LONG-RANDOM-ONE-TIME-SETUP-KEY',
  'timezone'=>'Africa/Lagos','session_name'=>'SCHOOLPILOTSESSID','debug'=>false
 ],
 'mail'=>['from_address'=>'no-reply@example.com','from_name'=>'SchoolPilot'],
 'payments'=>['paystack_secret_key'=>'','paystack_public_key'=>'']
];
