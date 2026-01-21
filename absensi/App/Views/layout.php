<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistem Absensi' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.8);
            padding: 12px 20px;
            margin: 2px 0;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,.1);
            color: white;
            border-radius: 8px;
        }
        .sidebar .nav-link i {
            margin-right: 10px;
        }
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .content-wrapper {
            background: #f8f9fa;
            min-height: calc(100vh - 70px);
        }
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }
        .card-custom:hover {
            transform: translateY(-5px);
        }
        .stat-card {
            border-left: 5px solid;
            border-radius: 10px;
        }
        .stat-card.hadir { border-color: #28a745; }
        .stat-card.sakit { border-color: #ffc107; }
        .stat-card.izin { border-color: #17a2b8; }
        .stat-card.alpha { border-color: #dc3545; }
    </style>
</head>
<body>
    <?php if (isset($_SESSION['user_id'])): ?>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 col-lg-2 p-0 sidebar d-none d-md-block">
                <div class="p-4">
                    <h4 class="mb-4"><i class="bi bi-calendar-check"></i> Absensi</h4>
                    <p class="text-muted small mb-4">Selamat datang, <?= $_SESSION['nama']; ?></p>
                </div>
                <nav class="nav flex-column px-3">
                    <a class="nav-link <?= $active == 'dashboard' ? 'active' : '' ?>" 
                       href="index.php?page=dashboard">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                    
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                    <a class="nav-link <?= $active == 'users' ? 'active' : '' ?>" 
                       href="index.php?page=users">
                        <i class="bi bi-people"></i> Data User
                    </a>
                    <a class="nav-link <?= $active == 'absensi' ? 'active' : '' ?>" 
                       href="index.php?page=absensi">
                        <i class="bi bi-clipboard-data"></i> Data Absensi
                    </a>
                    <?php else: ?>
                    <a class="nav-link <?= $active == 'absensi' ? 'active' : '' ?>" 
                       href="index.php?page=absensi">
                        <i class="bi bi-clock-history"></i> Histori Absensi
                    </a>
                    <?php endif; ?>
                    
                    <a class="nav-link text-danger" href="index.php?page=login&action=logout">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 col-lg-10 ms-sm-auto px-0">
                <!-- Navbar -->
                <nav class="navbar navbar-expand-lg navbar-custom px-4 py-3">
                    <div class="d-flex justify-content-between w-100">
                        <span class="navbar-brand">
                            <i class="bi bi-list d-inline d-md-none me-2" id="sidebarToggle"></i>
                            <?= $title ?? 'Dashboard' ?>
                        </span>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-primary me-3">
                                <?= ucfirst($_SESSION['role']) ?>
                            </span>
                            <span><?= $_SESSION['nama']; ?></span>
                        </div>
                    </div>
                </nav>

                <!-- Content -->
                <div class="content-wrapper p-4">
                    <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['error'])): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>
                    
                    <?= $content ?? '' ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Sidebar -->
    <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Menu</h5>
            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body">
            <div class="nav flex-column">
                <a class="nav-link" href="index.php?page=dashboard">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
                
                <?php if ($_SESSION['role'] == 'admin'): ?>
                <a class="nav-link" href="index.php?page=users">
                    <i class="bi bi-people"></i> Data User
                </a>
                <a class="nav-link" href="index.php?page=absensi">
                    <i class="bi bi-clipboard-data"></i> Data Absensi
                </a>
                <?php else: ?>
                <a class="nav-link" href="index.php?page=absensi">
                    <i class="bi bi-clock-history"></i> Histori Absensi
                </a>
                <?php endif; ?>
                
                <a class="nav-link text-danger" href="index.php?page=login&action=logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            var offcanvas = new bootstrap.Offcanvas(document.getElementById('mobileSidebar'));
            offcanvas.show();
        });
    </script>
    <?php endif; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</body>
</html>