<?php
declare(strict_types=1);
function current_user(): ?array { return $_SESSION['user']??null; }
function logged_in(): bool { return current_user()!==null; }
function login_user(array $u): void { session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$u['id'],'school_id'=>$u['school_id']===null?null:(int)$u['school_id'],'name'=>$u['full_name'],'email'=>$u['email'],'role'=>$u['role']]; }
function logout_user(): void { $_SESSION=[];if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),'',['expires'=>time()-42000,'path'=>$p['path'],'domain'=>$p['domain'],'secure'=>$p['secure'],'httponly'=>$p['httponly'],'samesite'=>'Lax']);}session_destroy(); }
function require_login(): array { $u=current_user();if(!$u) redirect(url('index.php?page=login'));if($u['role']!=='super_admin' && (!$u['school_id'] || $u['school_id']!==tenant_id())) { logout_user();http_response_code(403);exit('This account cannot access this school.'); }return $u; }
function require_roles(array $roles): array { $u=require_login();if(!in_array($u['role'],$roles,true)){http_response_code(403);exit('You do not have permission to access this page.');}return $u; }
function is_super_admin(): bool { return (current_user()['role']??'')==='super_admin'; }
