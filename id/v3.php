<?php
session_start();
include '../auth/config.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takaatech - Toko Online Digital.</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css"/>
   <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/takatech.css">

    <script defer>
        document.addEventListener('DOMContentLoaded', function () {
            const menuBtn = document.getElementById('menu-btn');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            menuBtn.addEventListener('click', () => {
                sidebar.classList.toggle('translate-x-0');
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            });

            overlay.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            });
        });
    </script>
    <style type="text/css">
        body.dark-mode {
    background-color: #1a202c; /* Dark background */
    color: #e2e8f0; /* Light text color */
}
.dark-mode .bg-white {
    background-color: #2d3748; /* Dark background for elements */
}
.dark-mode .text-gray-900 {
    color: #e2e8f0; /* Light text color */
}
.dark-mode .text-gray-700 {
    color: #edf2f7; /* Light text color */
}
    </style>
</head>
<body>

   <!-- Overlay -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-999 lg:hidden"></div>

<!-- Sidebar (HP Only) -->
<div id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white transform -translate-x-full transition-transform z-50 lg:hidden">
    <div class="p-6">
        <a href="<?php echo BASE_URL; ?>" class="text-2xl font-bold text-gray-900">Takaatech.</a>
        <nav class="mt-6">
            <a href="<?php echo BASE_URL; ?>" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi bi-house"></i> Beranda</a>
            <a href="<?php echo BASE_URL; ?>#produk" class="block text-gray-700 hover:text-blue-500 py-2" id="produk-link">
                <i class="bi bi-bag-heart"></i> Product</a>
            <?php if (!isset($_SESSION['username'])): ?>
                <a href="<?php echo BASE_URL; ?>auth/login" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk/Daftar</a>
            <?php endif; ?>
            <a href="<?php echo BASE_URL; ?>contact" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi bi-headset"></i> Hubungi Kami</a>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="<?php echo BASE_URL; ?>auth/logout" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-box-arrow-right"></i> Logout</a>
                <a href="<?php echo BASE_URL; ?>user/profile" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-person"></i> Profile</a>    
            <?php endif; ?>
            <a id="dark-mode-btn" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi-brightness-high-fill"></i> Mode</a>
            <div class="relative">
                <button class="block text-gray-700 hover:text-blue-500 py-2 flex items-center w-full" onclick="toggleDropdown('dropdown-fitur')">
                    <i class="bi bi-ui-checks"></i>&nbsp; Fitur
                    <i class="ml-auto bi bi-chevron-down"></i>
                </button>
                <div id="dropdown-fitur" class="hidden mt-2 space-y-2 bg-white shadow-lg rounded">
                    <a href="<?php echo BASE_URL; ?>fitur/to-do-list" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">To-do List</a>
                    <a href="<?php echo BASE_URL ?>fitur/instagram-downloader" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Instagram Downloader</a>
                    <a href="<?php echo BASE_URL; ?>fitur/cek-nicknameGame" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Cek Nickname Game</a>
                </div>
            </div>
        </nav>
    </div>
</div>

<!-- Navbar (Desktop) -->
<header class="bg-white shadow lg:block hidden fixed w-full z-50">
    <div class="container mx-auto px-4 py-6 flex justify-between items-center">
        <a href="<?php echo BASE_URL; ?>" class="text-2xl font-bold text-gray-900">Takaatech.</a>
        <nav class="flex space-x-4 items-center">
            <a href="<?php echo BASE_URL; ?>" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi bi-house"></i> Beranda</a>
            <a href="<?php echo BASE_URL; ?>#produk" class="block text-gray-700 hover:text-blue-500 py-2" id="produk-link">
                <i class="bi bi-bag-heart"></i> Product</a>
            <a href="<?php echo BASE_URL; ?>cart" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi bi-cart"></i> Cart</a> <!-- Added Cart Link -->
            <?php if (!isset($_SESSION['username'])): ?>
                <a href="<?php echo BASE_URL; ?>auth/login" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk/Daftar</a>
            <?php endif; ?>
            <a href="<?php echo BASE_URL; ?>contact" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi bi-headset"></i> Hubungi Kami</a>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="<?php echo BASE_URL; ?>auth/logout" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-box-arrow-right"></i> Logout</a>
                <a href="<?php echo BASE_URL; ?>user/profile" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-person"></i> Profile</a>    
            <?php endif; ?>
        </nav>
    </div>
</header>

<!-- Header for Mobile -->
<header class="bg-white shadow lg:hidden fixed w-full z-50">
    <div class="container mx-auto px-4 py-6 flex justify-between items-center">
        <a href="<?php echo BASE_URL; ?>" class="md:text-2xl text-4sm font-bold text-gray-900">Takaatech.</a>

            <a href="<?php echo BASE_URL; ?>cart" class="block text-gray-700 hover:text-blue-500 py-2" style="margin-left: 200px;">
                <i class="bi bi-cart"></i></a>

            <button id="menu-btn" class="text-gray-700 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
    </div>
</header>


    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <!-- Gambar -->
        <div class="mb-6 shadow-md">
            <img src="<?php echo BASE_URL; ?>assets/img/v3.png" alt="Detail Image" class="w-full h-auto object-cover rounded-lg shadow-lg" style="margin-top: 50px;">
        </div>

        <!-- Paragraf Panjang -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6">
                        <h2 class="text-xl font-bold mb-2">- Deskripsi Produk</h2>
                        <p class="text-gray-700 mb-4">
                        1. Dibuat Dengan HTML CSS DAN JS <br>
                        2. Transaksi Manual (Diproses manual oleh pemilik website) <br>
                        3. Fitur Login & Register <br>
                        4. Fitur Search Produk <br>
                        5. Terintegrasi API WhatsApp <br>
                        6. Setting Harga, Gambar, Produk <br>
                        7. Full Responsive <br>
                        8. Aman Dari Backdoor <br> <br> 
                        <a class="text-white bg-gray-800 hover:bg-gray-900 focus:outline-none focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-gray-800 dark:hover:bg-gray-700 dark:focus:ring-gray-700 dark:border-gray-700" href="https://demov3.osakaa.my.id"><i class="bi bi-laptop-fill"></i> Demo</a>
                        </p>
                    </div>
                </div>
            </div>


<!-- Footer -->
<footer class="bg-white text-gray-900 py-6 shadow-lg" aria-labelledby="footer-heading">
    <h2 id="footer-heading" class="sr-only">Takatech</h2>
    <div class="container mx-auto pb-8">
        <div class="xl:grid xl:grid-cols-3 xl:gap-8">
            <!-- Logo dan Deskripsi -->
            <div class="space-y-8">
                <img alt="Logo" src="<?php echo BASE_URL; ?>assets/img/taka-mark.png" class="h-16 w-auto"/>
                <p class="desk text-2sm leading-6 text-gray-900">
                    Buruan kembangin toko kalian bersama kami. Souce Code yang kami jual 100% aman dan tidak ada virus backdoor sama sekali loh !!! Tunggu apa lagi, ayo belanja sekarang di takatech.
                </p>
                <div class="flex space-x-6"></div>
            </div>

            <!-- Lainnya & Peta Situs -->
            <div class="mt-16 grid grid-cols-2 gap-8 xl:col-span-2 xl:mt-0">
                <div class="md:grid md:grid-cols-2 md:gap-8">
                    <div>
                        <h3 class="text-2sm font-semibold leading-6 text-blue-500 ml-1">Lainnya</h3>
                        <ul role="list" class="mt-6 space-y-4">
                            <li>
                                <a href="<?php echo BASE_URL; ?>cara-belanja" class="text-2sm leading-6 text-gray-900 hover:text-blue-300 ml-1">Cara Belanja</a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>terms" class="text-2sm leading-6 text-gray-900 hover:text-blue-300 ml-1">Kebijakan Privasi</a>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-10 md:mt-0">
                        <h3 class="text-sm font-semibold leading-6 text-blue-500 ml-1">Peta Situs</h3>
                        <ul role="list" class="mt-6 space-y-4">
                            <li>
                                <a href="<?php echo BASE_URL; ?>" class="text-2sm leading-6 text-gray-900 hover:text-blue-300 ml-1">Beranda</a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>auth/login" class="text-2sm leading-6 text-gray-900 hover:text-blue-300 ml-1">Masuk</a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>auth/regist" class="text-2sm leading-6 text-gray-900 hover:text-blue-300 ml-1">Daftar</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Dukungan & Partnership -->
                <div class="md:grid md:grid-cols-2 md:gap-8">
                    <div>
                        <h3 class="text-2sm font-semibold leading-6 text-blue-500">Dukungan</h3>
                        <ul role="list" class="mt-6 space-y-4">
                            <li>
                                <a href="https://wa.me/6289654791642" class="text-2sm leading-6 text-gray-900 hover:text-blue-300" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                            </li>
                            <li>
                                <a href="https://instagram.com/takashopgame.id" class="text-2sm leading-6 text-gray-900 hover:text-blue-300" target="_blank" rel="noopener noreferrer">Instagram</a>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-10 md:mt-0">
                        <h3 class="text-sm font-semibold leading-6 text-blue-500">Partnership</h3>
                        <ul role="list" class="mt-6 space-y-4">
                            <li>
                                <a href="https://takashopgame.my.id" class="text-2sm leading-6 text-gray-900 hover:text-blue-300">Takashopgame.id</a>
                            </li>
                            <li>
                                <a href="https://wa.me/6289654791642" class="text-2sm leading-6 text-gray-900 hover:text-blue-300">Jasa Pembuatan Website</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="mt-16 border-t border-gray-800 pt-8 sm:mt-20 lg:mt-24">
            <p class="text-2sm text-center leading-5 text-gray-900">© 2023 takatech. All rights reserved.</p>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const darkModeBtn = document.getElementById('dark-mode-btn');
        const body = document.body;
        const icon = darkModeBtn.querySelector('i');

        // Check if dark mode is saved in localStorage
        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-mode');
            icon.classList.remove('bi-moon-fill');
            icon.classList.add('bi-brightness-high-fill');
        }

        darkModeBtn.addEventListener('click', () => {
            console.log('Button dark mode diklik');
            body.classList.toggle('dark-mode');

            if (body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
                icon.classList.remove('bi-moon-fill');
                icon.classList.add('bi-brightness-high-fill');
            } else {
                localStorage.setItem('theme', 'light');
                icon.classList.remove('bi-brightness-high-fill');
                icon.classList.add('bi-moon-fill');
            }
        });
    });
</script>
<script>
function addToCart(title, quantity, imageUrl, price) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Pastikan cart adalah array
    if (!Array.isArray(cart)) {
        cart = [];
    }

    let productIndex = cart.findIndex(item => item.title === title);

    if (productIndex !== -1) {
        cart[productIndex].quantity += quantity;
    } else {
        let product = { title, quantity, imageUrl, price };
        cart.push(product);
    }

    localStorage.setItem('cart', JSON.stringify(cart));

    // Menampilkan alert menggunakan Tailwind CSS
    showAlert('Sukses menambahkan produk ke keranjang!');
}

function showAlert(message) {
    const alertContainer = document.getElementById('alertContainer');
    const alertHTML = `
         <div class="flex items-center p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
           <i class="bi bi-cart-check"></i> &nbsp;
            <span class="sr-only">Success</span>
            <div>${message}</div>
        </div>
    
    `;
    
    alertContainer.innerHTML = alertHTML;

    // Hapus alert setelah 3 detik
    setTimeout(() => {
        alertContainer.innerHTML = '';
    }, 3000);
}
</script>
<script> 
    function toggleDropdown(id) {
    const dropdown = document.getElementById(id);
    dropdown.classList.toggle('hidden');
}
</script>
</body>
</html><?php
session_start();
include '../auth/config.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Takaatech - Toko Online Digital.</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.5/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css"/>
   <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/takatech.css">

    <script defer>
        document.addEventListener('DOMContentLoaded', function () {
            const menuBtn = document.getElementById('menu-btn');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('overlay');

            menuBtn.addEventListener('click', () => {
                sidebar.classList.toggle('translate-x-0');
                sidebar.classList.toggle('-translate-x-full');
                overlay.classList.toggle('hidden');
            });

            overlay.addEventListener('click', () => {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            });
        });
    </script>
    <style type="text/css">
        body.dark-mode {
    background-color: #1a202c; /* Dark background */
    color: #e2e8f0; /* Light text color */
}
.dark-mode .bg-white {
    background-color: #2d3748; /* Dark background for elements */
}
.dark-mode .text-gray-900 {
    color: #e2e8f0; /* Light text color */
}
.dark-mode .text-gray-700 {
    color: #edf2f7; /* Light text color */
}
    </style>
</head>
<body>

   <!-- Overlay -->
    <div id="overlay" class="fixed inset-0 bg-black opacity-50 hidden z-999 lg:hidden"></div>

<!-- Sidebar (HP Only) -->
<div id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white transform -translate-x-full transition-transform z-50 lg:hidden">
    <div class="p-6">
        <a href="<?php echo BASE_URL; ?>" class="text-2xl font-bold text-gray-900">Takaatech.</a>
        <nav class="mt-6">
            <a href="<?php echo BASE_URL; ?>" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi bi-house"></i> Beranda</a>
            <a href="<?php echo BASE_URL; ?>#produk" class="block text-gray-700 hover:text-blue-500 py-2" id="produk-link">
                <i class="bi bi-bag-heart"></i> Product</a>
            <?php if (!isset($_SESSION['username'])): ?>
                <a href="<?php echo BASE_URL; ?>auth/login" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk/Daftar</a>
            <?php endif; ?>
            <a href="https://contact.takashopgame.my.id" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi bi-headset"></i> Hubungi Kami</a>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="<?php echo BASE_URL; ?>auth/logout" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-box-arrow-right"></i> Logout</a>
                <a href="<?php echo BASE_URL; ?>user/profile" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-person"></i> Profile</a>    
            <?php endif; ?>
            <a id="dark-mode-btn" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi-brightness-high-fill"></i> Mode</a>
            <div class="relative">
                <button class="block text-gray-700 hover:text-blue-500 py-2 flex items-center w-full" onclick="toggleDropdown('dropdown-fitur')">
                    <i class="bi bi-ui-checks"></i>&nbsp; Fitur
                    <i class="ml-auto bi bi-chevron-down"></i>
                </button>
                <div id="dropdown-fitur" class="hidden mt-2 space-y-2 bg-white shadow-lg rounded">
                    <a href="<?php echo BASE_URL; ?>fitur/to-do-list" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">To-do List</a>
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Coming Soon</a>
                </div>
            </div>
        </nav>
    </div>
</div>

<!-- Navbar (Desktop) -->
<header class="bg-white shadow lg:block hidden fixed w-full z-50">
    <div class="container mx-auto px-4 py-6 flex justify-between items-center">
        <a href="<?php echo BASE_URL; ?>" class="text-2xl font-bold text-gray-900">Takaatech.</a>
        <nav class="flex space-x-4 items-center">
            <a href="<?php echo BASE_URL; ?>" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi bi-house"></i> Beranda</a>
            <a href="<?php echo BASE_URL; ?>#produk" class="block text-gray-700 hover:text-blue-500 py-2" id="produk-link">
                <i class="bi bi-bag-heart"></i> Product</a>
            <a href="<?php echo BASE_URL; ?>cart.php" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi bi-cart"></i> Cart</a> <!-- Added Cart Link -->
            <?php if (!isset($_SESSION['username'])): ?>
                <a href="<?php echo BASE_URL; ?>auth/login" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk/Daftar</a>
            <?php endif; ?>
            <a href="https://contact.takashopgame.my.id" class="block text-gray-700 hover:text-blue-500 py-2">
                <i class="bi bi-headset"></i> Hubungi Kami</a>
            <?php if (isset($_SESSION['username'])): ?>
                <a href="<?php echo BASE_URL; ?>auth/logout" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-box-arrow-right"></i> Logout</a>
                <a href="<?php echo BASE_URL; ?>user/profile" class="block text-gray-700 hover:text-blue-500 py-2">
                    <i class="bi bi-person"></i> Profile</a>    
            <?php endif; ?>
        </nav>
    </div>
</header>

<!-- Header for Mobile -->
<header class="bg-white shadow lg:hidden fixed w-full z-50">
    <div class="container mx-auto px-4 py-6 flex justify-between items-center">
        <a href="<?php echo BASE_URL; ?>" class="md:text-2xl text-4sm font-bold text-gray-900">Takaatech.</a>

            <a href="<?php echo BASE_URL; ?>cart.php" class="block text-gray-700 hover:text-blue-500 py-2" style="margin-left: 200px;">
                <i class="bi bi-cart"></i></a>

            <button id="menu-btn" class="text-gray-700 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                </svg>
            </button>
        </div>
    </div>
</header>


    <!-- Main Content -->
    <div class="container mx-auto px-4 py-12">
        <!-- Gambar -->
        <div class="mb-6 shadow-md">
            <img src="<?php echo BASE_URL; ?>assets/img/v1.png" alt="Detail Image" class="w-full h-auto object-cover rounded-lg shadow-lg" style="margin-top: 50px;">
        </div>

        <!-- Paragraf Panjang -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-6">
                        <h2 class="text-xl font-bold mb-2">- Deskripsi Produk</h2>
                        <p class="text-gray-700 mb-4">
                        1. Dibuat Dengan HTML CSS DAN JS <br>
                        2. Transaksi Manual (Diproses manual oleh pemilik website) <br>
                        3. Fitur Login & Register <br>
                        4. Fitur Search Produk <br>
                        5. Terintegrasi API WhatsApp <br>
                        6. Setting Harga, Gambar, Produk <br>
                        7. Full Responsive <br>
                        8. Aman Dari Backdoor <br> <br> 
                        <a class="text-white bg-gray-800 hover:bg-gray-900 focus:outline-none focus:ring-4 focus:ring-gray-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-gray-800 dark:hover:bg-gray-700 dark:focus:ring-gray-700 dark:border-gray-700" href="https://demov1.osakaa.my.id"><i class="bi bi-laptop-fill"></i> Demo</a>
                        </p>
                    </div>
                </div>
            </div>


<!-- Footer -->
<footer class="bg-white text-gray-900 py-6 shadow-lg" aria-labelledby="footer-heading">
    <h2 id="footer-heading" class="sr-only">Takatech</h2>
    <div class="container mx-auto pb-8">
        <div class="xl:grid xl:grid-cols-3 xl:gap-8">
            <!-- Logo dan Deskripsi -->
            <div class="space-y-8">
                <img alt="Logo" src="<?php echo BASE_URL; ?>assets/img/taka-mark.png" class="h-16 w-auto"/>
                <p class="desk text-2sm leading-6 text-gray-900">
                    Buruan kembangin toko kalian bersama kami. Souce Code yang kami jual 100% aman dan tidak ada virus backdoor sama sekali loh !!! Tunggu apa lagi, ayo belanja sekarang di takatech.
                </p>
                <div class="flex space-x-6"></div>
            </div>

            <!-- Lainnya & Peta Situs -->
            <div class="mt-16 grid grid-cols-2 gap-8 xl:col-span-2 xl:mt-0">
                <div class="md:grid md:grid-cols-2 md:gap-8">
                    <div>
                        <h3 class="text-2sm font-semibold leading-6 text-blue-500 ml-1">Lainnya</h3>
                        <ul role="list" class="mt-6 space-y-4">
                            <li>
                                <a href="<?php echo BASE_URL; ?>cara-belanja" class="text-2sm leading-6 text-gray-900 hover:text-blue-300 ml-1">Cara Belanja</a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>terms" class="text-2sm leading-6 text-gray-900 hover:text-blue-300 ml-1">Kebijakan Privasi</a>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-10 md:mt-0">
                        <h3 class="text-sm font-semibold leading-6 text-blue-500 ml-1">Peta Situs</h3>
                        <ul role="list" class="mt-6 space-y-4">
                            <li>
                                <a href="<?php echo BASE_URL; ?>" class="text-2sm leading-6 text-gray-900 hover:text-blue-300 ml-1">Beranda</a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>auth/login" class="text-2sm leading-6 text-gray-900 hover:text-blue-300 ml-1">Masuk</a>
                            </li>
                            <li>
                                <a href="<?php echo BASE_URL; ?>auth/regist" class="text-2sm leading-6 text-gray-900 hover:text-blue-300 ml-1">Daftar</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Dukungan & Partnership -->
                <div class="md:grid md:grid-cols-2 md:gap-8">
                    <div>
                        <h3 class="text-2sm font-semibold leading-6 text-blue-500">Dukungan</h3>
                        <ul role="list" class="mt-6 space-y-4">
                            <li>
                                <a href="https://wa.me/6289654791642" class="text-2sm leading-6 text-gray-900 hover:text-blue-300" target="_blank" rel="noopener noreferrer">WhatsApp</a>
                            </li>
                            <li>
                                <a href="https://instagram.com/takashopgame.id" class="text-2sm leading-6 text-gray-900 hover:text-blue-300" target="_blank" rel="noopener noreferrer">Instagram</a>
                            </li>
                        </ul>
                    </div>
                    <div class="mt-10 md:mt-0">
                        <h3 class="text-sm font-semibold leading-6 text-blue-500">Partnership</h3>
                        <ul role="list" class="mt-6 space-y-4">
                            <li>
                                <a href="https://takashopgame.my.id" class="text-2sm leading-6 text-gray-900 hover:text-blue-300">Takashopgame.id</a>
                            </li>
                            <li>
                                <a href="https://wa.me/6289654791642" class="text-2sm leading-6 text-gray-900 hover:text-blue-300">Jasa Pembuatan Website</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Copyright -->
        <div class="mt-16 border-t border-gray-800 pt-8 sm:mt-20 lg:mt-24">
            <p class="text-2sm text-center leading-5 text-gray-900">© 2023 takatech. All rights reserved.</p>
        </div>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const darkModeBtn = document.getElementById('dark-mode-btn');
        const body = document.body;
        const icon = darkModeBtn.querySelector('i');

        // Check if dark mode is saved in localStorage
        if (localStorage.getItem('theme') === 'dark') {
            body.classList.add('dark-mode');
            icon.classList.remove('bi-moon-fill');
            icon.classList.add('bi-brightness-high-fill');
        }

        darkModeBtn.addEventListener('click', () => {
            console.log('Button dark mode diklik');
            body.classList.toggle('dark-mode');

            if (body.classList.contains('dark-mode')) {
                localStorage.setItem('theme', 'dark');
                icon.classList.remove('bi-moon-fill');
                icon.classList.add('bi-brightness-high-fill');
            } else {
                localStorage.setItem('theme', 'light');
                icon.classList.remove('bi-brightness-high-fill');
                icon.classList.add('bi-moon-fill');
            }
        });
    });
</script>
<script>
function addToCart(title, quantity, imageUrl, price) {
    let cart = JSON.parse(localStorage.getItem('cart')) || [];

    // Pastikan cart adalah array
    if (!Array.isArray(cart)) {
        cart = [];
    }

    let productIndex = cart.findIndex(item => item.title === title);

    if (productIndex !== -1) {
        cart[productIndex].quantity += quantity;
    } else {
        let product = { title, quantity, imageUrl, price };
        cart.push(product);
    }

    localStorage.setItem('cart', JSON.stringify(cart));

    // Menampilkan alert menggunakan Tailwind CSS
    showAlert('Sukses menambahkan produk ke keranjang!');
}

function showAlert(message) {
    const alertContainer = document.getElementById('alertContainer');
    const alertHTML = `
         <div class="flex items-center p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg" role="alert">
           <i class="bi bi-cart-check"></i> &nbsp;
            <span class="sr-only">Success</span>
            <div>${message}</div>
        </div>
    
    `;
    
    alertContainer.innerHTML = alertHTML;

    // Hapus alert setelah 3 detik
    setTimeout(() => {
        alertContainer.innerHTML = '';
    }, 3000);
}
</script>
<script> 
    function toggleDropdown(id) {
    const dropdown = document.getElementById(id);
    dropdown.classList.toggle('hidden');
}
</script>
</body>
</html>