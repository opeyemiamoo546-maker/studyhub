<?php
declare(strict_types=1);
function h(mixed $v): string { return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function redirect(string $to): never { header('Location: '.$to); exit; }
function url(string $path=''): string {
 global $config,$tenant,$pdo;
 $cfg=(string)($config['app']['base_url']??'');
 $parts=parse_url($cfg) ?: [];
 $requestHost=strtolower(preg_replace('/:\\d+$/','',(string)($_SERVER['HTTP_HOST']??''))??'');
 $requestScheme=(!empty($_SERVER['HTTPS'])&&$_SERVER['HTTPS']!=='off')?'https':((strtolower((string)($_SERVER['HTTP_X_FORWARDED_PROTO']??''))==='https')?'https':'http');
 $configuredHost=strtolower((string)($parts['host']??''));
 $configuredPath=rtrim((string)($parts['path']??''),'/');
 // On shared hosting the configured development URL may be stale. Prefer the actual
 // host serving this request; retain a configured subdirectory only when hosts match.
 $host=$requestHost!==''?$requestHost:($configuredHost?:'localhost');
 $prefix=($configuredHost!==''&&$configuredHost===$host)?$configuredPath:'';
 $scheme=$requestScheme;
 $platform=strtolower((string)($config['app']['platform_domain']??''));
 $root=($platform!==''&&($host===$platform||$host==='www.'.$platform))||in_array($host,['localhost','127.0.0.1','::1'],true);
 $subdomain=($platform!==''&&str_ends_with($host,'.'.$platform));
 if(!$tenant) return $scheme.'://'.$host.$prefix.'/'.ltrim($path,'/');
 $custom=$root||$subdomain?true:(db_one($pdo,'SELECT id FROM school_domains WHERE school_id=? AND domain=? AND verified_at IS NOT NULL',[(int)$tenant['id'],$host])!==null);
 if(!$custom){$host=$configuredHost?:$host;$scheme=(string)($parts['scheme']??$scheme);$prefix=$configuredPath;}
 $base=$scheme.'://'.$host.$prefix.'/'.ltrim($path,'/');
 if($root||!$custom){$base.=str_contains($base,'?')?'&':'?';$base.='school='.rawurlencode($tenant['slug']);}
 return $base;
}
function csrf_token(): string { if(empty($_SESSION['_csrf'])) $_SESSION['_csrf']=bin2hex(random_bytes(32)); return $_SESSION['_csrf']; }
function csrf_field(): string { return '<input type="hidden" name="_csrf" value="'.h(csrf_token()).'">'; }
function csrf_check(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['_csrf']??'',(string)($_POST['_csrf']??''))) { http_response_code(419); exit('Your session expired. Refresh the page and try again.'); } }
function flash(string $type,string $message): void { $_SESSION['_flash']=['type'=>$type,'message'=>$message]; }
function take_flash(): ?array { $f=$_SESSION['_flash']??null; unset($_SESSION['_flash']); return $f; }
function db_one(PDO $pdo,string $sql,array $params=[]): ?array { $s=$pdo->prepare($sql);$s->execute($params);$r=$s->fetch();return $r?:null; }
function db_all(PDO $pdo,string $sql,array $params=[]): array { $s=$pdo->prepare($sql);$s->execute($params);return $s->fetchAll(); }
function audit(PDO $pdo,?int $schoolId,?int $userId,string $action,?string $entity=null,?int $entityId=null,array $details=[]): void {
 $s=$pdo->prepare('INSERT INTO audit_logs(school_id,user_id,action,entity_type,entity_id,ip_address,details) VALUES(?,?,?,?,?,?,?)');
 $s->execute([$schoolId,$userId,$action,$entity,$entityId,$_SERVER['REMOTE_ADDR']??null,json_encode($details)]);
}
function money(float|string $amount): string { return '₦'.number_format((float)$amount,2); }
function slugify(string $v): string { $v=strtolower(trim($v));$v=preg_replace('/[^a-z0-9]+/','-',$v)??'';return trim($v,'-')?:'school-'.bin2hex(random_bytes(3)); }
function require_post(): void { if($_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405);exit('Method not allowed'); } csrf_check(); }
