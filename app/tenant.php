<?php
declare(strict_types=1);
function resolve_tenant(PDO $pdo,array $config): ?array {
 $host=strtolower(preg_replace('/:\\d+$/','',$_SERVER['HTTP_HOST']??'')??'');
 if($host==='') return null;
 $row=db_one($pdo,'SELECT s.* FROM school_domains d JOIN schools s ON s.id=d.school_id WHERE d.domain=? AND d.verified_at IS NOT NULL AND s.status=\'active\' LIMIT 1',[$host]);
 if($row) return $row;
 $platform=strtolower($config['app']['platform_domain']??'');
 if($platform!=='' && str_ends_with($host,'.'.$platform)) {
  $sub=substr($host,0,-strlen('.'.$platform));
  if($sub!=='' && !str_contains($sub,'.')) return db_one($pdo,'SELECT * FROM schools WHERE slug=? AND status=\'active\' LIMIT 1',[$sub]);
 }
 // Resolve the /s/{slug} fallback used when wildcard subdomains are unavailable.
 $requestPath=parse_url((string)($_SERVER['REQUEST_URI']??'/'),PHP_URL_PATH) ?: '/';
 if(preg_match('#^/s/([a-z0-9-]{2,100})/?$#i',$requestPath,$pathMatch)){$_GET['school']=strtolower($pathMatch[1]);}
 $slug=trim((string)($_GET['school']??''));
 if($slug!=='' && preg_match('/^[a-z0-9-]{2,100}$/',$slug)) return db_one($pdo,'SELECT * FROM schools WHERE slug=? AND status=\'active\' LIMIT 1',[$slug]);
 return null;
}
function tenant_id(): ?int { global $tenant; return $tenant?(int)$tenant['id']:null; }
function tenant_guard(): int { $id=tenant_id();if(!$id){http_response_code(404);exit('School not found.');}return $id; }
