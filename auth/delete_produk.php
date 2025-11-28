<?php
session_start();
include 'config.php'; // Sesuaikan dengan path file config.php kamu

// Cek apakah pengguna sudah login dan role-nya adalah developer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'developer') {
    die('Akses ditolak.');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'];

    // Hapus produk dari database
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);

    if ($stmt->execute()) {
        $_SESSION['alert'] = array(
            'type' => 'success',
            'message' => 'Produk berhasil dihapus.',
        );
    } else {
        $_SESSION['alert'] = array(
            'type' => 'error',
            'message' => 'Gagal menghapus produk, coba lagi.',
        );
    }

    $stmt->close();
    $conn->close();
    header("Location: " .  BASE_URL); // Redirect ke daftar produk setelah penghapusan
    exit();
}
?>
