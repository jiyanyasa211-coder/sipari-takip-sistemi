<!-- views/dashboard/index.php -->
<div class="dashboard-grid">
    <div class="glass stat-card">
        <div class="stat-card-title">Bugünkü Siparişler</div>
        <div class="stat-card-value"><?php echo $stats['today_orders']; ?></div>
        <div class="stat-card-meta">Günlük işlem hacmi</div>
    </div>

    <div class="glass stat-card">
        <div class="stat-card-title">Bugünkü Kasaya Girecek Tutar</div>
        <div class="stat-card-value" style="color: var(--success);"><?php echo number_format($stats['today_earnings'], 2); ?> ₺</div>
        <div class="stat-card-meta">Günlük tahsilat ve kasa girişi</div>
    </div>

    <div class="glass stat-card">
        <div class="stat-card-title">Aktif Siparişler</div>
        <div class="stat-card-value" style="color: var(--warning);"><?php echo $stats['active_orders']; ?></div>
        <div class="stat-card-meta">Devam eden görevler</div>
    </div>

    <div class="glass stat-card">
        <div class="stat-card-title">Toplam Siparişler</div>
        <div class="stat-card-value" style="color: var(--accent-color);"><?php echo isset($stats['total_orders_all_time']) ? $stats['total_orders_all_time'] : 0; ?></div>
        <div class="stat-card-meta">Bugüne kadar kaydedilen toplam sipariş</div>
    </div>
</div>

<div class="glass dashboard-hero">
    <div class="hero-copy">
        <div class="eyebrow">Operasyon Özeti</div>
        <h3>Bugünün sipariş akışını saniyeler içinde kontrol edin.</h3>
        <p>Bekleyen, hazırlanan, teslim edilen ve toplam sipariş bilgilerini tek görsel özet üzerinden takip edin; günlük kasa girişi ve operasyon durumu patrona güvenilir rapor sunar.</p>
    </div>
    <div class="quick-actions">
        <a href="<?php echo BASE_URL; ?>/orders/create" class="btn btn-primary"><i class="fas fa-plus"></i> Yeni Sipariş</a>
        <a href="<?php echo BASE_URL; ?>/orders" class="btn btn-secondary"><i class="fas fa-list"></i> Tüm Siparişler</a>
    </div>
</div>

<div class="dashboard-grid" style="margin-top: 20px;">
    <div class="glass stat-card">
        <div class="stat-card-title">Hazırlanıyor</div>
        <div class="stat-card-value" style="color: var(--accent-color);"><?php echo isset($stats['preparing_orders']) ? $stats['preparing_orders'] : 0; ?></div>
        <div class="stat-card-meta">Şu anda hazırlanan siparişler</div>
    </div>
    <div class="glass stat-card">
        <div class="stat-card-title">Yolda</div>
        <div class="stat-card-value" style="color: #7c3aed;"><?php echo isset($stats['onway_orders']) ? $stats['onway_orders'] : 0; ?></div>
        <div class="stat-card-meta">Kurye tarafından taşınanlar</div>
    </div>
    <div class="glass stat-card">
        <div class="stat-card-title">Teslim Edilen</div>
        <div class="stat-card-value" style="color: var(--success);"><?php echo isset($stats['delivered_orders']) ? $stats['delivered_orders'] : 0; ?></div>
        <div class="stat-card-meta">Bugün tamamlanan görevler</div>
    </div>
</div>

<div class="glass panel">
    <div class="panel-head">
        <div>
            <h3 class="section-title"><i class="fas fa-clock" style="color: var(--warning);"></i> Devam Eden Siparişler</h3>
            <p class="section-copy">Güncel teslim süreçlerini takip etmek için en önemli siparişler burada listelenir.</p>
        </div>
        <div class="chip"><i class="fas fa-bolt"></i> Canlı takip</div>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>#ID</th>
                    <th>Müşteri</th>
                    <th>Tutar</th>
                    <th>Tür</th>
                    <th>Durum</th>
                    <th>Zaman</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($activeOrders)): ?>
                <tr>
                    <td colspan="7">
                        <div class="empty-state">Aktif sipariş bulunmuyor.</div>
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach($activeOrders as $order): ?>
                    <?php
                        $created = strtotime($order['created_at']);
                        $now = time();
                        $diffMinutes = round(abs($now - $created) / 60, 2);
                        $isDelayed = $diffMinutes > 30;
                    ?>
                    <tr style="<?php echo $isDelayed ? 'background-color: rgba(239, 68, 68, 0.06);' : ''; ?>">
                        <td><strong>#<?php echo $order['id']; ?></strong></td>
                        <td><?php echo $order['customer_name'] ? $order['customer_name'] : 'Gel-Al Müşterisi'; ?></td>
                        <td><?php echo number_format($order['total_amount'], 2); ?> ₺</td>
                        <td>
                            <?php if($order['order_type'] == 'delivery'): ?>
                                <i class="fas fa-motorcycle"></i> Paket
                            <?php else: ?>
                                <i class="fas fa-walking"></i> Gel-Al
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge <?php echo $order['status']; ?>">
                                <?php
                                    $statuses = ['pending' => 'Bekliyor', 'preparing' => 'Hazırlanıyor', 'on_way' => 'Yolda', 'delivered' => 'Teslim Edildi'];
                                    echo $statuses[$order['status']];
                                ?>
                            </span>
                        </td>
                        <td>
                            <?php echo date('H:i', strtotime($order['created_at'])); ?>
                            <small style="color: <?php echo $isDelayed ? 'var(--danger)' : 'var(--text-secondary)'; ?>; display: block; margin-top: 4px;">
                                (<?php echo floor($diffMinutes); ?> dk önce)
                            </small>
                        </td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>/orders/show?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">Detay</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
