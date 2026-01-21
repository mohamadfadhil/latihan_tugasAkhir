<?php
$title = "Tambah Absensi";
$active = "absensi";
ob_start();
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-6 mx-auto">
            <div class="card card-custom">
                <div class="card-body">
                    <h4 class="card-title mb-4"><i class="bi bi-calendar-plus"></i> Tambah Data Absensi</h4>
                    
                    <form method="POST" action="index.php?page=absensi&action=create">
                        <div class="mb-3">
                            <label for="user_id" class="form-label">Santri/User</label>
                            <select class="form-select" id="user_id" name="user_id" required>
                                <option value="">Pilih User</option>
                                <?php foreach ($users as $user): ?>
                                <?php if ($user['role'] == 'santri'): ?>
                                <option value="<?= $user['id'] ?>">
                                    <?= htmlspecialchars($user['nama']) ?> (<?= $user['nip'] ?>)
                                </option>
                                <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="tanggal" class="form-label">Tanggal</label>
                            <input type="date" class="form-control" id="tanggal" name="tanggal" 
                                   value="<?= date('Y-m-d') ?>" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jam_masuk" class="form-label">Jam Masuk</label>
                                <input type="time" class="form-control" id="jam_masuk" name="jam_masuk" 
                                       value="08:00" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="jam_keluar" class="form-label">Jam Keluar</label>
                                <input type="time" class="form-control" id="jam_keluar" name="jam_keluar" 
                                       value="16:00" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            <select class="form-select" id="keterangan" name="keterangan" required>
                                <option value="hadir">Hadir</option>
                                <option value="sakit">Sakit</option>
                                <option value="izin">Izin</option>
                                <option value="alpha">Alpha</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="index.php?page=absensi" class="btn btn-secondary me-md-2">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layout.php';
?>