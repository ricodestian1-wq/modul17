<?php
require_once "auth.php";
requireAdmin();
require_once "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: form_upload.php");
    exit;
}

// Ambil data POST
$title   = trim($_POST['title']);
$content = trim($_POST['content']);
$author  = trim($_POST['author']);

// Validasi input teks
if (empty($title) || empty($content) || empty($author)) {
    die("<script>alert('Semua field wajib diisi!'); history.back();</script>");
}

// === PROSES UPLOAD GAMBAR ===
$image    = $_FILES['image']['name'];
$tmp      = $_FILES['image']['tmp_name'];
$size     = $_FILES['image']['size'];
$error    = $_FILES['image']['error'];

if ($error !== UPLOAD_ERR_OK) {
    die("<script>alert('Gagal upload gambar! Kode error: $error'); history.back();</script>");
}

// Buat nama file unik dengan timestamp
$image_baru = time() . '_' . basename($image);
$target     = "upload/" . $image_baru;

// Validasi ekstensi
$ext     = strtolower(pathinfo($image, PATHINFO_EXTENSION));
$allowed = ['jpg', 'jpeg', 'png', 'gif'];

if (!in_array($ext, $allowed)) {
    die("<script>alert('Format gambar tidak valid! Hanya JPG, JPEG, PNG, GIF yang diizinkan.'); history.back();</script>");
}

// Validasi ukuran file (maks 2MB)
$maxSize = 2 * 1024 * 1024; // 2MB
if ($size > $maxSize) {
    die("<script>alert('Ukuran file terlalu besar! Maksimal 2MB.'); history.back();</script>");
}

// Validasi MIME type (pastikan benar-benar gambar)
$finfo    = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $tmp);
finfo_close($finfo);

$allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
if (!in_array($mimeType, $allowedMimes)) {
    die("<script>alert('File bukan gambar yang valid!'); history.back();</script>");
}

// Pastikan folder upload ada
if (!is_dir("upload")) {
    mkdir("upload", 0755, true);
}

// Pindahkan file ke folder upload
if (move_uploaded_file($tmp, $target)) {
    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO news (title, content, author, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $title, $content, $author, $image_baru);

    if ($stmt->execute()) {
        header("Location: index.php?success=tambah");
        exit;
    } else {
        // Jika gagal simpan ke DB, hapus file yang sudah diupload
        unlink($target);
        die("<script>alert('Gagal menyimpan ke database: " . $conn->error . "'); history.back();</script>");
    }
} else {
    die("<script>alert('Gagal memindahkan file gambar!'); history.back();</script>");
}
?>
