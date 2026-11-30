<?php
declare(strict_types=1);
function security_mail_set_error(string $message): void {
 $GLOBALS['_school_mail_last_error']=$message;
 error_log('SchoolPilot mail delivery: '.$message);
}
function security_mail_last_error(): string { return (string)($GLOBALS['_school_mail_last_error']??'No diagnostic available.'); }

function security_send_mail(array $config,string $to,string $subject,string $body): bool {
 $GLOBALS['_school_mail_last_error']='';
 $from=trim((string)($config['mail']['from_address']??''));$name=trim((string)($config['mail']['from_name']??($config['app']['name']??'School Platform')));
 if($from===''||!filter_var($from,FILTER_VALIDATE_EMAIL)){security_mail_set_error('The mail.from_address value is missing or is not a valid email address.');return false;}
 if(!filter_var($to,FILTER_VALIDATE_EMAIL)){security_mail_set_error('The recipient email address is invalid.');return false;}
 $mail=$config['mail']??[];$host=trim((string)($mail['smtp_host']??''));$username=trim((string)($mail['smtp_username']??''));$password=(string)($mail['smtp_password']??'');$encryption=strtolower(trim((string)($mail['smtp_encryption']??'tls')));$port=(int)($mail['smtp_port']??587);
 if($host===''){security_mail_set_error('SMTP host is empty. Configure mail.smtp_host in the private config/config.php. PHP mail() fallback is not reliable on InfinityFree.');return false;}
 if($port!==587||$encryption!=='tls'){security_mail_set_error('InfinityFree requires outbound SMTP port 587 with STARTTLS. Current configured port/encryption: '.$port.'/'.$encryption.'.');return false;}
 if($username===''||$password===''){security_mail_set_error('SMTP authentication is incomplete: both smtp_username and smtp_password are required.');return false;}
 if(!function_exists('stream_socket_client')||!function_exists('stream_socket_enable_crypto')){security_mail_set_error('This PHP hosting environment does not provide the required stream socket/TLS functions.');return false;}
 $context=stream_context_create(['ssl'=>['verify_peer'=>true,'verify_peer_name'=>true,'peer_name'=>$host,'SNI_enabled'=>true,'allow_self_signed'=>false]]);
 $socket=@stream_socket_client('tcp://'.$host.':'.$port,$errno,$errstr,15,STREAM_CLIENT_CONNECT,$context);
 if(!$socket){security_mail_set_error('Could not connect to '.$host.':587 ('.$errno.'): '.$errstr.'. Confirm the SMTP hostname and that the provider accepts connections from InfinityFree.');return false;}
 stream_set_timeout($socket,20);
 $read=static function(array $expected)use($socket):string{
  $response='';$lines=0;
  do{$line=fgets($socket,2048);if($line===false){$meta=stream_get_meta_data($socket);throw new RuntimeException(!empty($meta['timed_out'])?'SMTP server timed out while responding.':'SMTP server closed the connection unexpectedly.');}$response.=$line;$lines++;if($lines>30)throw new RuntimeException('SMTP server returned an unexpectedly long response.');}while(preg_match('/^\d{3}-/',$line));
  $code=(int)substr($response,0,3);if(!in_array($code,$expected,true))throw new RuntimeException('SMTP server replied '.$code.': '.trim($response));return $response;
 };
 $send=static function(string $line)use($socket):void{$data=$line."\r\n";$offset=0;$length=strlen($data);while($offset<$length){$written=fwrite($socket,substr($data,$offset));if($written===false||$written===0)throw new RuntimeException('Could not write to the SMTP connection.');$offset+=$written;}};
 try{
  $read([220]);$send('EHLO school-platform.local');$read([250]);
  $send('STARTTLS');$read([220]);
  $crypto=@stream_socket_enable_crypto($socket,true,STREAM_CRYPTO_METHOD_TLS_CLIENT);
  if($crypto!==true){$errs=openssl_error_string();throw new RuntimeException('STARTTLS negotiation failed'.($errs?': '.$errs:''));}
  $send('EHLO school-platform.local');$read([250]);
  $send('AUTH LOGIN');$read([334]);$send(base64_encode($username));$read([334]);$send(base64_encode($password));$read([235]);
  $send('MAIL FROM:<'.$from.'>');$read([250]);$send('RCPT TO:<'.$to.'>');$read([250,251]);$send('DATA');$read([354]);
  $safeName=preg_replace('/[^A-Za-z0-9 ._-]/','',$name);$safeSubject='=?UTF-8?B?'.base64_encode($subject).'?=';
  $headers='Date: '.date(DATE_RFC2822)."\r\nFrom: ".$safeName.' <'.$from.">\r\nTo: ".$to."\r\nSubject: ".$safeSubject."\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n";
  $message=$headers."\r\n".str_replace(["\r\n","\r"],"\n",$body);$message=str_replace("\n","\r\n",$message);$message=preg_replace('/(^|\r\n)\./','$1..',$message)??$message;
  $send($message."\r\n.");$read([250]);$send('QUIT');fclose($socket);return true;
 }catch(Throwable $e){fclose($socket);security_mail_set_error($e->getMessage());return false;}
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
 if(!preg_match('~^https://[^/]+~i',$base))throw new RuntimeException('Set app.base_url to the public SchoolPilot HTTPS address before sending email.');
 return $base.'/index.php?school='.rawurlencode((string)$school['slug']).'&page=email_verify&token='.rawurlencode($token);
}
