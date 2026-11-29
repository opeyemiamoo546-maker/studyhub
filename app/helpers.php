<?php
declare(strict_types=1);
function h(mixed $v): string { return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function redirect(string $to): never { header('Location: '.$to); exit; }
function url(string $path=''): string {
 global $config,$tenant,$pdo;
 $parts=parse_url((string)($config['app']['base_url']??'')) ?: [];
 $requestHost=strtolower(preg_replace('/:\\d+$/','',(string)($_SERVER['HTTP_HOST']??''))??'');
 $configuredHost=strtolower((string)($parts['host']??''));
 $configuredPath=rtrim((string)($parts['path']??''),'/');
 // The application is served through index.php. Use same-origin, root-relative
 // URLs so shared-hosting HTTPS/proxy detection cannot send links or CSS to HTTP
 // or to a stale development hostname.
 $prefix=($configuredHost!==''&&$configuredHost===$requestHost)?$configuredPath:'';
 $pathPart=$prefix.'/'.ltrim($path,'/');
 if(!$tenant) return $pathPart;
 $platform=strtolower((string)($config['app']['platform_domain']??''));
 $root=($platform!==''&&($requestHost===$platform||$requestHost==='www.'.$platform))||in_array($requestHost,['localhost','127.0.0.1','::1'],true);
 $subdomain=($platform!==''&&str_ends_with($requestHost,'.'.$platform));
 $custom=$root||$subdomain?true:(db_one($pdo,'SELECT id FROM school_domains WHERE school_id=? AND domain=? AND verified_at IS NOT NULL',[(int)$tenant['id'],$requestHost])!==null);
 if($custom) return $pathPart;
 // A tenant reached through the platform's shared domain needs its school slug.
 $base=$configuredHost!==''?$configuredPath.'/'.ltrim($path,'/'):$pathPart;
 return $base.(str_contains($base,'?')?'&':'?').'school='.rawurlencode($tenant['slug']);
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
