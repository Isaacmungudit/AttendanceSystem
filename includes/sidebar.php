<?php
$role = $_SESSION['role'] ?? 'employee';
$roleName = ucfirst($role);
$currentScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

$dashboards = [
    'admin' => '/AttendanceSystem/views/admin/dashboard.php',
    'supervisor' => '/AttendanceSystem/views/supervisor/dashboard.php',
    'employee' => '/AttendanceSystem/views/employee/dashboard.php',
];

$navItems = [
    'admin' => [
        ['label' => 'Dashboard', 'href' => '/AttendanceSystem/views/admin/dashboard.php', 'icon' => 'fas fa-tachometer-alt'],
        ['label' => 'Employees', 'href' => '/AttendanceSystem/views/admin/employees.php', 'icon' => 'fas fa-users'],
        ['label' => 'Staff IDs', 'href' => '/AttendanceSystem/views/admin/identifiers.php', 'icon' => 'fas fa-id-card'],
        ['label' => 'Attendance', 'href' => '/AttendanceSystem/views/admin/attendance.php', 'icon' => 'fas fa-clock'],
        ['label' => 'Visitors', 'href' => '/AttendanceSystem/views/admin/visitors.php', 'icon' => 'fas fa-user-friends'],
        ['label' => 'Work Sites', 'href' => '/AttendanceSystem/views/admin/sites.php', 'icon' => 'fas fa-map-marker-alt'],
    ],
    'supervisor' => [
        ['label' => 'Dashboard', 'href' => '/AttendanceSystem/views/supervisor/dashboard.php', 'icon' => 'fas fa-tachometer-alt'],
        ['label' => 'Live Attendance', 'href' => '/AttendanceSystem/views/supervisor/attendance.php', 'icon' => 'fas fa-clipboard-check'],
    ],
    'employee' => [
        ['label' => 'My Attendance', 'href' => '/AttendanceSystem/views/employee/dashboard.php', 'icon' => 'fas fa-fingerprint'],
    ],
];

$brandHref = $dashboards[$role] ?? $dashboards['employee'];
$items = $navItems[$role] ?? $navItems['employee'];
$isActive = static function ($href) use ($currentScript) {
    return $currentScript === $href;
};
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= h($brandHref) ?>" class="brand-link">
        <span class="brand-image brand-badge elevation-2">AS</span>
        <span class="brand-text font-weight-light">Attendance System</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <span class="avatar-circle"><i class="fas fa-user"></i></span>
            </div>
            <div class="info">
                <a href="#" class="d-block"><?= h($_SESSION['full_name'] ?? 'User') ?></a>
                <small class="text-white-50"><?= h($roleName) ?></small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <li class="nav-header">MAIN</li>
                <?php foreach ($items as $item): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $isActive($item['href']) ? 'active' : '' ?>" href="<?= h($item['href']) ?>">
                            <i class="nav-icon <?= h($item['icon']) ?>"></i>
                            <p><?= h($item['label']) ?></p>
                        </a>
                    </li>
                <?php endforeach; ?>
                <li class="nav-header">SESSION</li>
                <li class="nav-item">
                    <a class="nav-link" href="/AttendanceSystem/auth/logout.php">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
