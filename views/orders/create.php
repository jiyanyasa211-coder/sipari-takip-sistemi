<!-- views/orders/create.php -->
<div class="page-actions">
    <div>
        <h2 class="page-title"><i class="fas fa-plus-circle"></i> Yeni Sipariş Oluştur</h2>
        <p class="page-subtitle">Müşteri, kurye ve ürün bilgilerini tek akışta girerek siparişi tamamlayın.</p>
    </div>
</div>

<div class="glass panel create-order-panel">
    <form action="<?php echo BASE_URL; ?>/orders/store" method="POST">
        <div class="form-grid">
            <div class="section-card">
                <h3 class="section-title" style="margin-bottom: 16px;"><i class="fas fa-info-circle" style="color: var(--accent-color);"></i> Genel Bilgiler</h3>

                <div class="form-group">
                    <label class="form-label">Sipariş Türü</label>
                    <select name="order_type" id="order_type" class="form-control">
                        <option value="delivery">Paket Servis</option>
                        <option value="pickup">Gel-Al</option>
                    </select>
                </div>

                <div id="delivery_fields">
                    <div class="form-group" style="position: relative;">
                        <label class="form-label">Müşteri Ara (Telefon / İsim)</label>
                        <input type="text" id="customer_phone_search" class="form-control" placeholder="Örn: 0555...">
                        <input type="hidden" name="customer_id" id="customer_id">
                        <div id="customer_search_results" style="display: none; position: absolute; width: 100%; background: white; border: 1px solid var(--border-color); border-radius: 12px; z-index: 10; max-height: 220px; overflow-y: auto; padding: 8px; margin-top: 6px; box-shadow: var(--shadow-soft);"></div>
                    </div>

                    <div id="new_customer_fields" style="display: none; background: var(--accent-soft); padding: 16px; border-radius: 12px; margin-bottom: 20px; border: 1px solid rgba(37, 99, 235, 0.16);">
                        <h4 style="margin-bottom: 10px; font-size: 0.95rem; color: var(--accent-color);">Yeni Müşteri Kaydı</h4>
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                            <input type="text" name="new_customer_fname" class="form-control" placeholder="Ad">
                            <input type="text" name="new_customer_lname" class="form-control" placeholder="Soyad">
                        </div>
                        <input type="text" name="new_customer_phone" id="new_customer_phone" class="form-control" placeholder="Telefon" style="margin-top: 10px;">
                        <textarea name="new_customer_address" class="form-control" placeholder="Açık Adres" style="margin-top: 10px; height: 70px;"></textarea>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kurye Ata (Opsiyonel)</label>
                        <select name="courier_id" class="form-control">
                            <option value="">-- Kurye Seç --</option>
                            <?php foreach($couriers as $courier): ?>
                                <option value="<?php echo $courier['id']; ?>"><?php echo $courier['full_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Ödeme Yöntemi</label>
                    <select name="payment_method" class="form-control">
                        <option value="cash">Nakit</option>
                        <option value="credit_card">Kredi Kartı</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Ödeme Durumu</label>
                    <select name="payment_status" id="payment_status" class="form-control" onchange="calculateTotal()">
                        <option value="paid">Ödendi</option>
                        <option value="unpaid">Ödenmedi</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Sipariş Notu</label>
                    <textarea name="note" class="form-control" rows="3" placeholder="Müşteri notu..."></textarea>
                </div>
            </div>

            <div>
                <div class="section-card">
                    <h3 class="section-title" style="margin-bottom: 16px;"><i class="fas fa-box" style="color: var(--success);"></i> Sipariş Kalemleri</h3>

                    <div id="products_container">
                        <?php foreach($products as $product): ?>
                        <div class="product-row">
                            <div class="product-info">
                                <div class="product-name"><?php echo $product['name']; ?></div>
                                <div class="product-price"><?php echo $product['price']; ?> ₺</div>
                                <input type="hidden" name="product_id[]" value="<?php echo $product['id']; ?>">
                                <input type="hidden" name="unit_price[]" class="product-price-input" value="<?php echo $product['price']; ?>">
                            </div>
                            <div style="width: 100px;">
                                <input type="number" name="quantity[]" class="form-control product-qty" value="0" min="0" style="padding: 8px;" oninput="calculateTotal()" onchange="calculateTotal()">
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="order-summary-card" style="margin-top: 18px;">
                    <div class="summary-row">
                        <span>Toplam Tutar</span>
                        <strong id="total_display">0.00 ₺</strong>
                    </div>
                    <div class="summary-row" style="margin-top: 8px;">
                        <span>Ödenen Tutar</span>
                        <strong id="paid_display">0.00 ₺</strong>
                    </div>
                    <input type="hidden" name="total_amount" id="total_amount" value="0">
                    <input type="hidden" name="payment_amount" id="payment_amount" value="0">
                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 16px; padding: 14px 16px;">
                        <i class="fas fa-check-circle"></i> Siparişi Tamamla
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
