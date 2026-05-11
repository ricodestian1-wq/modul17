<?php
// navbar.php - Komponen navigasi yang digunakan di semua halaman
$currentUser = getCurrentUser();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="bi bi-newspaper text-danger me-2"></i>
            <span class="fw-bold">Portal<span class="text-danger">Berita</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">
                        <i class="bi bi-house me-1"></i>Beranda
                    </a>
                </li>
                <?php if (isAdmin()): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === 'form_upload.php' ? 'active' : '' ?>" href="form_upload.php">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Berita
                    </a>
                </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center gap-3">
                <!-- User Badge -->
                <div class="d-flex align-items-center gap-2">
                    <div class="user-avatar">
                        <?= strtoupper(substr($currentUser['username'], 0, 1)) ?>
                    </div>
                    <div>
                        <div class="text-white fw-semibold" style="font-size:0.85rem; line-height:1.2">
                            <?= htmlspecialchars($currentUser['username']) ?>
                        </div>
                        <span class="level-badge <?= $currentUser['level'] === 'admin' ? 'badge-admin' : 'badge-user' ?>">
                            <?= $currentUser['level'] === 'admin' ? '⚡ Admin' : '👤 User' ?>
                        </span>
                    </div>
                </div>

                <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </a>
            </div>
        </div>
    </div>
</nav>

<?php if (isset($_GET['error']) && $_GET['error'] === 'akses_ditolak'): ?>
<div class="container mt-3">
    <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
        <i class="bi bi-shield-x me-2"></i>
        <strong>Akses Ditolak!</strong> Anda tidak memiliki izin untuk mengakses halaman tersebut.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
</div>
<?php endif; ?>
