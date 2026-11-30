<?php
declare(strict_types=1);
function security_send_mail(array $config,string $to,string $subject,string $body): bool {
 $from=trim((string)($config['mail']['from_address']??''));$name=trim((string)($config['mail']['from_name']??'SchoolPilot'));
 if($from===''||!filter_var($from,FILTER_VALIDATE_EMAIL)||!filter_var($to,FILTER_VALIDATE_EMAIL))return false;
 $mail=$config['mail']??[];$host=trim((string)($mail['smtp_host']??''));$username=(string)($mail['smtp_username']??'');$password=(string)($mail['smtp_password']??'');$encryption=strtolower((string)($mail['smtp_encryption']??'tls'));$port=(int)($mail['smtp_port']??587);
 if($host!==''){
  if(!function_exists('stream_socket_client')||$port<1||$port>65535)return false;$transport=$encryption==='ssl'?'ssl://':'tcp://';$socket=@stream_socket_client($transport.$host.':'.$port,$errno,$errstr,15,STREAM_CLIENT_CONNECT);if(!$socket)return false;stream_set_timeout($socket,15);
  $read=static function(array $expected)use($socket):string{$response='';do{$line=fgets($socket,515);if($line===false)throw new RuntimeException('SMTP server closed the connection.');$response.=$line;}while(!preg_match('/^\d{3} /',$line));$code=(int)substr($response,0,3);if(!in_array($code,$expected,true))throw new RuntimeException('SMTP rejected a command: '.trim($response));return $response;};
  $send=static function(string $line)use($socket):void{if(fwrite($socket,$line."\r\n")===false)throw new RuntimeException('SMTP write failed.');};
  try{$read([220]);$send('EHLO schoolpilot.local');$read([250]);if($encryption==='tls'){$send('STARTTLS');$read([220]);if(!stream_socket_enable_crypto($socket,true,STREAM_CRYPTO_METHOD_TLS_CLIENT))throw new RuntimeException('SMTP TLS negotiation failed.');$send('EHLO schoolpilot.local');$read([250]);}
   if($username!==''){$send('AUTH LOGIN');$read([334]);$send(base64_encode($username));$read([334]);$send(base64_encode($password));$read([235]);}
   $send('MAIL FROM:<'.$from.'>');$read([250]);$send('RCPT TO:<'.$to.'>');$read([250,251]);$send('DATA');$read([354]);
   $safeName=preg_replace('/[^A-Za-z0-9 ._-]/','',$name);$headers='From: '.$safeName.' <'.$from.">\r\nTo: ".$to."\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\nSubject: =?UTF-8?B?".base64_encode($subject)."?=\r\n";
   $message=$headers."\r\n".str_replace(["\r\n","\r"],"\n",$body);$message=str_replace("\n","\r\n",$message);$message=preg_replace('/(^|\r\n)\./','$1..',$message)??$message;$send($message."\r\n.");$read([250]);$send('QUIT');fclose($socket);return true;
  }catch(Throwable $e){error_log('SchoolPilot SMTP delivery failed: '.$e->getMessage());fclose($socket);return false;}
 }
 if(!function_exists('mail'))return false;$headers=['MIME-Version: 1.0','Content-Type: text/plain; charset=UTF-8','From: '.preg_replace('/[^A-Za-z0-9 ._-]/','',$name).' <'.$from.'>','X-Mailer: SchoolPilot'];return @mail($to,$subject,$body,implode("\r\n",$headers));
}
function security_issue_token(PDO $pdo,int $userId,?int $schoolId,string $purpose,int $ttlSeconds=1800): string {
 $ttlSeconds=max(60,min(86400,$ttlSeconds));$raw=bin2hex(random_bytes(32));$hash=hash('sha256',$raw);
 if(in_array($purpose,['login_otp','email_verify'],true))$pdo->prepare('DELETE FROM user_security_tokens WHERE user_id=? AND purpose=?')->execute([$userId,$purpose]);
 $pdo->prepare('INSERT INTO user_security_tokens(user_id,school_id,purpose,token_hash,expires_at) VALUES(?,?,?,?,DATE_ADD(NOW(),INTERVAL '.$ttlSeconds.' SECOND))')->execute([$userId,$schoolId,$purpose,$hash]);
 return $raw;
}
function security_consume_token(PDO $pdo,string $raw,string $purpose): ?array {
 if(!preg_match('/^[a-f0-9]{64}$/',$raw))return null;
 $row=db_one($pdo,'SELECT * FROM user_security_tokens WHERE token_hash=? AND purpose=? AND used_at IS NULL AND expires_at>NOW() LIMIT 1',[hash('sha256',$raw),$purpose]);
 if(!$row)return null;
 $consume=$pdo->prepare('UPDATE user_security_tokens SET used_at=NOW() WHERE id=? AND used_at IS NULL AND expires_at>NOW()');$consume->execute([$row['id']]);
 if($consume->rowCount()!==1)return null;return $row;
}
function security_mail_link(array $config,string $path,string $token): string {
 $base=rtrim((string)($config['app']['base_url']??''),'/');
 return $base.'/index.php?page='.$path.'&token='.rawurlencode($token);
}

function security_issue_code(PDO $pdo,int $userId,?int $schoolId,string $purpose='login_otp',int $ttlSeconds=600): string {
 $ttlSeconds=max(60,min(3600,$ttlSeconds));$code=(string)random_int(100000,999999);$hash=hash('sha256',$code);
 $pdo->prepare('DELETE FROM user_security_tokens WHERE user_id=? AND purpose=?')->execute([$userId,$purpose]);
 $pdo->prepare('INSERT INTO user_security_tokens(user_id,school_id,purpose,token_hash,expires_at) VALUES(?,?,?,?,DATE_ADD(NOW(),INTERVAL '.$ttlSeconds.' SECOND))')->execute([$userId,$schoolId,$purpose,$hash]);
 return $code;
}
function security_consume_code(PDO $pdo,int $userId,string $code,string $purpose='login_otp'): bool {
 if(!preg_match('/^\\d{6}$/',$code))return false;
 $row=db_one($pdo,'SELECT id FROM user_security_tokens WHERE user_id=? AND purpose=? AND token_hash=? AND used_at IS NULL AND expires_at>NOW() ORDER BY id DESC LIMIT 1',[$userId,$purpose,hash('sha256',$code)]);
 if(!$row)return false;
 $consume=$pdo->prepare('UPDATE user_security_tokens SET used_at=NOW() WHERE id=? AND used_at IS NULL AND expires_at>NOW()');$consume->execute([$row['id']]);return $consume->rowCount()===1;
}

/** Build a tenant-aware verification link for a school administrator. */
function security_school_verification_link(array $config,array $school,string $token): string {
 $base=rtrim(trim((string)($config['app']['base_url']??'')),'/');
 if(!preg_match('~^https?://[^/]+~i',$base))throw new RuntimeException('Set app.base_url to the public SchoolPilot HTTPS address before sending email.');
 return $base.'/index.php?school='.rawurlencode((string)$school['slug']).'&page=email_verify&token='.rawurlencode($token);
}
