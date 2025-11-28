<?php
session_start();
include '../auth/config.php'; // Pastikan path ini benar

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $cart = isset($_GET['cart']) ? $_GET['cart'] : '';

    if (!empty($cart)) {
        // Decode data cart
        $cartData = json_decode($cart, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            // Simpan ke database atau lakukan tindakan yang diperlukan
            // Contoh: simpan data ke database
            
            // Tampilkan detail invoice atau pesan sukses
            echo '<h1>Invoice Processed Successfully</h1>';
            // Tambahkan logika tampilan detail invoice di sini jika perlu
        } else {
            echo 'Invalid cart data';
        }
    } else {
        echo 'Cart data not provided';
    }
} else {
    echo 'Invalid request method';
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer Confirmation</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto px-4 py-12">
        <h2 class="text-3xl font-bold mb-6">Developer Confirmation</h2>
        
        <div class="bg-white p-6 rounded-lg shadow-md mb-6">
            <h3 class="text-2xl font-semibold mb-4">Detail Invoice</h3>
            <table class="min-w-full bg-white">
                <thead>
                    <tr>
                        <th class="py-2 px-4 border-b">Product</th>
                        <th class="py-2 px-4 border-b">Price</th>
                        <th class="py-2 px-4 border-b">Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $item): ?>
                        <tr>
                            <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($item['title']); ?></td>
                            <td class="py-2 px-4 border-b">Rp <?php echo number_format($item['price'], 2, ',', '.'); ?></td>
                            <td class="py-2 px-4 border-b"><?php echo $item['quantity']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="mt-4">
                <form action="confirm_payment.php" method="post">
                    <input type="hidden" name="cart" value="<?php echo htmlspecialchars($_GET['cart']); ?>">
                    <button type="submit" name="status" value="success" class="bg-green-500 text-white py-3 px-6 rounded-lg hover:bg-green-600">
                        Sukses
                    </button>
                    <button type="submit" name="status" value="failed" class="bg-red-500 text-white py-3 px-6 rounded-lg hover:bg-red-600 mt-4">
                        Gagal
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
