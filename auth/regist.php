<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../mailer/Exception.php';
require '../mailer/PHPMailer.php';
require '../mailer/SMTP.php';

include 'config.php'; // Sesuaikan dengan path file config.php kamu

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $verification_code = bin2hex(random_bytes(16)); // Membuat kode verifikasi unik

    // Validasi email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['alert'] = array(
            'type' => 'error',
            'message' => 'Alamat email tidak valid.',
        );
        header("Location: regist");
        exit();
    }

    // Simpan pengguna ke database dengan kode verifikasi dan role default
    $stmt = $conn->prepare("INSERT INTO users (username, email, whatsapp, password, verification_code, role) VALUES (?, ?, ?, ?, ?, 'user')");
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $stmt->bind_param("sssss", $username, $email, $_POST['whatsapp'], $password, $verification_code);

    if ($stmt->execute()) {
        // Kirim email verifikasi
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'takashopgame@gmail.com';
            $mail->Password = 'vzvuazsgynokbdsn';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;

            $mail->setFrom('takashopgame@gmail.com', 'Takaatech');
            $mail->addAddress($email);

            $mail->isHTML(true);
            $mail->Subject = 'Konfirmasi Registrasi';

            $verification_link = BASE_URL . "auth/verify?code=$verification_code";
            $mail->Body = "
                <html lang='en'>
                <head>
                    <meta charset='UTF-8'>
                    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                    <title>Verifikasi Akun Kamu</title>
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
                        <h2>Verifikasi - Takaatech</h2>
                        <p>Yuk Verifikasi agar akun kamu bisa digunakan, klik tombol di bawah:</p>
                        <a href='$verification_link' class='btn' style='color: white;'>Verifikasi Sekarang</a>
                        <p class='powered'>© Takaatech</p>
                    </div>
                </body>
                </html>
            ";

            $mail->send();

            $_SESSION['alert'] = array(
                'type' => 'success',
                'message' => 'Registrasi berhasil! Silakan cek email Anda untuk memverifikasi akun.',
            );

        } catch (Exception $e) {
            $_SESSION['alert'] = array(
                'type' => 'error',
                'message' => "Pesan tidak dapat dikirim. Kesalahan: {$mail->ErrorInfo}",
            );
        }

    } else {
        $_SESSION['alert'] = array(
            'type' => 'error',
            'message' => 'Registrasi gagal, silakan coba lagi.',
        );
    }

    $stmt->close();
    header("Location: regist");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Daftar - Takaatech.</title>

    <!-- Custom fonts for this template-->
    <link href="<?php echo BASE_URL; ?>assets/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="<?php echo BASE_URL; ?>assets/css/taka.min.css" rel="stylesheet">

</head>

<body style="background-color: #1a202c;">

    <div class="container">

        <div class="card o-hidden border-0 shadow-lg my-5">
            <div class="card-body p-0">
                <!-- Nested Row within Card Body -->
                <div class="row">
                    <div class="col-lg-5 d-none d-lg-block bg-register-image"></div>
                    <div class="col-lg-7">
                        <div class="p-5">
                            <div class="text-center">
                                <h1 class="h4 text-gray-900 mb-4">Daftar Akun - Takaa <hr></h1>
                            </div>
                            <form action="" method="POST">
                            <?php
                            if (isset($_SESSION['alert'])) {
                                $alert = $_SESSION['alert'];
                                unset($_SESSION['alert']);
                                echo "<div class='bg-{$alert['type']}-100 border border-{$alert['type']}-400 text-{$alert['type']}-700 px-4 py-3 rounded relative mb-4' role='alert'>
                                        <span class='block sm:inline'>{$alert['message']}</span>
                                      </div>";
                            }
                            ?>
                             <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="text" class="form-control form-control-user" id="username" name="username" 
                                            placeholder="Username">
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="email" class="form-control form-control-user" id="email" name="email" 
                                            placeholder="Masukkan Email">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <input type="number" class="form-control form-control-user" id="whatsapp" name="whatsapp" 
                                        placeholder="Nomer whastapp awalan 62">
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                        <input type="password" class="form-control form-control-user"
                                            id="password" name="password" placeholder="Password">
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="password" class="form-control form-control-user"
                                             placeholder="Konfirmasi Password">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    Daftar Sekarang
                                </button>
                                <hr>
                            </form>
                            <div class="text-center">
                                <a class="small" href="<?php echo BASE_URL; ?>auth/lupa_password">Forgot Password?</a>
                            </div>
                            <div class="text-center">
                                <a class="small" href="<?php echo BASE_URL; ?>auth/login">Already have an account? Login!</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="<?php echo BASE_URL; ?>assets/js/jquery.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="<?php echo BASE_URL; ?>assets/js/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="<?php echo BASE_URL; ?>assets/js/taka.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</body>
</html>
