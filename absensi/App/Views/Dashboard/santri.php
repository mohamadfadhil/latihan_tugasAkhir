<?php
$title = "Dashboard Santri";
$active = "dashboard";
ob_start();
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h5 class="card-title">Selamat Datang, <?= $_SESSION['nama']; ?>!</h5>
                            <p class="text-muted">Ini adalah ringkasan absensi Anda.</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="btn-group">
                                <a href="index.php?page=absensi" class="btn btn-primary">
                                    <i class="bi bi-clock-history"></i> Lihat Histori Lengkap
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card stat-card hadir">
                <div class="card-body text-center">
                    <h1 class="display-4"><?= $statistik['hadir'] ?? 0 ?></h1>
                    <h6 class="text-muted">Hadir</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card sakit">
                <div class="card-body text-center">
                    <h1 class="display-4"><?= $statistik['sakit'] ?? 0 ?></h1>
                    <h6 class="text-muted">Sakit</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card izin">
                <div class="card-body text-center">
                    <h1 class="display-4"><?= $statistik['izin'] ?? 0 ?></h1>
                    <h6 class="text-muted">Izin</h6>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card stat-card alpha">
                <div class="card-body text-center">
                    <h1 class="display-4"><?= $statistik['alpha'] ?? 0 ?></h1>
                    <h6 class="text-muted">Alpha</h6>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-body">
                    <h5 class="card-title mb-4"><i class="bi bi-calendar-week"></i> Riwayat Absensi Terakhir</h5>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jam Masuk</th>
                                    <th>Jam Keluar</th>
                                    <th>Durasi</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentAbsensi)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data absensi</td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($recentAbsensi as $absensi): ?>
                                <?php
                                $jam_masuk = new DateTime($absensi['jam_masuk']);
                                $jam_keluar = new DateTime($absensi['jam_keluar']);
                                $durasi = $jam_masuk->diff($jam_keluar);
                                ?>
                                <tr>
                                    <td><?= date('d/m/Y', strtotime($absensi['tanggal'])) ?></td>
                                    <td><?= $absensi['jam_masuk'] ?></td>
                                    <td><?= $absensi['jam_keluar'] ?></td>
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
                                        <span class="badge bg-<?= $badgeClass[$absensi['keterangan']] ?>">
                                            <?= ucfirst($absensi['keterangan']) ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../layout.php';
?>