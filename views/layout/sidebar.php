<!-- views/layout/sidebar.php -->
<aside class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-motorcycle"></i>
        <span>Sipariş Takip</span>
    </div>

    <?php
        $currentUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $currentPath = str_replace(BASE_URL, '', $currentUri);
    ?>

    <ul class="nav-menu">
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>/dashboard" class="nav-link <?php echo ($currentPath == '/dashboard' || $currentPath == '/') ? 'active' : ''; ?>">
                <i class="fas fa-chart-pie" style="width: 20px;"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>/orders" class="nav-link <?php echo (strpos($currentPath, '/orders') === 0 && strpos($currentPath, '/orders/create') === false) ? 'active' : ''; ?>">
                <i class="fas fa-list" style="width: 20px;"></i> Siparişler
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>/orders/create" class="nav-link <?php echo (strpos($currentPath, '/orders/create') === 0) ? 'active' : ''; ?>">
                <i class="fas fa-plus-circle" style="width: 20px;"></i> Yeni Sipariş
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>/customers" class="nav-link <?php echo (strpos($currentPath, '/customers') === 0) ? 'active' : ''; ?>">
                <i class="fas fa-users" style="width: 20px;"></i> Müşteriler
            </a>
        </li>
        <li class="nav-item">
            <a href="<?php echo BASE_URL; ?>/couriers" class="nav-link <?php echo (strpos($currentPath, '/couriers') === 0) ? 'active' : ''; ?>">
                <i class="fas fa-biking" style="width: 20px;"></i> Kuryeler
            </a>
        </li>

        <?php if(isAdmin()): ?>
        <li class="nav-item" style="margin-top: 20px;">
            <a href="<?php echo BASE_URL; ?>/reports" class="nav-link <?php echo (strpos($currentPath, '/reports') === 0) ? 'active' : ''; ?>">
                <i class="fas fa-chart-line" style="width: 20px;"></i> Raporlar (Admin)
            </a>
        </li>
        <?php endif; ?>
    </ul>
</aside>
