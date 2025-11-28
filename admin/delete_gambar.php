<?php
// delete_image.php
include '../auth/config.php';
session_start();

// Cek role developer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'developer') {
    die('Access denied');
}

$id = $_GET['id'];

// Mengambil informasi gambar sebelum dihapus
$result = $conn->query("SELECT * FROM gallery WHERE id = $id");
$image = $result->fetch_assoc();
$image_path = 'uploads/' . $image['image_url']; // Misalkan path file

// Menghapus file gambar jika ada di server
if (file_exists($image_path)) {
    unlink($image_path);
}

// Hapus gambar dari database
$conn->query("DELETE FROM gallery WHERE id = $id");
header('Location: ' . BASE_URL . 'testi'); // Redirect ke halaman galeri
?>
