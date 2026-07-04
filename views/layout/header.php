<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? $title . ' - ' . APP_NAME : APP_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
    <script>
        const BASE_URL = '<?php echo BASE_URL; ?>';
    </script>
</head>
<body>
    <div class="app-container">
        <?php require_once 'views/layout/sidebar.php'; ?>

        <main class="main-content">
            <header class="header">
                <div>
                    <h1 class="page-title"><?php echo isset($title) ? $title : ''; ?></h1>
                    <p class="page-subtitle">Profesyonel sipariş yönetim paneli</p>
                </div>
                <div class="user-info glass">
                    <span><i class="fas fa-user-circle"></i> <?php echo $_SESSION['user_name']; ?> (<?php echo ucfirst($_SESSION['user_role']); ?>)</span>
                    <a href="<?php echo BASE_URL; ?>/logout" class="btn btn-sm btn-ghost" style="color: var(--danger);"><i class="fas fa-sign-out-alt"></i> Çıkış</a>
                </div>
            </header>
