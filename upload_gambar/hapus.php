<?php
require_once "auth.php";
requireAdmin();
require_once "koneksi.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: index.php");
    exit;
}

// Ambil nama gambar sebelum hapus
$stmt = $conn->prepare("SELECT image FROM news WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    header("Location: index.php");
    exit;
}

// Hapus dari database
$stmt = $conn->prepare("DELETE FROM news WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    // Hapus file gambar dari server
    $imagePath = "upload/" . $row['image'];
    if (file_exists($imagePath)) {
        unlink($imagePath);
    }
    header("Location: index.php?success=hapus");
    exit;
} else {
    die("<script>alert('Gagal menghapus berita!'); history.back();</script>");
}
?>
