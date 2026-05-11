<?php
require_once "auth.php";
requireAdmin();
require_once "koneksi.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$news = $stmt->get_result()->fetch_assoc();

if (!$news) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Berita - Portal Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --ink: #0f0f1a; --ink2: #1a1a2e;
            --accent: #e63946; --gold: #f4a261;
            --cream: #fef9ef; --soft: #f8f5f0; --muted: #6c757d;
        }
        body { font-family: 'DM Sans', sans-serif; background: var(--soft); }
        #mainNavbar { background: var(--ink2) !important; border-bottom: 2px solid var(--accent); padding: 0.75rem 0; }
        .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.4rem; }
        .nav-link { color: rgba(255,255,255,0.7) !important; }
        .nav-link:hover, .nav-link.active { color: #fff !important; }
        .user-avatar { width:34px; height:34px; background:var(--accent); border-radius:50%; display:flex; align-items:center; justify-content:center; font-weight:700; color:#fff; font-size:0.85rem; }
        .level-badge { font-size:0.68rem; padding:1px 6px; border-radius:10px; font-weight:600; }
        .badge-admin { background:rgba(230,57,70,0.2); color:#ff6b6b; }
        .badge-user  { background:rgba(244,162,97,0.2); color:#f4a261; }

        .page-header {
            background: linear-gradient(135deg, #16213e 0%, #1a1a2e 100%);
            padding: 2.5rem 0 3.5rem;
            position: relative;
        }
        .page-header::after {
            content:''; position:absolute; bottom:0; left:0; right:0;
            height:50px; background:var(--soft);
            clip-path:ellipse(55% 100% at 50% 100%);
        }
        .page-title { font-family:'Playfair Display',serif; font-size:2rem; color:var(--cream); font-weight:900; }
        .page-title span { color:var(--gold); }

        .form-card { background:#fff; border-radius:20px; padding:2.5rem; box-shadow:0 4px 30px rgba(0,0,0,0.08); margin-top:-1rem; }

        .form-label { font-weight:600; font-size:0.85rem; color:#444; letter-spacing:0.5px; margin-bottom:6px; }
        .form-label .req { color:var(--accent); }
        .form-control { border:2px solid #eee; border-radius:12px; padding:12px 16px; font-family:'DM Sans',sans-serif; transition:all 0.3s; font-size:0.9rem; }
        .form-control:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(230,57,70,0.1); }
        textarea.form-control { resize:vertical; min-height:150px; }

        .current-image-box {
            border: 2px dashed #ddd;
            border-radius: 16px;
            padding: 1rem;
            background: #fafafa;
            margin-bottom: 1rem;
        }
        .current-image-box img {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .current-image-box .img-label {
            font-size: 0.78rem;
            color: var(--muted);
            text-align: center;
            margin-top: 0.5rem;
        }

        .upload-zone { border:2px dashed #ddd; border-radius:16px; padding:1.5rem; text-align:center; cursor:pointer; transition:all 0.3s; background:#fafafa; }
        .upload-zone:hover { border-color:var(--accent); background:rgba(230,57,70,0.03); }
        .upload-zone .upload-icon { font-size:2rem; color:#ccc; }
        .upload-zone p { color:var(--muted); font-size:0.8rem; margin:0.25rem 0 0; }

        #editPreviewContainer { display:none; margin-top:0.75rem; }
        #editPreviewImg { width:100%; max-height:200px; object-fit:cover; border-radius:10px; border:2px solid #eee; }

        .btn-update { background:var(--gold); border:none; border-radius:12px; color:#fff; font-weight:700; padding:13px 28px; transition:all 0.3s; font-size:0.95rem; }
        .btn-update:hover { background:#e08b44; transform:translateY(-2px); box-shadow:0 6px 20px rgba(244,162,97,0.5); color:#fff; }
        .btn-cancel { background:#f0f0f0; border:none; border-radius:12px; color:#555; font-weight:600; padding:13px 20px; transition:all 0.2s; }
        .btn-cancel:hover { background:#e0e0e0; }

        .info-box { background:rgba(244,162,97,0.1); border-left:3px solid var(--gold); border-radius:0 10px 10px 0; padding:0.75rem 1rem; font-size:0.82rem; color:#666; }

        footer { background:var(--ink2); color:rgba(255,255,255,0.5); text-align:center; padding:1.5rem; font-size:0.8rem; margin-top:4rem; }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb" style="font-size:0.8rem">
                <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Beranda</a></li>
                <li class="breadcrumb-item"><a href="detail.php?id=<?= $id ?>" class="text-white-50">Detail</a></li>
                <li class="breadcrumb-item active text-white">Edit Berita</li>
            </ol>
        </nav>
        <h1 class="page-title">Edit <span>Berita</span></h1>
        <p style="color:rgba(255,255,255,0.5); font-size:0.9rem">ID #<?= $id ?> · Perubahan akan langsung tersimpan</p>
    </div>
</div>

<div class="container" style="max-width:800px;">
    <div class="form-card">

        <form action="proses_edit.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id"            value="<?= $id ?>">
            <input type="hidden" name="old_image"     value="<?= htmlspecialchars($news['image']) ?>">

            <div class="mb-4">
                <label class="form-label">Judul Berita <span class="req">*</span></label>
                <input type="text" name="title" class="form-control"
                       value="<?= htmlspecialchars($news['title']) ?>" required maxlength="100">
            </div>

            <div class="mb-4">
                <label class="form-label">Konten Berita <span class="req">*</span></label>
                <textarea name="content" class="form-control" required><?= htmlspecialchars($news['content']) ?></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Nama Author <span class="req">*</span></label>
                <input type="text" name="author" class="form-control"
                       value="<?= htmlspecialchars($news['author']) ?>" required maxlength="50">
            </div>

            <div class="mb-4">
                <label class="form-label">Gambar Berita</label>

                <!-- Gambar saat ini -->
                <div class="current-image-box">
                    <img src="upload/<?= htmlspecialchars($news['image']) ?>"
                         alt="Current"
                         id="currentImg"
                         onerror="this.src='https://via.placeholder.com/400x200/1a1a2e/ffffff?text=No+Image'">
                    <div class="img-label">
                        <i class="bi bi-image me-1"></i>Gambar saat ini: <code><?= htmlspecialchars($news['image']) ?></code>
                    </div>
                </div>

                <div class="info-box mb-3">
                    <i class="bi bi-info-circle me-1"></i>
                    Biarkan kosong jika tidak ingin mengganti gambar. Jika diganti, gambar lama akan otomatis dihapus.
                </div>

                <div class="upload-zone" id="editUploadZone" onclick="document.getElementById('editImageInput').click()">
                    <div class="upload-icon"><i class="bi bi-arrow-repeat"></i></div>
                    <p style="font-weight:600; color:#555">Klik untuk ganti gambar (opsional)</p>
                    <p>Format: JPG, JPEG, PNG, GIF · Maks. 2MB</p>
                </div>

                <input type="file" name="image" id="editImageInput"
                       accept="image/jpg,image/jpeg,image/png,image/gif"
                       style="display:none">

                <div id="editPreviewContainer">
                    <img id="editPreviewImg" src="" alt="Preview baru">
                    <div style="font-size:0.8rem; color:var(--muted); margin-top:4px">
                        <i class="bi bi-check-circle-fill text-success me-1"></i>
                        <span id="editPreviewName"></span>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill ms-2"
                                onclick="clearEditImage()" style="font-size:0.75rem; padding:2px 10px">
                            Batalkan Penggantian
                        </button>
                    </div>
                </div>
            </div>

            <hr style="border-color:#f0f0f0;">

            <div class="d-flex gap-3 justify-content-end mt-4">
                <a href="detail.php?id=<?= $id ?>" class="btn btn-cancel">
                    <i class="bi bi-arrow-left me-1"></i>Batal
                </a>
                <button type="submit" class="btn btn-update">
                    <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<footer>
    <p>© <?= date('Y') ?> Portal Berita · Sistem Manajemen Berita</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('editImageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file terlalu besar! Maksimal 2MB.');
        this.value = '';
        return;
    }
    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('editPreviewImg').src       = e.target.result;
        document.getElementById('editPreviewName').textContent = file.name;
        document.getElementById('editPreviewContainer').style.display = 'block';
        document.getElementById('editUploadZone').style.display = 'none';
        document.getElementById('currentImg').style.opacity = '0.4';
    };
    reader.readAsDataURL(file);
});

function clearEditImage() {
    document.getElementById('editImageInput').value = '';
    document.getElementById('editPreviewContainer').style.display = 'none';
    document.getElementById('editUploadZone').style.display = 'block';
    document.getElementById('currentImg').style.opacity = '1';
}
</script>
</body>
</html>
