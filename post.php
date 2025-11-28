<?php 
session_start();
// Include konfigurasi koneksi
include './auth/config.php';

// Periksa apakah pengguna sudah login dan memiliki role developer
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'developer') {
    die('Akses ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'] ?? '';
    $rating = $_POST['rating'] ?? '';
    $type = $_POST['type'] ?? ''; // Ambil data dari input 'type'
    $image = $_FILES['image'];

    // Proses upload gambar
    $targetDir = "uploads/";
    $imageName = basename($image['name']);
    $targetFilePath = $targetDir . $imageName;
    $imageUrl = $targetFilePath;

    // Check file type
    $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
    $allowedTypes = array('jpg', 'png', 'jpeg', 'gif');
    
    if (in_array(strtolower($fileType), $allowedTypes)) {
        // Upload file ke server
        if (move_uploaded_file($image['tmp_name'], $targetFilePath)) {
            // Insert data produk ke database
            $sql = "INSERT INTO products (title, description, price, image_url, rating, type) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssdsss", $title, $description, $price, $imageUrl, $rating, $type); // Bind data termasuk 'type'

            if ($stmt->execute()) {
                echo "Produk berhasil diupload!";
            } else {
                echo "Gagal mengupload produk: " . $stmt->error;
            }

            $stmt->close();
        } else {
            echo "Gagal mengupload gambar.";
        }
    } else {
        echo "Format gambar tidak valid.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="w-full max-w-lg bg-white p-8 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Upload Produk Baru</h2>
<form action="" method="POST" enctype="multipart/form-data" class="space-y-4">
    <div>
        <label for="title" class="block text-sm font-medium text-gray-700">Nama Produk</label>
        <input type="text" name="title" id="title" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
    </div>
    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi</label>
        <textarea name="description" id="description" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500"></textarea>
    </div>
    <div>
        <label for="price" class="block text-sm font-medium text-gray-700">Harga</label>
        <input type="number" name="price" id="price" step="0.01" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
    </div>
    <div>
        <label for="rating" class="block text-sm font-medium text-gray-700">Rating</label>
        <input type="number" name="rating" id="rating" step="0.1" min="0" max="5" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
    </div>
    <div>
        <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
        <input type="text" name="type" id="type" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
    </div>
    <div>
        <label for="image" class="block text-sm font-medium text-gray-700">Gambar Produk</label>
        <input type="file" name="image" id="image" accept="image/*" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-500">
    </div>
    <button type="submit" class="w-full bg-blue-500 text-white font-bold py-2 px-4 rounded-md hover:bg-blue-600">Upload Produk</button>
</form>

    </div>
</body>
</html>
