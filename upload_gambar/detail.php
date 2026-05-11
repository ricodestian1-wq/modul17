<?php
require_once "auth.php";
requireLogin();
require_once "koneksi.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$news   = $result->fetch_assoc();

if (!$news) {
    header("Location: index.php");
    exit;
}

// Berita prev & next
$prev = $conn->query("SELECT id, title FROM news WHERE id < $id ORDER BY id DESC LIMIT 1")->fetch_assoc();
$next = $conn->query("SELECT id, title FROM news WHERE id > $id ORDER BY id ASC  LIMIT 1")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($news['title']) ?> - Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&family=DM+Serif+Display&display=swap" rel="stylesheet">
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
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--soft); }

        #mainNavbar { background: var(--ink2) !important; border-bottom: 2px solid var(--accent); padding: 0.75rem 0; }
        .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.4rem; }
        .nav-link { color: rgba(255,255,255,0.7) !important; }
        .nav-link:hover, .nav-link.active { color: #fff !important; }
        .user-avatar { width: 34px; height: 34px; background: var(--accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #fff; font-size: 0.85rem; }
        .level-badge { font-size: 0.68rem; padding: 1px 6px; border-radius: 10px; font-weight: 600; }
        .badge-admin { background: rgba(230,57,70,0.2); color: #ff6b6b; }
        .badge-user  { background: rgba(244,162,97,0.2); color: #f4a261; }

        /* Article */
        .article-wrapper {
            max-width: 780px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        .article-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .meta-tag {
            font-size: 0.78rem;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tag-author { background: rgba(230,57,70,0.1); color: var(--accent); }
        .tag-date   { background: rgba(0,0,0,0.06); color: var(--muted); }

        .article-title {
            font-family: 'Playfair Display', serif;
            font-size: clamp(1.8rem, 4vw, 2.8rem);
            font-weight: 900;
            line-height: 1.2;
            color: var(--ink);
            margin-bottom: 1.5rem;
        }

        .article-hero {
            width: 100%;
            border-radius: 20px;
            max-height: 480px;
            object-fit: cover;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            margin-bottom: 2rem;
        }

        .article-body {
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 2px 20px rgba(0,0,0,0.06);
            font-size: 1.05rem;
            line-height: 1.85;
            color: #333;
        }

        .article-actions {
            display: flex;
            gap: 10px;
            margin: 2rem 0 1rem;
            flex-wrap: wrap;
        }

        .btn-back  { background: var(--ink2); color: #fff; border: none; border-radius: 10px; padding: 10px 20px; font-size: 0.875rem; font-weight: 600; text-decoration: none; transition: all 0.2s; }
        .btn-back:hover { background: var(--accent); color: #fff; }

        .btn-edit-lg  { background: rgba(244,162,97,0.15); color: #c47a2d; border: 1px solid rgba(244,162,97,0.4); border-radius: 10px; padding: 10px 20px; font-size: 0.875rem; font-weight: 600; text-decoration: none; transition: all 0.2s; }
        .btn-edit-lg:hover { background: var(--gold); color: #fff; border-color: var(--gold); }

        .btn-delete-lg { background: rgba(230,57,70,0.1); color: var(--accent); border: 1px solid rgba(230,57,70,0.3); border-radius: 10px; padding: 10px 20px; font-size: 0.875rem; font-weight: 600; text-decoration: none; transition: all 0.2s; cursor: pointer; }
        .btn-delete-lg:hover { background: var(--accent); color: #fff; border-color: var(--accent); }

        /* Navigation prev/next */
        .article-nav {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }
        .nav-article {
            flex: 1;
            background: #fff;
            border-radius: 14px;
            padding: 1rem 1.25rem;
            box-shadow: 0 2px 15px rgba(0,0,0,0.06);
            text-decoration: none;
            transition: all 0.2s;
            border: 1px solid rgba(0,0,0,0.06);
        }
        .nav-article:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .nav-article-label { font-size: 0.72rem; text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 4px; }
        .nav-article-title { font-family: 'Playfair Display', serif; font-size: 0.9rem; color: var(--ink); font-weight: 700; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .nav-prev { text-align: left; }
        .nav-next { text-align: right; }

        footer { background: var(--ink2); color: rgba(255,255,255,0.5); text-align: center; padding: 1.5rem; font-size: 0.8rem; margin-top: 4rem; }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="article-wrapper">

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb" style="font-size:0.8rem; background:none; padding:0">
            <li class="breadcrumb-item"><a href="index.php" class="text-decoration-none" style="color:var(--accent)">Beranda</a></li>
            <li class="breadcrumb-item active text-muted">Detail Berita</li>
        </ol>
    </nav>

    <!-- Meta -->
    <div class="article-meta">
        <span class="meta-tag tag-author">
            <i class="bi bi-pen me-1"></i><?= htmlspecialchars($news['author']) ?>
        </span>
        <span class="meta-tag tag-date">
            <i class="bi bi-calendar3 me-1"></i><?= date('d F Y, H:i', strtotime($news['date'])) ?> WIB
        </span>
        <span class="meta-tag tag-date">
            <i class="bi bi-hash me-1"></i>ID <?= $news['id'] ?>
        </span>
    </div>

    <!-- Title -->
    <h1 class="article-title"><?= htmlspecialchars($news['title']) ?></h1>

    <!-- Hero Image -->
    <img src="upload/<?= htmlspecialchars($news['image']) ?>"
         alt="<?= htmlspecialchars($news['title']) ?>"
         class="article-hero"
         onerror="this.src='https://via.placeholder.com/800x400/1a1a2e/ffffff?text=No+Image'">

    <!-- Content -->
    <div class="article-body">
        <?= nl2br(htmlspecialchars($news['content'])) ?>
    </div>

    <!-- Actions -->
    <div class="article-actions">
        <a href="index.php" class="btn-back">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
        <?php if (isAdmin()): ?>
        <a href="edit.php?id=<?= $news['id'] ?>" class="btn-edit-lg">
            <i class="bi bi-pencil-square me-1"></i>Edit Berita
        </a>
        <a href="hapus.php?id=<?= $news['id'] ?>" class="btn-delete-lg"
           onclick="return confirm('Yakin ingin menghapus berita ini?')">
            <i class="bi bi-trash me-1"></i>Hapus Berita
        </a>
        <?php endif; ?>
    </div>

    <!-- Prev / Next Navigation -->
    <?php if ($prev || $next): ?>
    <div class="article-nav">
        <?php if ($prev): ?>
        <a href="detail.php?id=<?= $prev['id'] ?>" class="nav-article nav-prev">
            <div class="nav-article-label"><i class="bi bi-arrow-left me-1"></i>Sebelumnya</div>
            <div class="nav-article-title"><?= htmlspecialchars($prev['title']) ?></div>
        </a>
        <?php else: ?>
        <div class="flex-1"></div>
        <?php endif; ?>

        <?php if ($next): ?>
        <a href="detail.php?id=<?= $next['id'] ?>" class="nav-article nav-next">
            <div class="nav-article-label">Berikutnya <i class="bi bi-arrow-right ms-1"></i></div>
            <div class="nav-article-title"><?= htmlspecialchars($next['title']) ?></div>
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>

</div>

<footer>
    <p>© <?= date('Y') ?> Portal Berita · Sistem Manajemen Berita</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
