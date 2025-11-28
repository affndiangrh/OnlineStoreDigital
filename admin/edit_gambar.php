<?php
// edit_image.php
include '../auth/config.php';
session_start();

// Cek role developer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'developer') {
    die('Access denied');
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM gallery WHERE id = $id");
$image = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_image_url = $_POST['image_url'];
    $new_alt_text = $_POST['alt_text'];
    
    $conn->query("UPDATE gallery SET image_url = '$new_image_url', alt_text = '$new_alt_text' WHERE id = $id");
    header('Location:' . BASE_URL); // Redirect ke halaman galeri
}
?>

<!-- Form Edit Gambar -->
<form method="POST">
    <label for="image_url">URL Gambar:</label>
    <input type="text" name="image_url" value="<?php echo htmlspecialchars($image['image_url']); ?>" required>
    
    <label for="alt_text">Teks Alternatif:</label>
    <input type="text" name="alt_text" value="<?php echo htmlspecialchars($image['alt_text']); ?>" required>
    
    <button type="submit">Update</button>
</form>
