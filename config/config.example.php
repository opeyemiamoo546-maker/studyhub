<?php
declare(strict_types=1);
/* Copy to config.php and replace every placeholder. Never commit config.php. */
return [
 'db'=>['host'=>'localhost','name'=>'acedra','user'=>'root','pass'=>'','charset'=>'utf8mb4'],
 'app'=>[
  'name'=>'ACEDRA','base_url'=>'http://localhost/studyhub','platform_domain'=>'acedra.example.com',
  'setup_key'=>'REPLACE-WITH-A-LONG-RANDOM-ONE-TIME-SETUP-KEY',
  'timezone'=>'Africa/Lagos','session_name'=>'ACEDRASESSID','debug'=>false
 ],
 'mail'=>[
  'from_address'=>'no-reply@example.com','from_name'=>'ACEDRA',
  // Configure with your transactional email provider. Keep credentials private.
  'smtp_host'=>'',          // e.g. smtp-relay.brevo.com
  'smtp_port'=>587,         // InfinityFree: 587 STARTTLS only
  'smtp_encryption'=>'tls', // tls, ssl, or none
  'smtp_username'=>'',
  'smtp_password'=>''
 ],
 'payments'=>['paystack_secret_key'=>'','paystack_public_key'=>'']
];
