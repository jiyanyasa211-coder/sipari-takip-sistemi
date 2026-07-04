<!-- views/customers/index.php -->
<div class="header">
    <h2 class="page-title"><i class="fas fa-users"></i> Müşteriler</h2>
    <button class="btn btn-primary" onclick="document.getElementById('addModal').classList.add('active')"><i class="fas fa-plus"></i> Yeni Müşteri</button>
</div>

<div class="glass table-container">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ad Soyad</th>
                <th>Telefon</th>
                <th>Adres</th>
                <th>Kayıt Tarihi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($customers as $customer): ?>
            <tr>
                <td><?php echo $customer['id']; ?></td>
                <td><strong><?php echo $customer['first_name'] . ' ' . $customer['last_name']; ?></strong></td>
                <td><?php echo $customer['phone']; ?></td>
                <td><?php echo (strlen($customer['address']) > 40) ? substr($customer['address'], 0, 40) . '...' : $customer['address']; ?></td>
                <td><?php echo date('d.m.Y', strtotime($customer['created_at'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Yeni Müşteri Modal -->
<div id="addModal" class="modal">
    <div class="modal-content glass">
        <h3 style="margin-bottom: 20px;">Yeni Müşteri Ekle</h3>
        <form action="<?php echo BASE_URL; ?>/customers/store" method="POST">
            <div class="form-group">
                <label class="form-label">Ad</label>
                <input type="text" name="first_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Soyad</label>
                <input type="text" name="last_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Telefon</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Açık Adres</label>
                <textarea name="address" class="form-control" rows="3" required></textarea>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" class="btn" onclick="document.getElementById('addModal').classList.remove('active')" style="background: rgba(255,255,255,0.1); color: white;">İptal</button>
                <button type="submit" class="btn btn-primary">Kaydet</button>
            </div>
        </form>
    </div>
</div>
