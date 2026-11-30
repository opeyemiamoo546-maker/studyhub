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
            'PLATFORM' => [['overview','Overview'],['schools','Schools'],['domains','Domains']],
            'EXPERIENCE' => [['website_studio','School websites']],
            'ACCOUNT' => [['security','Account security']]
        ];
    } elseif ($role === 'school_admin') {
        $items = [
            'SCHOOL MANAGEMENT' => [['overview','Overview'],['website_studio','Website studio'],['sessions','Academic sessions'],['admissions','Admissions']],
            'PEOPLE & LEARNING' => [['students','Students'],['guardians','Parents & guardians'],['staff','Staff'],['classes','Classes & subjects'],['timetable','Timetable'],['attendance','Attendance'],['assignments','Assignments'],['results','Examinations & results'],['report','Report cards'],['cbt','CBT exams'],['grades','Grade scale']],
            'OPERATIONS' => [['fees','Fees & payments'],['payroll','Payroll'],['library','Library'],['hostel','Hostel'],['inventory','Inventory'],['transport','Transport']],
            'COMMUNITY' => [['messages','Messages'],['notifications','Notifications'],['announcements','Announcements']],
            'PREFERENCES' => [['settings','School website & settings'],['security','Account security']]
        ];
    } elseif ($role === 'teacher') {
        $items = ['MY WORKSPACE' => [['portal','My portal'],['timetable','Timetable'],['attendance','Take attendance'],['assignments','Assignments'],['cbt','CBT exams']], 'COMMUNITY' => [['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    } elseif ($role === 'student') {
        $items = ['MY LEARNING' => [['portal','My portal'],['assignments','Assignments'],['cbt','CBT exams'],['timetable','Timetable'],['report','Report card']], 'SCHOOL LIFE' => [['fees','Fees'],['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    } elseif ($role === 'parent') {
        $items = ['FAMILY' => [['portal','My portal'],['report','Report cards'],['fees','Fees']], 'COMMUNITY' => [['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    } elseif ($role === 'librarian') {
        $items = ['LIBRARY' => [['portal','My portal'],['library','Library'],['inventory','Inventory']], 'COMMUNITY' => [['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    } else {
        $items = ['MY WORKSPACE' => [['portal','My portal'],['payroll','Payroll']], 'COMMUNITY' => [['notifications','Notifications'],['messages','Messages']], 'ACCOUNT' => [['security','Account security']]];
    }
    $initial = strtoupper(substr((string)($user['name'] ?? 'A'), 0, 1));
    ?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="<?=h($school['primary_color'] ?? '#173B36')?>">
<title><?=h($title)?> · <?=h($brand)?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?=h(url('assets/css/platform.css?v=20261130-acedra'))?>">
</head>
<body class="app-shell role-<?=h($role)?> page-<?=h(preg_replace('/[^a-z0-9_-]/i','-',$page))?>" style="--school-navy:<?=h($school['primary_color'] ?? '#173B36')?>;--school-accent:<?=h($school['accent_color'] ?? '#2FA58F')?>">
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
    $platformBrand = (string)($GLOBALS['config']['app']['name'] ?? 'ACEDRA');
    ?></section>
<?php if (current_user()): ?>
<footer class="app-footer"><span>© <?=date('Y')?> <?=h($platformBrand)?></span><span>Thoughtful tools for better learning.</span></footer>
<?php endif; ?>
</main></div>
<script src="<?=h(url('assets/js/platform.js?v=20261130-acedra'))?>"></script>
</body></html><?php
}
