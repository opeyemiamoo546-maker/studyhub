<?php
declare(strict_types=1);
/* Copy to config.php and replace every placeholder. Never commit config.php. */
return [
 'db'=>['host'=>'localhost','name'=>'schoolpilot','user'=>'root','pass'=>'','charset'=>'utf8mb4'],
 'app'=>[
  'name'=>'Your Brand Name','base_url'=>'http://localhost/studyhub','platform_domain'=>'schoolpilot.example.com',
  'setup_key'=>'REPLACE-WITH-A-LONG-RANDOM-ONE-TIME-SETUP-KEY',
  'timezone'=>'Africa/Lagos','session_name'=>'SCHOOLPILOTSESSID','debug'=>false
 ],
 'mail'=>[
  'from_address'=>'no-reply@example.com','from_name'=>'Your Brand Name',
  // Configure with your transactional email provider. Keep credentials private.
  'smtp_host'=>'',          // e.g. smtp-relay.brevo.com
  'smtp_port'=>587,         // InfinityFree: 587 STARTTLS only
  'smtp_encryption'=>'tls', // tls, ssl, or none
  'smtp_username'=>'',
  'smtp_password'=>''
 ],
 'payments'=>['paystack_secret_key'=>'','paystack_public_key'=>'']
];
