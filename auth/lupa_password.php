<?php
session_start();
include 'config.php';
require '../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Cek apakah email ada di database
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        $token = bin2hex(random_bytes(50)); // Token reset password

        // Simpan token ke database
        $stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE email = ?");
        $stmt->bind_param("ss", $token, $email);
        $stmt->execute();

        $mail = new PHPMailer(true);

        try {
            // Konfigurasi server SMTP
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'takashopgame@gmail.com';
            $mail->Password = 'vzvuazsgynokbdsn';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('takashopgame@gmail.com', 'Takaatech');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Reset Password';
            $reset_link = BASE_URL . "auth/reset_password?token=$token";
            $mail->Body = "
                <html lang='en'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Reset Password</title>
                    <style>
                        body {
                            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                            background-color: #f8f9fa;
                            margin: 0;
                            padding: 0;
                            display: flex;
                            justify-content: center;
                            align-items: center;
                            min-height: 100vh;
                        }
                        .container {
                            text-align: center;
                            max-width: 600px;
                            padding: 40px;
                            background-color: #ffffff;
                            border-radius: 8px;
                            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
                        }
                        h2 {
                            color: #333333;
                        }
                        p {
                            color: #666666;
                            margin-bottom: 20px;
                        }
                        .btn {
                            display: inline-block;
                            background-color: #007bff;
                            color: #ffffff;
                            padding: 12px 24px;
                            text-decoration: none;
                            border-radius: 5px;
                            transition: background-color 0.3s ease;
                            cursor: pointer;
                        }
                        .btn:hover {
                            background-color: #0056b3;
                        }
                        .powered {
                            margin-top: 20px;
                            font-size: 12px;
                            color: #999999;
                        }
                    </style>
                </head>
                <body>
                    <div class='container'>
                        <h2>Reset Password - Takaatech</h2>
                        <p>Klik Tombol dibawah ini untuk reset password:</p>
                        <a href='$reset_link' class='btn' style='color: white;'>Reset Link</a>
                        <p class='powered'>© Takaatech</p>
                    </div>
                </body>
                </html>
            ";

            // Kirim email
            if ($mail->send()) {
                $_SESSION['alert'] = [
                    'type' => 'success',
                    'message' => 'Kode verifikasi berhasil dikirim. Cek email untuk reset password.',
                ];
                header("Location: lupa_password.php");
                exit();
            } else {
                $_SESSION['alert'] = [
                    'type' => 'error',
                    'message' => 'Gagal mengirim email: ' . $mail->ErrorInfo,
                ];
                header("Location: lupa_password.php");
                exit();
            }
        } catch (Exception $e) {
            $_SESSION['alert'] = [
                'type' => 'error',
                'message' => 'Gagal mengirim email: ' . $e->getMessage(),
            ];
            header("Location: lupa_password.php");
            exit();
        }
    } else {
        $_SESSION['alert'] = [
            'type' => 'error',
            'message' => 'Email tidak ditemukan.',
        ];
        header("Location: lupa_password.php");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="<?php echo BASE_URL; ?>assets/css/taka.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>

<body style="background-color: #1a202c;">

    <div class="container">

        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-5">
                        <div class="text-center">
                            <h1 class="h4 text-gray-900 mb-4">Lupa Password?</h1>
                            <!-- Form lupa_password.php -->
                            <?php if (isset($_SESSION['alert'])): ?>
                                <div class="alert alert-<?php echo $_SESSION['alert']['type']; ?> bg-<?php echo $_SESSION['alert']['type'] === 'success' ? 'green-500' : 'red-500'; ?> text-white px-4 py-2 rounded mb-4">
                                <?php echo $_SESSION['alert']['message']; ?>
                        </div>
                                 <?php unset($_SESSION['alert']); ?>
                            <?php endif; ?>
                            <p>Masukkan email yang terdaftar, lalu dapatkan link ganti password.</p>
                        </div>
                        <form action="" method="POST">
                            <div class="form-group">
                                <input type="email" class="form-control form-control-user" id="email" name="email" placeholder="Enter Email Address">
                            </div>
                            <button type="submit" class="btn btn-primary btn-user btn-block">Reset Password</button>
                        </form>
                        <hr>
                        <div class="text-center">
                            <a class="small" href="<?php echo BASE_URL; ?>auth/login">Back to Login</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="<?php echo BASE_URL; ?>assets/js/jquery.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/bootstrap.bundle.min.js"></script>
</body>

</html>
