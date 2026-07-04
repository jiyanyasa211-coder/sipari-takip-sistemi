<!-- views/orders/index.php -->
<div class="page-actions">
    <div>
        <h2 class="page-title"><i class="fas fa-list"></i> Tüm Siparişler</h2>
        <p class="page-subtitle">Tüm siparişleri tarih, müşteri ve durum bazında profesyonel bir tabloyla görüntüleyin.</p>
    </div>
    <a href="<?php echo BASE_URL; ?>/orders/create" class="btn btn-primary"><i class="fas fa-plus"></i> Yeni Sipariş</a>
</div>

<div class="glass panel">
    <div class="panel-head">
        <div>
            <h3 class="section-title"><i class="fas fa-clipboard-list"></i> Sipariş Listesi</h3>
            <p class="section-copy">Geçmiş ve aktif siparişlerin tamamı buradadır.</p>
        </div>
        <div class="chip"><i class="fas fa-layer-group"></i> <?php echo count($orders); ?> kayıt</div>
    </div>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Sipariş No</th>
                    <th>Tarih</th>
                    <th>Müşteri</th>
                    <th>Kurye</th>
                    <th>Tutar</th>
                    <th>Durum</th>
                    <th>Kasiyer</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($orders)): ?>
                <tr>
                    <td colspan="8">
                        <div class="empty-state">Henüz sipariş eklenmemiş.</div>
                    </td>
                </tr>
                <?php else: ?>
                    <?php foreach($orders as $order): ?>
                    <tr>
                        <td><strong>#<?php echo $order['id']; ?></strong></td>
                        <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                        <td><?php echo $order['customer_name'] ? $order['customer_name'] : '<em>Gel-Al</em>'; ?></td>
                        <td><?php echo $order['courier_name'] ? $order['courier_name'] : '-'; ?></td>
                        <td><strong><?php echo number_format($order['total_amount'], 2); ?> ₺</strong></td>
                        <td>
                            <span class="badge <?php echo $order['status']; ?>">
                                <?php
                                    $statuses = ['pending' => 'Bekliyor', 'preparing' => 'Hazırlanıyor', 'on_way' => 'Yolda', 'delivered' => 'Teslim Edildi', 'cancelled' => 'İptal'];
                                    echo $statuses[$order['status']];
                                ?>
                            </span>
                        </td>
                        <td><?php echo $order['cashier_name']; ?></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>/orders/show?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-ghost">
                                <i class="fas fa-eye"></i> İncele
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
