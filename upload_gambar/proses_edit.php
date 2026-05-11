<?php
require_once "auth.php";
requireAdmin();
require_once "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id        = (int)$_POST['id'];
$title     = trim($_POST['title']);
$content   = trim($_POST['content']);
$author    = trim($_POST['author']);
$old_image = $_POST['old_image'];

if ($id <= 0 || empty($title) || empty($content) || empty($author)) {
    die("<script>alert('Semua field wajib diisi!'); history.back();</script>");
}

// Cek apakah ada gambar baru yang diupload
$image_baru = $old_image; // Default: pakai gambar lama

if (!empty($_FILES['image']['name'])) {
    $image     = $_FILES['image']['name'];
    $tmp       = $_FILES['image']['tmp_name'];
    $size      = $_FILES['image']['size'];
    $fileError = $_FILES['image']['error'];

    if ($fileError !== UPLOAD_ERR_OK) {
        die("<script>alert('Gagal upload gambar! Kode error: $fileError'); history.back();</script>");
    }

    // Validasi ekstensi
    $ext     = strtolower(pathinfo($image, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($ext, $allowed)) {
        die("<script>alert('Format gambar tidak valid!'); history.back();</script>");
    }

    // Validasi ukuran (maks 2MB)
    if ($size > 2 * 1024 * 1024) {
        die("<script>alert('Ukuran file terlalu besar! Maksimal 2MB.'); history.back();</script>");
    }

    // Validasi MIME type
    $finfo     = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType  = finfo_file($finfo, $tmp);
    finfo_close($finfo);
    $allowedMimes = ['image/jpeg','image/jpg','image/png','image/gif'];
    if (!in_array($mimeType, $allowedMimes)) {
        die("<script>alert('File bukan gambar yang valid!'); history.back();</script>");
    }

    // Nama file baru
    $image_baru = time() . '_' . basename($image);
    $target     = "upload/" . $image_baru;

    if (!is_dir("upload")) mkdir("upload", 0755, true);

    if (move_uploaded_file($tmp, $target)) {
        // Hapus gambar lama
        $oldPath = "upload/" . $old_image;
        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    } else {
        die("<script>alert('Gagal memindahkan file gambar!'); history.back();</script>");
    }
}

// Update database
$stmt = $conn->prepare("UPDATE news SET title=?, content=?, author=?, image=? WHERE id=?");
$stmt->bind_param("ssssi", $title, $content, $author, $image_baru, $id);

if ($stmt->execute()) {
    header("Location: detail.php?id=$id&success=edit");
    exit;
} else {
    die("<script>alert('Gagal update database: " . $conn->error . "'); history.back();</script>");
}
?>
