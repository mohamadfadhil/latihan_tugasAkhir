<?php
$title = $_SESSION['role'] == 'admin' ? "Data Absensi" : "Histori Absensi";
$active = "absensi";
ob_start();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>
            <i class="bi <?= $_SESSION['role'] == 'admin' ? 'bi-clipboard-data' : 'bi-clock-history' ?>"></i>
            <?= $title ?>
        </h4>
        
        <?php if ($_SESSION['role'] == 'admin'): ?>
        <a href="index.php?page=absensi&action=create" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Absensi
        </a>
        <?php endif; ?>
    </div>

    <div class="card card-custom">
        <div class="card-body">
            <?php if ($_SESSION['role'] == 'admin'): ?>
            <div class="row mb-3">
                <div class="col-md-3">
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari nama...">
                </div>
            </div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                            <th>Nama</th>
                            <?php endif; ?>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Durasi</th>
                            <th>Keterangan</th>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                            <th>Aksi</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody id="absensiTable">
                        <?php if (empty($absensi)): ?>
                        <tr>
                            <td colspan="<?= $_SESSION['role'] == 'admin' ? '7' : '5' ?>" class="text-center">
                                Tidak ada data absensi
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($absensi as $item): ?>
                        <?php
                        $jam_masuk = new DateTime($item['jam_masuk']);
                        $jam_keluar = new DateTime($item['jam_keluar']);
                        $durasi = $jam_masuk->diff($jam_keluar);
                        ?>
                        <tr>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                            <td><?= htmlspecialchars($item['nama']) ?></td>
                            <?php endif; ?>
                            <td><?= date('d/m/Y', strtotime($item['tanggal'])) ?></td>
                            <td><?= $item['jam_masuk'] ?></td>
                            <td><?= $item['jam_keluar'] ?></td>
                            <td><?= $durasi->h ?> jam <?= $durasi->i ?> menit</td>
                            <td>
                                <?php 
                                $badgeClass = [
                                    'hadir' => 'success',
                                    'sakit' => 'warning',
                                    'izin' => 'info',
                                    'alpha' => 'danger'
                                ];
                                ?>
                                <span class="badge bg-<?= $badgeClass[$item['keterangan']] ?>">
                                    <?= ucfirst($item['keterangan']) ?>
                                </span>
                            </td>
                            <?php if ($_SESSION['role'] == 'admin'): ?>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="index.php?page=absensi&action=edit&id=<?= $item['id'] ?>" 
                                       class="btn btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="index.php?page=absensi&action=delete&id=<?= $item['id'] ?>" 
                                       class="btn btn-danger" 
                                       onclick="return confirm('Yakin ingin menghapus absensi ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </div>
                            </td>
                            <?php endif; ?>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php if ($_SESSION['role'] == 'admin'): ?>
<script>
$(document).ready(function() {
    $('#searchInput').on('keyup', function() {
        var value = $(this).val().toLowerCase();
        $('#absensiTable tr').filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
        });
    });
});
</script>
<?php endif; ?>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layout.php';
?>