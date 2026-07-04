<!-- views/reports/index.php -->
<div class="header">
    <h2 class="page-title"><i class="fas fa-chart-line"></i> Performans ve Raporlar</h2>
</div>

<!-- Özet Kartları -->
<div class="dashboard-grid">
    <div class="glass stat-card" style="border-top: 4px solid var(--accent-color);">
        <div class="stat-card-title">Bugünkü Toplam Kazanç</div>
        <div class="stat-card-value"><?php echo number_format($stats['today_earnings'], 2); ?> ₺</div>
    </div>
    <div class="glass stat-card" style="border-top: 4px solid var(--success);">
        <div class="stat-card-title">Bugünkü Sipariş Adedi</div>
        <div class="stat-card-value"><?php echo $stats['today_orders']; ?></div>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
    
    <!-- En Çok Sipariş Veren Müşteriler -->
    <div class="glass" style="padding: 24px;">
        <h3 style="margin-bottom: 20px; font-weight: 600;"><i class="fas fa-crown" style="color: #f59e0b;"></i> Sadık Müşteriler (Top 5)</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Müşteri</th>
                    <th>Sipariş</th>
                    <th>Toplam Harcama</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($topCustomers as $cust): ?>
                <tr>
                    <td>
                        <strong><?php echo $cust['first_name'] . ' ' . $cust['last_name']; ?></strong><br>
                        <small style="color: var(--text-secondary);"><?php echo $cust['phone']; ?></small>
                    </td>
                    <td><span class="badge" style="background: rgba(59, 130, 246, 0.2); color: var(--accent-color);"><?php echo $cust['order_count']; ?> Sipariş</span></td>
                    <td><strong><?php echo number_format($cust['total_spent'], 2); ?> ₺</strong></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Kurye Performansı -->
    <div class="glass" style="padding: 24px;">
        <h3 style="margin-bottom: 20px; font-weight: 600;"><i class="fas fa-tachometer-alt" style="color: var(--accent-color);"></i> Günlük Kurye Teslimat Performansı</h3>
        <table class="table">
            <thead>
                <tr>
                    <th>Kurye Adı</th>
                    <th>Bugünkü Teslimat</th>
                    <th>Durum</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($courierPerformance as $perf): ?>
                <tr>
                    <td><strong><?php echo $perf['full_name']; ?></strong></td>
                    <td style="font-size: 1.2rem; font-weight: 600; color: var(--text-primary);"><?php echo $perf['delivery_count']; ?></td>
                    <td>
                        <?php if($perf['delivery_count'] > 10): ?>
                            <i class="fas fa-star" style="color: #f59e0b;"></i> Harika
                        <?php elseif($perf['delivery_count'] > 0): ?>
                            <i class="fas fa-check" style="color: var(--success);"></i> Aktif
                        <?php else: ?>
                            <i class="fas fa-minus" style="color: var(--text-secondary);"></i> Teslimat Yok
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>
