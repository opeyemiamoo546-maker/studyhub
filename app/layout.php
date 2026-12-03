<?php
declare(strict_types=1);

function render_header(string $title, ?array $school = null): void {
    $platformBrand = (string)($GLOBALS['config']['app']['name'] ?? 'ACEDRA');
    $brand = (string)($school['name'] ?? $platformBrand);
    $flash = take_flash();
    $user = current_user();
    $role = (string)($user['role'] ?? 'guest');
    $page = (string)($_GET['page'] ?? 'overview');
    $roleLabel = ucwords(str_replace('_', ' ', $role));
    $items = [];

    if ($role === 'super_admin') {
        $items = [
            'PLATFORM' => [['overview','Overview'],['schools','Schools'],['domains','Domains'],['migration_requests','Migration requests']],
            'ACCOUNT' => [['security','Account security']]
        ];
    } elseif ($role === 'school_admin') {
        $items = [
            'SCHOOL MANAGEMENT' => [['overview','Overview'],['sessions','Academic sessions'],['admissions','Admissions']],
            'PEOPLE & LEARNING' => [['students','Students'],['student_transfers','Student transfers'],['guardians','Parents & guardians'],['staff','Staff'],['classes','Classes & subjects'],['timetable','Timetable'],['attendance','Attendance'],['assignments','Assignments'],['results','Examinations & results'],['report','Report cards'],['cbt','CBT exams'],['exam-room','Live Exam Rooms'],['grades','Grade scale']],
            'OPERATIONS' => [['fees','Fees & payments'],['payroll','Payroll'],['library','Library'],['hostel','Hostel'],['inventory','Inventory'],['transport','Transport']],
            'COMMUNITY' => [['messages','Messages'],['notifications','Notifications'],['announcements','Announcements']],
            'PREFERENCES' => [['settings','School settings'],['security','Account security']]
        ];
    } elseif ($role === 'vice_principal') {
        $items = [
            'SCHOOL OVERSIGHT' => [['overview','Overview'],['students','Students'],['student_transfers','Student transfers'],['staff','Staff'],['classes','Classes & subjects'],['attendance','Attendance'],['timetable','Timetable'],['results','Examinations & results'],['report','Report cards'],['cbt','CBT exams']],
            'COMMUNITY' => [['announcements','Announcements'],['notifications','Notifications'],['messages','Messages']],
            'ACCOUNT' => [['security','Account security']]
        ];
    } elseif ($role === 'hostel_manager') {
        $items = ['HOSTEL OPERATIONS' => [['portal','My portal'],['hostel','Hostel'],['students','Students']], 'COMMUNITY' => [['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    } elseif ($role === 'teacher') {
        $items = ['MY WORKSPACE' => [['portal','My portal'],['timetable','Timetable'],['attendance','Take attendance'],['assignments','Assignments'],['cbt','CBT exams'],['exam-room','Live Exam Rooms'],['practice','Practice Centre']], 'COMMUNITY' => [['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    } elseif ($role === 'student') {
        $items = ['MY LEARNING' => [['portal','My portal'],['assignments','Assignments'],['practice','Practice Centre'],['exam-room','Live Exam Room'],['cbt','CBT exams'],['timetable','Timetable'],['report','Report card']], 'SCHOOL LIFE' => [['fees','Fees'],['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    } elseif ($role === 'parent') {
        $items = ['FAMILY' => [['portal','My portal'],['report','Report cards'],['attendance','Attendance'],['fees','Fees']], 'COMMUNITY' => [['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    } elseif ($role === 'accountant') {
        $items = ['FINANCE' => [['portal','Finance overview'],['fees','Fees & payments'],['payroll','Payroll']], 'COMMUNITY' => [['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    } elseif ($role === 'librarian') {
        $items = ['LIBRARY' => [['portal','My portal'],['library','Library'],['inventory','Inventory']], 'COMMUNITY' => [['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    } else {
        $items = ['MY WORKSPACE' => [['portal','My portal'],['payroll','Payroll']], 'COMMUNITY' => [['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    }
    $initial = strtoupper(substr((string)($user['name'] ?? 'A'), 0, 1));

    if ($role === 'super_admin' && $page === 'super_dashboard') {
        ?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=h($title)?> · ACEDRA</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="<?=h(url('assets/css/platform.css?v=20261203-superdash'))?>"><link rel="stylesheet" href="<?=h(url('assets/css/super-dashboard.css?v=20261203'))?>"></head><body class="super-dashboard"><aside class="sd-sidebar"><a class="sd-brand" href="<?=h(url('/super/dashboard'))?>"><span class="sd-brand-mark">A.</span><span class="sd-brand-copy"><b>ACEDRA</b><small>PLATFORM CONTROL</small></span></a><div class="sd-side-label">WORKSPACE</div><nav class="sd-nav"><a class="active" href="<?=h(url('/super/dashboard'))?>"><span class="sd-nav-icon">⌂</span><span class="sd-nav-label">Dashboard</span></a><a href="<?=h(url('index.php?page=schools'))?>"><span class="sd-nav-icon">▦</span><span class="sd-nav-label">Schools</span></a><a href="<?=h(url('index.php?page=domains'))?>"><span class="sd-nav-icon">◎</span><span class="sd-nav-label">Domains</span></a><a href="<?=h(url('index.php?page=migration_requests'))?>"><span class="sd-nav-icon">⇧</span><span class="sd-nav-label">Migration requests</span></a><a href="<?=h(url('index.php?page=security'))?>"><span class="sd-nav-icon">⚙</span><span class="sd-nav-label">Account security</span></a></nav><div class="sd-side-bottom"><div class="sd-profile"><span class="sd-profile-avatar"><?=h($initial)?></span><span><b><?=h($user['name'])?></b><small>Super Admin</small></span></div><a class="sd-nav" href="<?=h(url('index.php?page=logout'))?>"><span class="sd-nav-icon">↗</span><span class="sd-nav-label">Sign out</span></a></div><button class="sd-collapse" id="sdCollapse" aria-label="Collapse sidebar">‹</button></aside><main class="main"><header class="sd-topbar"><div class="sd-search"><span>⌕</span><input id="sdSearch" type="search" placeholder="Search school, student..." autocomplete="off" aria-controls="sdSearchResults" aria-expanded="false" data-search-url="<?=h(url('index.php?page=super_search'))?>" data-schools-url="<?=h(url('index.php?page=schools'))?>"><div class="sd-search-results" id="sdSearchResults" hidden></div></div><span class="sd-top-spacer"></span><div class="sd-top-actions"><div class="sd-notice-wrap"><button class="sd-icon-btn sd-bell" id="sdBell" data-has-notice="<?=!empty($GLOBALS['acedra_super_notice_count'])?'1':'0'?>" aria-label="Notifications">♧<?php if(!empty($GLOBALS['acedra_super_notice_count'])):?><i class="sd-notice-dot"></i><?php endif;?></button><div class="sd-notice-menu"><b>Platform notifications</b><?php foreach(($GLOBALS['acedra_super_notices']??[]) as $notice):?><p><strong><?=h($notice['title'])?></strong><br><?=h($notice['body'])?></p><?php endforeach;?><?php if(empty($GLOBALS['acedra_super_notices'])):?><p>No new platform alerts.</p><?php endif;?></div></div><button class="sd-icon-btn" id="sdTheme" aria-label="Toggle theme">◐</button><div class="sd-admin"><span class="sd-avatar"><?=h($initial)?></span><span class="sd-admin-meta"><b><?=h($user['name'])?></b><small><span class="sd-role-pill">Super Admin</span></small></span></div></div></header><section class="content">
        <?php if ($flash): ?><div class="flash <?=h($flash['type'])?>"><?=h($flash['message'])?></div><?php endif;
        return;
    }

    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="<?=h($school['primary_color'] ?? '#0F2340')?>">
<title><?=h($title)?> · <?=h($brand)?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?=h(url('assets/css/platform.css?v=20261130-acedra'))?>">
</head>
<body class="app-shell role-<?=h($role)?> page-<?=h(preg_replace('/[^a-z0-9_-]/i','-',$page))?>" style="--school-navy:<?=h($school['primary_color'] ?? '#173B36')?>;--school-accent:<?=h($school['accent_color'] ?? '#F5B301')?>">
<div class="shell">
<?php if ($user): ?>
<aside class="sidebar" id="appSidebar">
    <a class="brand" href="<?=h(url('index.php'))?>">
        <span class="brand-mark">A</span>
        <span class="brand-copy"><b><?=h($brand)?></b><small><?=h($role === 'super_admin' ? 'ACEDRA PLATFORM' : 'SCHOOL WORKSPACE')?></small></span>
    </a>
    <div class="sidebar-context"><span class="context-pulse"></span><span><?=h($roleLabel)?></span></div>
    <nav class="sidebar-navigation" aria-label="Main navigation">
    <?php foreach ($items as $group => $links): ?>
        <div class="nav-group">
            <div class="nav-label"><?=h($group)?></div>
            <?php foreach ($links as [$key, $label]): ?>
                <a class="nav-link <?= $page === $key ? 'active' : '' ?>" href="<?=h(url('index.php?page='.$key))?>" <?= $page === $key ? 'aria-current="page"' : '' ?>>
                    <span class="nav-indicator"></span><span><?=h($label)?></span>
                    <?php if ($page === $key): ?><span class="nav-current-mark">↗</span><?php endif; ?>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
    </nav>
    <div class="sidebar-bottom">
        <div class="profile-chip"><span class="profile-avatar"><?=h($initial)?></span><span class="profile-details"><b><?=h($user['name'])?></b><small><?=h($roleLabel)?></small></span></div>
        <a class="sidebar-signout" href="<?=h(url('index.php?page=logout'))?>">Sign out <span>↗</span></a>
    </div>
</aside>
<?php endif; ?>
<main class="main">
<?php if ($user): ?>
<header class="topbar">
    <button class="menu-btn" id="menuBtn" aria-label="Open navigation" aria-controls="appSidebar" aria-expanded="false"><span></span><span></span><span></span></button>
    <div class="topbar-heading"><small><?=h($platformBrand)?> <span>/</span> <?=h($roleLabel)?></small><b><?=h($title)?></b></div>
    <div class="topbar-right"><span class="topbar-date"><?=h(date('D, j M Y'))?></span><span class="topbar-avatar"><?=h($initial)?></span><a class="topbar-signout" href="<?=h(url('index.php?page=logout'))?>">Sign out ↗</a></div>
</header>
<?php endif; ?>
<section class="content">
<?php if ($flash): ?><div class="flash <?=h($flash['type'])?>"><?=h($flash['message'])?></div><?php endif;
}

function render_footer(): void {
    if ((string)($_GET['page'] ?? '') === 'super_dashboard' || rtrim((string)(parse_url((string)($_SERVER['REQUEST_URI'] ?? ''), PHP_URL_PATH) ?: ''), '/') === '/super/dashboard') { ?>
</section><footer class="app-footer"><span>© <?=date('Y')?> ACEDRA</span><span>ACEDRA by Schmansym · Run Your School. Prepare For WAEC &amp; NECO.</span></footer><nav class="mobile-bottom-nav"><a class="active" href="<?=h(url('/super/dashboard'))?>"><span>⌂</span><small>Home</small></a><a href="<?=h(url('index.php?page=schools'))?>"><span>▦</span><small>Schools</small></a><a href="<?=h(url('index.php?page=domains'))?>"><span>◎</span><small>Domains</small></a><a href="<?=h(url('index.php?page=security'))?>"><span>⚙</span><small>Settings</small></a></nav></main></div><script src="<?=h(url('assets/js/platform.js?v=20261203-superdash'))?>"></script><script src="<?=h(url('assets/js/super-dashboard.js?v=20261203'))?>"></script></body></html><?php return; }
    $platformBrand = (string)($GLOBALS['config']['app']['name'] ?? 'ACEDRA');
    ?></section>
<?php if (current_user()): ?>
<footer class="app-footer"><span>© <?=date('Y')?> <?=h($platformBrand)?></span><span>ACEDRA by Schmansym · Run Your School. Prepare For WAEC &amp; NECO.</span></footer>
<?php endif; ?>
<?php if ($user): $mobileLinks = $role === 'student' ? [['portal','Home'],['practice','Practice'],['exam-room','Exams'],['report','Results'],['fees','Fees']] : ($role === 'teacher' ? [['portal','Home'],['cbt','Exams'],['attendance','Attendance'],['assignments','Tasks'],['security','More']] : ($role === 'parent' ? [['portal','Home'],['report','Results'],['fees','Fees'],['notifications','Alerts'],['security','More']] : ($role === 'vice_principal' ? [['overview','Home'],['students','Students'],['attendance','Attendance'],['cbt','Exams'],['settings','More']] : ($role === 'hostel_manager' ? [['portal','Home'],['hostel','Hostel'],['students','Students'],['notifications','Alerts'],['security','More']] : ($role === 'accountant' ? [['portal','Home'],['fees','Fees'],['payroll','Payroll'],['notifications','Alerts'],['security','More']] : [['overview','Home'],['students','Students'],['cbt','Exams'],['fees','Fees'],['settings','More']]))))); ?>
<nav class="mobile-bottom-nav" aria-label="Quick navigation"><?php foreach($mobileLinks as [$mobilePage,$mobileLabel]): ?><a href="<?=h(url('index.php?page='.$mobilePage))?>" class="<?= $page === $mobilePage ? 'active' : '' ?>"><span aria-hidden="true"><?= ['Home'=>'⌂','Practice'=>'✎','Exams'=>'▤','Results'=>'▥','Fees'=>'₦','Students'=>'♙','Attendance'=>'✓','Tasks'=>'▣','Alerts'=>'●','More'=>'•••'][$mobileLabel] ?? '•' ?></span><small><?=h($mobileLabel)?></small></a><?php endforeach; ?></nav><?php endif; ?>
</main></div>
<script src="<?=h(url('assets/js/platform.js?v=20261130-acedra'))?>"></script>
</body></html><?php
}
