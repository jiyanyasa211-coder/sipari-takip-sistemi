<!-- views/couriers/index.php -->
<div class="header">
    <h2 class="page-title"><i class="fas fa-biking"></i> Kuryeler</h2>
    <button class="btn btn-primary" onclick="document.getElementById('addModal').classList.add('active')"><i class="fas fa-plus"></i> Yeni Kurye</button>
</div>

<div class="glass table-container" style="max-width: 800px;">
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Ad Soyad</th>
                <th>Telefon</th>
                <th>Durum</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($couriers as $courier): ?>
            <tr>
                <td><?php echo $courier['id']; ?></td>
                <td><strong><?php echo $courier['full_name']; ?></strong></td>
                <td><?php echo $courier['phone']; ?></td>
                <td>
                    <?php if($courier['status'] == 'active'): ?>
                        <span class="badge" style="background: rgba(16, 185, 129, 0.2); color: var(--success);">Aktif</span>
                    <?php else: ?>
                        <span class="badge" style="background: rgba(239, 68, 68, 0.2); color: var(--danger);">Pasif</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Yeni Kurye Modal -->
<div id="addModal" class="modal">
    <div class="modal-content glass">
        <h3 style="margin-bottom: 20px;">Yeni Kurye Ekle</h3>
        <form action="<?php echo BASE_URL; ?>/couriers/store" method="POST">
            <div class="form-group">
                <label class="form-label">Ad Soyad</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Telefon</label>
                <input type="text" name="phone" class="form-control" required>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end; margin-top: 20px;">
                <button type="button" class="btn" onclick="document.getElementById('addModal').classList.remove('active')" style="background: rgba(255,255,255,0.1); color: white;">İptal</button>
                <button type="submit" class="btn btn-primary">Kaydet</button>
            </div>
        </form>
    </div>
</div>
