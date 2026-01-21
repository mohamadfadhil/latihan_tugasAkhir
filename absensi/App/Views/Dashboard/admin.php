<?php
$title = "Dashboard Admin";
$active = "dashboard";
ob_start();
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-graph-up"></i> Statistik Absensi</h5>
                    <div class="row mt-4">
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card hadir">
                                <div class="card-body">
                                    <h6 class="text-muted">Hadir</h6>
                                    <h3><?= $statistik['hadir'] ?? 0 ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card sakit">
                                <div class="card-body">
                                    <h6 class="text-muted">Sakit</h6>
                                    <h3><?= $statistik['sakit'] ?? 0 ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card izin">
                                <div class="card-body">
                                    <h6 class="text-muted">Izin</h6>
                                    <h3><?= $statistik['izin'] ?? 0 ?></h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="card stat-card alpha">
                                <div class="card-body">
                                    <h6 class="text-muted">Alpha</h6>
                                    <h3><?= $statistik['alpha'] ?? 0 ?></h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card card-custom h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title"><i class="bi bi-clock-history"></i> Absensi Terbaru</h5>
                        <a href="index.php?page=absensi" class="btn btn-sm btn-primary">Lihat Semua</a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentAbsensi)): ?>
                                <tr>
                                    <td colspan="3" class="text-center">Tidak ada data absensi</td>
                                </tr>
                                <?php else: ?>
                                <?php foreach ($recentAbsensi as $absensi): ?>
                                <tr>
                                    <td><?= htmlspecialchars($absensi['nama']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($absensi['tanggal'])) ?></td>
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

        <div class="col-md-6 mb-4">
            <div class="card card-custom h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="card-title"><i class="bi bi-person-circle"></i> Informasi Sistem</h5>
                    </div>
                    
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Total Pengguna</span>
                            <span class="badge bg-primary rounded-pill"><?= $totalUsers ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Total Absensi</span>
                            <span class="badge bg-success rounded-pill"><?= $statistik['total'] ?? 0 ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Peran Anda</span>
                            <span class="badge bg-info rounded-pill">Administrator</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>NIP</span>
                            <span class="text-muted"><?= $_SESSION['nip'] ?></span>
                        </div>
                    </div>
                    
                    <div class="mt-4">
                        <h6>Fitur Admin:</h6>
                        <ul class="list-unstyled">
                            <li><i class="bi bi-check-circle text-success me-2"></i> Kelola Data User</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i> Kelola Absensi</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i> Lihat Semua Data</li>
                            <li><i class="bi bi-check-circle text-success me-2"></i> Generate Report</li>
                        </ul>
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