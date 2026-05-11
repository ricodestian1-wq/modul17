<?php
require_once "auth.php";
requireAdmin(); // Hanya admin yang bisa akses
require_once "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Berita - Portal Berita</title>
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
        body { font-family: 'DM Sans', sans-serif; background: var(--soft); }

        #mainNavbar {
            background: var(--ink2) !important;
            border-bottom: 2px solid var(--accent);
            padding: 0.75rem 0;
        }
        .navbar-brand { font-family: 'Playfair Display', serif; font-size: 1.4rem; }
        .nav-link { color: rgba(255,255,255,0.7) !important; }
        .nav-link:hover, .nav-link.active { color: #fff !important; }
        .user-avatar {
            width: 34px; height: 34px;
            background: var(--accent);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: #fff; font-size: 0.85rem;
        }
        .level-badge { font-size: 0.68rem; padding: 1px 6px; border-radius: 10px; font-weight: 600; }
        .badge-admin { background: rgba(230,57,70,0.2); color: #ff6b6b; }
        .badge-user  { background: rgba(244,162,97,0.2); color: #f4a261; }

        .page-header {
            background: linear-gradient(135deg, var(--ink2) 0%, #16213e 100%);
            padding: 2.5rem 0 3.5rem;
            position: relative;
            overflow: hidden;
        }
        .page-header::after {
            content: '';
            position: absolute; bottom: 0; left: 0; right: 0;
            height: 50px;
            background: var(--soft);
            clip-path: ellipse(55% 100% at 50% 100%);
        }
        .page-header-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--cream);
            font-weight: 900;
        }
        .page-header-title span { color: var(--accent); }

        .form-card {
            background: #fff;
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 4px 30px rgba(0,0,0,0.08);
            margin-top: -1rem;
            position: relative;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #444;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .form-label .req { color: var(--accent); }

        .form-control, .form-select {
            border: 2px solid #eee;
            border-radius: 12px;
            padding: 12px 16px;
            font-family: 'DM Sans', sans-serif;
            transition: border-color 0.3s, box-shadow 0.3s;
            font-size: 0.9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(230,57,70,0.1);
        }
        textarea.form-control { resize: vertical; min-height: 150px; }

        .upload-zone {
            border: 2px dashed #ddd;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #fafafa;
        }
        .upload-zone:hover, .upload-zone.dragover {
            border-color: var(--accent);
            background: rgba(230,57,70,0.03);
        }
        .upload-zone .upload-icon {
            font-size: 2.5rem;
            color: #ccc;
            margin-bottom: 0.5rem;
        }
        .upload-zone p { color: var(--muted); font-size: 0.875rem; margin: 0; }
        .upload-zone strong { color: var(--accent); }

        #previewContainer {
            display: none;
            margin-top: 1rem;
        }
        #previewImg {
            width: 100%;
            max-height: 250px;
            object-fit: cover;
            border-radius: 12px;
            border: 2px solid #eee;
        }
        .preview-info {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
            font-size: 0.8rem;
            color: var(--muted);
        }

        .btn-submit {
            background: var(--accent);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 700;
            font-size: 0.95rem;
            padding: 13px 30px;
            transition: all 0.3s;
        }
        .btn-submit:hover {
            background: #c1121f;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(230,57,70,0.4);
            color: #fff;
        }

        .btn-cancel {
            background: #f0f0f0;
            border: none;
            border-radius: 12px;
            color: #555;
            font-weight: 600;
            padding: 13px 24px;
            transition: all 0.2s;
        }
        .btn-cancel:hover { background: #e0e0e0; }

        .tip-box {
            background: rgba(244,162,97,0.1);
            border-left: 3px solid var(--gold);
            border-radius: 0 10px 10px 0;
            padding: 0.75rem 1rem;
            font-size: 0.82rem;
            color: #666;
        }

        footer { background: var(--ink2); color: rgba(255,255,255,0.5); text-align: center; padding: 1.5rem; font-size: 0.8rem; margin-top: 4rem; }
    </style>
</head>
<body>

<?php include "navbar.php"; ?>

<div class="page-header">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb" style="font-size:0.8rem">
                <li class="breadcrumb-item"><a href="index.php" class="text-white-50">Beranda</a></li>
                <li class="breadcrumb-item active text-white">Tambah Berita</li>
            </ol>
        </nav>
        <h1 class="page-header-title">Tambah <span>Berita</span> Baru</h1>
        <p style="color:rgba(255,255,255,0.5); font-size:0.9rem">Isi formulir di bawah untuk mempublikasikan berita baru</p>
    </div>
</div>

<div class="container" style="max-width:800px;">
    <div class="form-card">

        <form action="proses_upload.php" method="POST" enctype="multipart/form-data" id="uploadForm">

            <div class="mb-4">
                <label class="form-label">Judul Berita <span class="req">*</span></label>
                <input type="text" name="title" class="form-control"
                       placeholder="Masukkan judul berita yang menarik..." required maxlength="100">
                <div class="form-text text-muted" id="titleCount">0/100 karakter</div>
            </div>

            <div class="mb-4">
                <label class="form-label">Konten Berita <span class="req">*</span></label>
                <textarea name="content" class="form-control"
                          placeholder="Tulis isi berita di sini..." required></textarea>
            </div>

            <div class="mb-4">
                <label class="form-label">Nama Author / Penulis <span class="req">*</span></label>
                <input type="text" name="author" class="form-control"
                       placeholder="Contoh: Redaksi, John Doe..." required maxlength="50"
                       value="<?= htmlspecialchars($_SESSION['username']) ?>">
            </div>

            <div class="mb-4">
                <label class="form-label">Gambar Berita <span class="req">*</span></label>

                <div class="upload-zone" id="uploadZone" onclick="document.getElementById('imageInput').click()">
                    <div class="upload-icon"><i class="bi bi-image"></i></div>
                    <p><strong>Klik untuk pilih gambar</strong> atau drag & drop di sini</p>
                    <p class="mt-1" style="font-size:0.78rem">Format: JPG, JPEG, PNG, GIF · Maks. 2MB</p>
                </div>

                <input type="file" name="image" id="imageInput" accept="image/jpg,image/jpeg,image/png,image/gif"
                       required style="display:none">

                <div id="previewContainer">
                    <img id="previewImg" src="" alt="Preview">
                    <div class="preview-info">
                        <i class="bi bi-check-circle-fill text-success"></i>
                        <span id="previewName">-</span>
                        <span id="previewSize" class="ms-auto"></span>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill ms-2"
                                onclick="clearImage()">
                            <i class="bi bi-x"></i> Hapus
                        </button>
                    </div>
                </div>

                <div class="tip-box mt-2">
                    <i class="bi bi-lightbulb me-1"></i>
                    <strong>Tips:</strong> Gunakan gambar berukuran landscape (4:3 atau 16:9) untuk tampilan terbaik.
                    Nama file akan otomatis diberi timestamp unik untuk menghindari duplikasi.
                </div>
            </div>

            <hr class="my-4" style="border-color: #f0f0f0;">

            <div class="d-flex gap-3 justify-content-end">
                <a href="index.php" class="btn btn-cancel">
                    <i class="bi bi-arrow-left me-1"></i>Batal
                </a>
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-cloud-upload me-2"></i>Upload & Simpan Berita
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
// Preview gambar
document.getElementById('imageInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;

    // Validasi ukuran (2MB)
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file terlalu besar! Maksimal 2MB.');
        this.value = '';
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        document.getElementById('previewImg').src = e.target.result;
        document.getElementById('previewName').textContent = file.name;
        document.getElementById('previewSize').textContent = (file.size / 1024).toFixed(1) + ' KB';
        document.getElementById('previewContainer').style.display = 'block';
        document.getElementById('uploadZone').style.display = 'none';
    };
    reader.readAsDataURL(file);
});

function clearImage() {
    document.getElementById('imageInput').value = '';
    document.getElementById('previewContainer').style.display = 'none';
    document.getElementById('uploadZone').style.display = 'block';
}

// Drag and drop
const zone = document.getElementById('uploadZone');
zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('dragover'); });
zone.addEventListener('dragleave', () => zone.classList.remove('dragover'));
zone.addEventListener('drop', e => {
    e.preventDefault();
    zone.classList.remove('dragover');
    const dt = e.dataTransfer;
    if (dt.files.length > 0) {
        document.getElementById('imageInput').files = dt.files;
        document.getElementById('imageInput').dispatchEvent(new Event('change'));
    }
});

// Title character counter
const titleInput = document.querySelector('input[name="title"]');
const titleCount = document.getElementById('titleCount');
titleInput.addEventListener('input', () => {
    titleCount.textContent = titleInput.value.length + '/100 karakter';
});
</script>
</body>
</html>
