<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - <?php echo APP_NAME; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-wrapper">
        <div class="glass auth-card">
            <div style="margin-bottom: 30px;">
                <i class="fas fa-motorcycle" style="font-size: 3rem; color: var(--accent-color); margin-bottom: 10px;"></i>
                <h2>Sipariş Takip Sistemi</h2>
                <p style="color: var(--text-secondary); font-size: 0.9rem;">Lütfen giriş yapın</p>
            </div>

            <form action="<?php echo BASE_URL; ?>/login" method="POST">
                <div class="form-group text-left">
                    <label class="form-label" style="text-align: left;"><i class="fas fa-user"></i> Kullanıcı Adı</label>
                    <input type="text" name="username" class="form-control <?php echo (!empty($data['username_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['username']; ?>" placeholder="admin veya kasiyer1">
                    <span style="color: var(--danger); font-size: 0.8rem;"><?php echo $data['username_err']; ?></span>
                </div>
                <div class="form-group text-left">
                    <label class="form-label" style="text-align: left;"><i class="fas fa-lock"></i> Şifre</label>
                    <input type="password" name="password" class="form-control <?php echo (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" value="<?php echo $data['password']; ?>" placeholder="password123">
                    <span style="color: var(--danger); font-size: 0.8rem;"><?php echo $data['password_err']; ?></span>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 12px; margin-top: 10px;">Giriş Yap <i class="fas fa-arrow-right"></i></button>
            </form>
        </div>
    </div>
</body>
</html>
