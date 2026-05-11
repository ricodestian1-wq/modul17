<?php
require_once "auth.php";
requireLogin();
require_once "koneksi.php";

// Pencarian
$search = trim($_GET['search'] ?? '');
$where  = '';
$params = [];
$types  = '';

if ($search !== '') {
    $where    = "WHERE title LIKE ? OR author LIKE ?";
    $like     = "%$search%";
    $params   = [$like, $like];
    $types    = 'ss';
}

$sql    = "SELECT * FROM news $where ORDER BY id DESC";
$stmt   = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
$total  = $result->num_rows;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Berita - Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --ink:    #0f0f1a;
            --ink2:   #1a1a2e;
            --accent: #e63946;
            --gold:   #f4a261;
            --cream:  #fef9ef;
            --soft:   #f8f5f0;
            --muted:  #6c757d;
            --border: rgba(0,0,0,0.08);
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--soft);
            color: #333;
            min-height: 100vh;
        }

        /* ===== NAVBAR ===== */
        #mainNavbar {
            background: var(--ink2) !important;
            border-bottom: 2px solid var(--accent);
            padding: 0.75rem 0;
        }
        .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.4rem; }
        .nav-link { color: rgba(255,255,255,0.7) !important; transition: color 0.2s; font-size: 0.9rem; }
        .nav-link:hover, .nav-link.active { color: #fff !important; }
        .nav-link.active { font-weight: 600; }

        .user-avatar {
            width: 34px; height: 34px;
            background: var(--accent);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #fff; font-size: 0.85rem;
        }

        .level-badge {
            font-size: 0.68rem;
            padding: 1px 6px;
            border-radius: 10px;
            font-weight: 600;
        }
        .badge-admin { background: rgba(230,57,70,0.2); color: #ff6b6b; }
        .badge-user  { background: rgba(244,162,97,0.2); color: #f4a261; }

        /* ===== HERO SECTION ===== */
        .hero-section {
            background: linear-gradient(135deg, var(--ink2) 0%, #2d1b4e 100%);
            padding: 3rem 0 2rem;
            position: relative;
            overflow: hidden;
        }
        .hero-section::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 60px;
            background: var(--soft);
            clip-path: ellipse(60% 100% at 50% 100%);
        }
        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 900;
            color: var(--cream);
            line-height: 1.1;
        }
        .hero-title span { color: var(--accent); }
        .hero-subtitle { color: rgba(255,255,255,0.6); font-size: 0.95rem; }

        /* ===== SEARCH ===== */
        .search-box {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 50px;
            padding: 10px 20px;
            color: #fff;
            max-width: 400px;
            backdrop-filter: blur(10px);
        }
        .search-box::placeholder { color: rgba(255,255,255,0.4); }
        .search-box:focus {
            background: rgba(255,255,255,0.15);
            border-color: var(--accent);
            outline: none;
            box-shadow: 0 0 0 3px rgba(230,57,70,0.2);
            color: #fff;
        }
        .btn-search {
            background: var(--accent);
            border: none;
            border-radius: 50px;
            padding: 10px 20px;
            color: #fff;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* ===== STATS BAR ===== */
        .stats-bar {
            background: #fff;
            border-radius: 16px;
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 20px rgba(0,0,0,0.06);
            margin-bottom: 2rem;
        }
        .stat-item { text-align: center; }
        .stat-num {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--accent);
            line-height: 1;
        }
        .stat-label { font-size: 0.75rem; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; }

        /* ===== NEWS CARDS ===== */
        .news-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.06);
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid var(--border);
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .news-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }

        .news-card-img {
            position: relative;
            height: 200px;
            overflow: hidden;
        }
        .news-card-img img {
            width: 100%; height: 100%;
            object-fit: cover;
            transition: transform 0.4s;
        }
        .news-card:hover .news-card-img img { transform: scale(1.05); }

        .news-card-img .date-badge {
            position: absolute;
            top: 12px; left: 12px;
            background: var(--ink2);
            color: #fff;
            font-size: 0.72rem;
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        .news-card-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .author-tag {
            font-size: 0.75rem;
            color: var(--accent);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        .news-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--ink);
            line-height: 1.4;
            margin-bottom: 0.75rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-excerpt {
            font-size: 0.85rem;
            color: #666;
            line-height: 1.6;
            margin-bottom: 1rem;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .btn-detail {
            background: var(--ink2);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-detail:hover { background: var(--accent); color: #fff; }

        .btn-edit {
            background: rgba(244,162,97,0.15);
            color: #c47a2d;
            border: 1px solid rgba(244,162,97,0.4);
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }
        .btn-edit:hover { background: var(--gold); color: #fff; border-color: var(--gold); }

        .btn-delete {
            background: rgba(230,57,70,0.1);
            color: var(--accent);
            border: 1px solid rgba(230,57,70,0.3);
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 0.8rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            cursor: pointer;
        }
        .btn-delete:hover { background: var(--accent); color: #fff; border-color: var(--accent); }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: #fff;
            border-radius: 20px;
        }
        .empty-icon {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1rem;
        }

        /* ===== TABLE VIEW ===== */
        .table-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        }
        .table thead th {
            background: var(--ink2);
            color: rgba(255,255,255,0.85);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            border: none;
            padding: 14px 16px;
        }
        .table tbody td {
            padding: 12px 16px;
            vertical-align: middle;
            border-color: #f0f0f0;
            font-size: 0.875rem;
        }
        .table tbody tr:hover { background: #fafafa; }

        .thumb-img {
            width: 60px; height: 45px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* ===== FAB ===== */
        .fab-btn {
            position: fixed;
            bottom: 30px; right: 30px;
            width: 56px; height: 56px;
            background: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.4rem;
            text-decoration: none;
            box-shadow: 0 6px 25px rgba(230,57,70,0.5);
            transition: all 0.3s;
            z-index: 999;
        }
        .fab-btn:hover {
            transform: scale(1.1) rotate(45deg);
            color: #fff;
        }

        /* ===== VIEW TOGGLE ===== */
        .view-toggle .btn { border-radius: 8px; font-size: 0.875rem; }

        /* ===== FOOTER ===== */
        footer {
            background: var(--ink2);
            color: rgba(255,255,255,0.5);
            text-align: center;
            padding: 1.5rem;
            font-size: 0.8rem;
            margin-top: 4rem;
        }

        /* Animations */
        .news-card { animation: cardIn 0.4s ease both; }
        @keyframes cardIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .news-card:nth-child(1) { animation-delay: 0.05s; }
        .news-card:nth-child(2) { animation-delay: 0.1s; }
        .news-card:nth-child(3) { animation-delay: 0.15s; }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<!-- Hero -->
<div class="hero-section">
    <div class="container pb-5">
        <div class="row align-items-center g-4">
            <div class="col-md-7">
                <div class="hero-title">Daftar <span>Berita</span><br>Terkini</div>
                <p class="hero-subtitle mt-2">Kelola dan baca berita terbaru dari seluruh redaksi</p>
            </div>
            <div class="col-md-5">
                <form method="GET" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control search-box flex-grow-1"
                           placeholder="&#x1F50D; Cari judul atau author..."
                           value="<?= htmlspecialchars($search) ?>">
                    <button type="submit" class="btn btn-search">Cari</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container mt-4">

    <!-- Stats -->
    <div class="stats-bar d-flex justify-content-around flex-wrap gap-3">
        <div class="stat-item">
            <div class="stat-num"><?= $total ?></div>
            <div class="stat-label">Total Berita</div>
        </div>
        <div class="stat-item">
            <div class="stat-num"><?= isAdmin() ? '✓' : '✗' ?></div>
            <div class="stat-label">Akses Admin</div>
        </div>
        <div class="stat-item">
            <div class="stat-num"><?= date('d') ?></div>
            <div class="stat-label">Hari Ini (<?= date('M Y') ?>)</div>
        </div>
        <?php if (isAdmin()): ?>
        <div class="stat-item">
            <a href="form_upload.php" class="btn btn-danger btn-sm rounded-pill px-4">
                <i class="bi bi-plus me-1"></i>Tambah Berita
            </a>
        </div>
        <?php endif; ?>
    </div>

    <?php if ($search): ?>
    <div class="mb-3">
        <small class="text-muted">
            Hasil pencarian "<strong><?= htmlspecialchars($search) ?></strong>": 
            <strong><?= $total ?></strong> berita ditemukan.
            <a href="index.php" class="ms-2 text-danger">× Hapus filter</a>
        </small>
    </div>
    <?php endif; ?>

    <!-- View Toggle -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0 fw-semibold" style="font-family: 'Playfair Display', serif;">
            <?= $search ? 'Hasil Pencarian' : 'Semua Berita' ?>
        </h5>
        <div class="view-toggle btn-group">
            <button class="btn btn-outline-secondary btn-sm active" id="btnGrid" onclick="setView('grid')">
                <i class="bi bi-grid-3x3-gap"></i>
            </button>
            <button class="btn btn-outline-secondary btn-sm" id="btnTable" onclick="setView('table')">
                <i class="bi bi-list-ul"></i>
            </button>
        </div>
    </div>

    <?php if ($total === 0): ?>
    <!-- Empty State -->
    <div class="empty-state">
        <div class="empty-icon"><i class="bi bi-newspaper"></i></div>
        <h4 style="font-family: 'Playfair Display', serif;">Belum Ada Berita</h4>
        <p class="text-muted">
            <?= $search ? 'Tidak ada berita yang cocok dengan pencarian.' : 'Belum ada berita yang ditambahkan.' ?>
        </p>
        <?php if (isAdmin()): ?>
        <a href="form_upload.php" class="btn btn-danger rounded-pill px-4 mt-2">
            <i class="bi bi-plus me-2"></i>Tambah Berita Pertama
        </a>
        <?php endif; ?>
    </div>

    <?php else: ?>

    <!-- GRID VIEW -->
    <div id="gridView" class="row g-4">
        <?php
        $allNews = $result->fetch_all(MYSQLI_ASSOC);
        foreach ($allNews as $row):
        ?>
        <div class="col-sm-6 col-lg-4 d-flex">
            <div class="news-card w-100">
                <div class="news-card-img">
                    <img src="upload/<?= htmlspecialchars($row['image']) ?>"
                         alt="<?= htmlspecialchars($row['title']) ?>"
                         onerror="this.src='https://via.placeholder.com/400x200/1a1a2e/ffffff?text=No+Image'">
                    <span class="date-badge">
                        <i class="bi bi-calendar3 me-1"></i><?= date('d M Y', strtotime($row['date'])) ?>
                    </span>
                </div>
                <div class="news-card-body">
                    <div class="author-tag"><i class="bi bi-pen me-1"></i><?= htmlspecialchars($row['author']) ?></div>
                    <h3 class="news-title"><?= htmlspecialchars($row['title']) ?></h3>
                    <p class="news-excerpt"><?= htmlspecialchars(strip_tags(substr($row['content'], 0, 150))) ?>...</p>
                    <div class="card-actions">
                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn-detail">
                            <i class="bi bi-eye me-1"></i>Detail
                        </a>
                        <?php if (isAdmin()): ?>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">
                            <i class="bi bi-pencil me-1"></i>Edit
                        </a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-delete"
                           onclick="return confirm('Yakin ingin menghapus berita ini?')">
                            <i class="bi bi-trash me-1"></i>Hapus
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- TABLE VIEW -->
    <div id="tableView" class="table-card" style="display:none;">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th style="width:40px">No</th>
                    <th>Judul</th>
                    <th>Konten</th>
                    <th>Author</th>
                    <th>Gambar</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($allNews as $i => $row): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td style="max-width:200px">
                        <strong><?= htmlspecialchars($row['title']) ?></strong>
                    </td>
                    <td style="max-width:250px">
                        <span class="text-muted"><?= htmlspecialchars(strip_tags(substr($row['content'], 0, 80))) ?>...</span>
                    </td>
                    <td>
                        <span class="badge" style="background: rgba(230,57,70,0.1); color:var(--accent); font-size:0.78rem">
                            <?= htmlspecialchars($row['author']) ?>
                        </span>
                    </td>
                    <td>
                        <img src="upload/<?= htmlspecialchars($row['image']) ?>"
                             class="thumb-img"
                             alt="img"
                             onerror="this.src='https://via.placeholder.com/60x45/1a1a2e/ffffff?text=No'">
                    </td>
                    <td style="white-space:nowrap; font-size:0.8rem; color:var(--muted)">
                        <?= date('d/m/Y', strtotime($row['date'])) ?>
                    </td>
                    <td>
                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn-detail me-1" style="padding:4px 10px; font-size:0.75rem">
                            <i class="bi bi-eye"></i>
                        </a>
                        <?php if (isAdmin()): ?>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit me-1" style="padding:4px 10px; font-size:0.75rem">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" class="btn-delete"
                           onclick="return confirm('Yakin hapus?')"
                           style="padding:4px 10px; font-size:0.75rem">
                            <i class="bi bi-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php endif; ?>
</div>

<?php if (isAdmin()): ?>
<a href="form_upload.php" class="fab-btn" title="Tambah Berita">
    <i class="bi bi-plus-lg"></i>
</a>
<?php endif; ?>

<footer>
    <p>© <?= date('Y') ?> Portal Berita · Sistem Manajemen Berita dengan PHP & MySQL</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function setView(view) {
    const grid  = document.getElementById('gridView');
    const table = document.getElementById('tableView');
    const btnG  = document.getElementById('btnGrid');
    const btnT  = document.getElementById('btnTable');

    if (view === 'grid') {
        grid.style.display  = '';
        table.style.display = 'none';
        btnG.classList.add('active');
        btnT.classList.remove('active');
        localStorage.setItem('newsView', 'grid');
    } else {
        grid.style.display  = 'none';
        table.style.display = '';
        btnT.classList.add('active');
        btnG.classList.remove('active');
        localStorage.setItem('newsView', 'table');
    }
}

// Restore last view preference
const savedView = localStorage.getItem('newsView') || 'grid';
setView(savedView);
</script>
</body>
</html>
