<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gagal Terhubung</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body style="background-color: #1a202c;">
    <div class="container mx-auto flex justify-center items-center min-h-screen">
        <div class="bg-white rounded-lg shadow-md overflow-hidden max-w-xs w-full">
            <div class="p-6 text-center">
                <h2 class="text-xl font-bold mb-2">Verifikasi Akun.</h2>
                <?php
        include 'config.php';

        if (isset($_GET['code'])) {
            $code = $_GET['code'];

            $stmt = $conn->prepare("SELECT * FROM users WHERE verification_code = ?");
            $stmt->bind_param("s", $code);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {

                $stmt = $conn->prepare("UPDATE users SET is_verified = 1, verification_code = NULL WHERE verification_code = ?");
                $stmt->bind_param("s", $code);
                $stmt->execute();

                echo "<p class='text-black-500 text-center'>Verifikasi Berhasil. Silahkan Login Menggunakan Akun Yang Sudah Terdaftar <a href='login.php' class='text-blue-500 underline'>Login</a></p>";
            } else {
                echo "<p class='text-red-500 text-center'>Kode verifikasi tidak valid.</p>";
            }

            $stmt->close();
        } else {
            echo "<p class='text-red-500 text-center'>Tidak ada kode verifikasi yang diterima.</p>";
        }

        $conn->close();
        ?>
            </div>
        </div>
    </div>
</body>
</html>
