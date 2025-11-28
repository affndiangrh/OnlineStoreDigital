<?php
// edit_image.php
include './auth/config.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'developer') {
    die('Access denied');
}

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM gallery WHERE id = $id");
$image = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Proses update gambar
    $new_image_name = $_FILES['image']['name'];
    $target = 'uploads/' . basename($new_image_name);

    if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        $conn->query("UPDATE gallery SET image_name = '$new_image_name' WHERE id = $id");
        header('Location:' . BASE_URL); // Redirect ke halaman utama
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="image" required>
    <button type="submit">Update Image</button>
</form>
