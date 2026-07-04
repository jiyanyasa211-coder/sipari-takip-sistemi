<!-- views/orders/show.php -->
<div class="page-actions">
    <div>
        <h2 class="page-title"><i class="fas fa-file-invoice"></i> Sipariş Detayı: #<?php echo $order['id']; ?></h2>
        <p class="page-subtitle">Sipariş akışını izleyin, durumu güncelleyin ve adisyonu yazdırın.</p>
    </div>
    <div class="quick-actions">
        <a href="<?php echo BASE_URL; ?>/orders" class="btn btn-ghost"><i class="fas fa-arrow-left"></i> Geri</a>
        <button class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Adisyon Yazdır</button>
    </div>
</div>

<div class="form-grid">
    <div>
        <div class="glass panel">
            <div class="panel-head" style="margin-bottom: 14px;">
                <div>
                    <h3 class="section-title"><i class="fas fa-shipping-fast"></i> Sipariş Durumu</h3>
                    <p class="section-copy">Durum güncelleme akışı ile operasyon takibini kolaylaştırın.</p>
                </div>
                <span class="badge <?php echo $order['status']; ?>">
                    <?php
                        $statuses = ['pending' => 'Bekliyor', 'preparing' => 'Hazırlanıyor', 'on_way' => 'Yolda', 'delivered' => 'Teslim Edildi', 'cancelled' => 'İptal'];
                        echo $statuses[$order['status']];
                    ?>
                </span>
            </div>

            <div class="quick-actions" style="margin-bottom: 16px;">
                <?php if($order['status'] != 'cancelled' && $order['status'] != 'delivered'): ?>
                    <?php if($order['status'] == 'pending'): ?>
                        <button class="btn btn-primary" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'preparing')">Hazırlanıyor Yap</button>
                    <?php endif; ?>

                    <?php if($order['status'] == 'preparing' && $order['order_type'] == 'delivery'): ?>
                        <button class="btn btn-primary" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'on_way')">Yola Çıktı İşaretle</button>
                    <?php endif; ?>

                    <button class="btn btn-primary" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'delivered')">Teslim Edildi</button>
                    <button class="btn btn-secondary" style="color: var(--danger); border-color: rgba(239,68,68,0.2);" onclick="updateOrderStatus(<?php echo $order['id']; ?>, 'cancelled')">İptal Et</button>
                <?php endif; ?>
            </div>
        </div>

        <div class="glass panel">
            <h3 class="section-title" style="margin-bottom: 16px;"><i class="fas fa-box-open"></i> Ürünler</h3>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Ürün</th>
                            <th>Birim Fiyat</th>
                            <th>Adet</th>
                            <th style="text-align: right;">Ara Toplam</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($items as $item): ?>
                        <tr>
                            <td><?php echo $item['product_name']; ?></td>
                            <td><?php echo number_format($item['unit_price'], 2); ?> ₺</td>
                            <td><?php echo $item['quantity']; ?></td>
                            <td style="text-align: right;"><strong><?php echo number_format($item['subtotal'], 2); ?> ₺</strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" style="text-align: right; font-size: 1rem; border-top: 1px solid var(--border-color);"><strong>Genel Toplam:</strong></td>
                            <td style="text-align: right; font-size: 1.2rem; color: var(--success); border-top: 1px solid var(--border-color);"><strong><?php echo number_format($order['total_amount'], 2); ?> ₺</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div>
        <div class="glass panel">
            <h3 class="section-title" style="margin-bottom: 16px;"><i class="fas fa-user"></i> Müşteri Bilgileri</h3>
            <?php if($order['customer_name']): ?>
                <div class="info-grid">
                    <div class="info-card">
                        <strong>İsim</strong>
                        <p><?php echo $order['customer_name']; ?></p>
                    </div>
                    <div class="info-card">
                        <strong>Telefon</strong>
                        <p><?php echo $order['customer_phone']; ?></p>
                    </div>
                </div>
                <div class="info-card" style="margin-top: 12px;">
                    <strong>Adres</strong>
                    <p><?php echo nl2br($order['address']); ?></p>
                </div>
            <?php else: ?>
                <div class="empty-state">Gel-Al siparişi, müşteri kaydı yok.</div>
            <?php endif; ?>
        </div>

        <?php if($order['order_type'] == 'delivery'): ?>
        <div class="glass panel">
            <h3 class="section-title" style="margin-bottom: 16px;"><i class="fas fa-biking"></i> Kurye Bilgileri</h3>
            <?php if($order['courier_name']): ?>
                <div class="info-card">
                    <strong>Kurye</strong>
                    <p><?php echo $order['courier_name']; ?></p>
                </div>
                <div class="info-card" style="margin-top: 12px;">
                    <strong>Telefon</strong>
                    <p><?php echo $order['courier_phone']; ?></p>
                </div>
            <?php else: ?>
                <div class="empty-state">Henüz kurye atanmamış.</div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="glass panel">
            <h3 class="section-title" style="margin-bottom: 12px;"><i class="fas fa-sticky-note"></i> Sipariş Notu</h3>
            <p style="line-height: 1.7; color: var(--text-secondary);"><?php echo $order['note'] ? nl2br($order['note']) : '<em>Not eklenmemiş.</em>'; ?></p>
        </div>
    </div>
</div>

<style>
@media print {
    body { background: white; color: black; font-family: monospace; }
    .sidebar, .header, .btn, .badge { display: none !important; }
    .main-content { margin: 0; padding: 0; width: 100%; }
    .glass { background: none; border: none; box-shadow: none; padding: 0; margin-bottom: 10px; }
    .table th, .table td { border-bottom: 1px dashed black; padding: 5px; color: black; }
    h3 { font-size: 1.2rem; border-bottom: 1px dashed black; padding-bottom: 5px; color: black !important; }
}
</style>
