<?php
session_start();
include './auth/config.php'; // Pastikan file config.php sudah benar dan tersambung ke database

// Ambil data produk dari database
$result = $conn->query("SELECT * FROM products");

// Cek jika query gagal
if (!$result) {
    die("Query error: " . $conn->error);
}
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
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
    .alert {
        transition: opacity 0.5s ease;
        z-index: 9999; /* Menempatkan alert di atas elemen lain */
        padding: 10px 15px; /* Menyesuaikan padding */
        font-size: 14px; /* Menyesuaikan ukuran font */
        max-width: 300px; /* Menentukan lebar maksimum alert */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Menambahkan bayangan */
    }
    .alert-hidden {
        opacity: 0;
        pointer-events: none;
    }
    .alert-icon {
        font-size: 20px; /* Menyesuaikan ukuran ikon */
        margin-right: 8px; /* Jarak antara ikon dan teks */
    }
    .alert-close {
       
    </style>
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
                    <a href="<?php echo BASE_URL; ?>fitur/instagram-downloader" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Instagram Downloader</a>
                    <a href="<?php echo BASE_URL; ?>fitur/cek-nicknameGame" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Cek Nickname Game</a>
                </div>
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
<!-- Checkout Section -->
<div class="container mx-auto px-4 py-1">
    <section style="margin-top:100px;margin-bottom: 100px;">
        <h2 class="text-3xl font-bold text-center mb-6">Checkout</h2>

        <div class="flex flex-col md:flex-row justify-center items-start gap-8">
            <!-- Cart Items -->
            <div class="bg-white p-6 rounded-lg shadow-md w-full md:w-2/3">
                <h3 class="text-2xl font-semibold mb-4">Your Cart</h3>
                <div id="cartItems" class="space-y-4">
                    <!-- Cart items will be populated here using JavaScript -->
                </div>
            </div>

            <!-- Summary -->
            <div class="bg-white p-6 rounded-lg shadow-md w-full md:w-1/3">
                <h3 class="text-2xl font-semibold mb-4">Summary</h3>
                <div class="flex justify-between items-center mb-4">
                    <p class="text-lg">Total</p>
                    <p id="totalPrice" class="text-xl font-semibold">Rp 0</p>
                </div>
                <button id="checkoutBtn" onclick="checkout()" class="w-full bg-blue-500 text-white py-3 rounded-lg hover:bg-blue-600 transition" style="display: none;">
                    Checkout via WhatsApp
                </button>
                <button onclick="clearCart()" class="w-full bg-red-500 text-white py-3 mt-2 rounded-lg hover:bg-red-600 transition">
                    Clear Cart
                </button>
            </div>
        </div>
    </section>
</div>
    <script>
        function updateQuantity(title, delta) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            let productIndex = cart.findIndex(item => item.title === title);

            if (productIndex !== -1) {
                cart[productIndex].quantity += delta;

                // Hapus produk jika quantity menjadi 0 atau kurang
                if (cart[productIndex].quantity <= 0) {
                    cart.splice(productIndex, 1);
                }

                localStorage.setItem('cart', JSON.stringify(cart));
                displayCartItems(); // Update cart display
            }
        }

        function removeItem(title) {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            cart = cart.filter(item => item.title !== title);
            localStorage.setItem('cart', JSON.stringify(cart));
            displayCartItems(); // Update cart display
        }

        function displayCartItems() {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            let cartContainer = document.getElementById('cartItems');
            cartContainer.innerHTML = '';

            if (cart.length === 0) {
                cartContainer.innerHTML = '<p class="text-gray-700 text-lg font-semibold">Cart Anda kosong.</p>';
                document.getElementById('checkoutBtn').style.display = 'none';
                return;
            }

            cart.forEach(item => {
                let price = item.price ? parseFloat(item.price) : 0;
                if (isNaN(price)) price = 0;

                let itemHTML = `
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-4 p-4 flex items-center space-x-4">
                        <img src="${item.imageUrl}" alt="Product Image" class="w-24 h-24 object-cover rounded">
                        <div class="flex-1">
                            <h2 class="text-xl font-semibold mb-2">${item.title}</h2>
                            <p class="text-lg font-medium mb-2">Rp ${price.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</p>
                            <div class="flex items-center mb-2">
                                <button onclick="updateQuantity('${item.title}', -1)" class="bg-gray-500 text-white px-3 py-1 rounded mr-2 hover:bg-gray-600">-</button>
                                <p class="mx-2 text-lg font-medium">${item.quantity}</p>
                                <button onclick="updateQuantity('${item.title}', 1)" class="bg-gray-500 text-white px-3 py-1 rounded ml-2 hover:bg-gray-600">+</button>
                            </div>
                            <button onclick="removeItem('${item.title}')" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                                Hapus
                            </button>
                        </div>
                    </div>
                `;
                cartContainer.innerHTML += itemHTML;
            });

            document.getElementById('checkoutBtn').style.display = 'block';

            // Update total price
            let total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
            document.getElementById('totalPrice').textContent = `Rp ${total.toLocaleString('id-ID', { minimumFractionDigits: 2 })}`;
        }

        function clearCart() {
            localStorage.removeItem('cart');
            displayCartItems(); // Update cart display
        }

        function checkout() {
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            if (cart.length === 0) {
                alert("Keranjang kosong, silakan tambahkan produk terlebih dahulu.");
                return;
            }

            // Buat pesan WhatsApp
            let message = 'Pesanan Saya:%0A';
            cart.forEach(item => {
                message += `> ${item.title}%0A> Jumlah: ${item.quantity} Item %0A> Harga: Rp ${item.price.toLocaleString('id-ID', { minimumFractionDigits: 2 })}%0A`;
            });

            // Tambahkan total harga jika perlu
            let total = cart.reduce((sum, item) => sum + item.price * item.quantity, 0);
            message += `%0A> Total Bayar: Rp ${total.toLocaleString('id-ID', { minimumFractionDigits: 2 })}`;

            // Nomor WhatsApp tujuan
            let phoneNumber = '6289654791642'; // Ganti dengan nomor WhatsApp yang diinginkan

            // Redirect ke URL API WhatsApp
            let whatsappUrl = `https://wa.me/${phoneNumber}?text=${message}`;
            window.open(whatsappUrl, '_blank');
        }

        document.addEventListener('DOMContentLoaded', displayCartItems);
    </script>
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="<?php echo BASE_URL; ?>assets/js/jquery.min.js"></script>
<script src="<?php echo BASE_URL; ?>assets/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>assets/js/jquery.easing.min.js"></script>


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
    function toggleDropdown(id) {
    const dropdown = document.getElementById(id);
    dropdown.classList.toggle('hidden');
}
</script>



</body>
</html>