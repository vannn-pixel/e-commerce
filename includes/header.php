<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../config/db.php'; 

// Hitung total item keranjang
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ElectroTech - Toko Elektronik Modern</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        /* Glassmorphism Navbar */
        .glass-nav {
            background: rgba(30, 58, 138, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }

        /* LOGIKA DROPDOWN ANTI-HILANG (PENTING) */
        /* Menggunakan visibility agar transisi opacity berjalan */
        .group:hover .dropdown-menu {
            visibility: visible;
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto; /* Aktifkan klik saat muncul */
        }
        
        /* Search Input Animation */
        .search-container:focus-within {
            transform: scale(1.02);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.4);
            border-color: #60a5fa;
        }

        /* Custom Scrollbar for Mini Cart */
        .scrollbar-hide::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>
<body class="bg-gray-50 flex flex-col min-h-screen text-gray-800 antialiased selection:bg-cyan-500 selection:text-white">
    
    <nav id="navbar" class="fixed w-full z-50 transition-all duration-300 bg-blue-900 text-white border-b border-blue-800 h-20 flex items-center">
        <div class="container mx-auto px-4 lg:px-8">
            <div class="flex justify-between items-center w-full">
                
                <a href="index.php" class="flex items-center gap-3 group shrink-0">
                    <div class="relative w-10 h-10 flex items-center justify-center">
                        <div class="absolute inset-0 bg-cyan-400 rounded-xl rotate-6 group-hover:rotate-12 transition-transform duration-300 opacity-20"></div>
                        <div class="relative bg-white text-blue-900 w-full h-full rounded-xl flex items-center justify-center shadow-lg z-10 border border-blue-100">
                            <i class="fas fa-bolt text-xl text-transparent bg-clip-text bg-gradient-to-tr from-blue-600 to-cyan-500"></i>
                        </div>
                    </div>
                    <div class="flex flex-col leading-none">
                        <span class="text-xl font-extrabold tracking-tight text-white group-hover:text-cyan-300 transition-colors">ElectroTech</span>
                        <span class="text-[10px] text-blue-200 uppercase tracking-[0.2em] font-medium">Store</span>
                    </div>
                </a>

                <div class="hidden md:block flex-grow max-w-xl mx-8 relative z-20">
                    <form action="index.php" method="GET">
                        <div class="search-container flex items-center w-full bg-white rounded-full h-11 pr-1 pl-4 transition-all duration-300 shadow-lg shadow-blue-900/20">
                            <i class="fas fa-search text-gray-400 mr-3"></i>
                            <input type="text" name="q" 
                                   value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>" 
                                   placeholder="Cari produk impianmu..." 
                                   class="flex-grow bg-transparent border-none text-gray-700 placeholder-gray-400 text-sm focus:ring-0 focus:outline-none h-full w-full">
                            
                            <button type="submit" class="bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-700 hover:to-blue-600 text-white px-6 h-9 rounded-full text-sm font-semibold transition-all shadow-md transform active:scale-95 ml-2">
                                Cari
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="hidden md:flex items-center gap-5">
                    
                    <a href="index.php" class="p-2 text-blue-200 hover:text-white transition-colors flex flex-col items-center gap-1 group">
                        <i class="fas fa-home text-lg group-hover:-translate-y-1 transition-transform"></i>
                        <span class="text-[10px] font-bold uppercase tracking-wide opacity-0 group-hover:opacity-100 transition-opacity -mb-3">Home</span>
                    </a>

                    <div class="h-8 w-[1px] bg-blue-700/50 mx-1"></div>

                    <div class="relative group h-20 flex items-center z-50">
                        <a href="cart.php" class="relative group p-2">
                            <i class="fas fa-shopping-cart text-xl text-white group-hover:text-blue-200 transition-colors duration-300"></i>

                            <?php 
                            // Menghitung total item (jika session cart ada)
                            $cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
                            
                            if($cart_count > 0): 
                            ?>
                                <span class="absolute top-0 right-0 -mt-1 -mr-1 flex items-center justify-center min-w-[1.25rem] h-5 px-1 bg-red-600 text-white text-[10px] font-bold rounded-full border-2 border-blue-900 shadow-sm">
                                    <?= $cart_count > 99 ? '99+' : $cart_count ?>
                                </span>
                            <?php endif; ?>
                        </a>

                        <div class="dropdown-menu absolute top-[60px] -right-20 pt-4 w-80 invisible opacity-0 transform translate-y-4 transition-all duration-300 ease-out pointer-events-none">
                            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden ring-1 ring-black ring-opacity-5 relative">
                                <div class="absolute -top-2 right-[90px] w-4 h-4 bg-white rotate-45 transform border-t border-l border-gray-100"></div>

                                <div class="p-4 border-b border-gray-100 flex justify-between items-center bg-gray-50">
                                    <span class="font-bold text-gray-800 text-sm">Keranjang Belanja</span>
                                    <span class="text-xs text-blue-600 font-semibold bg-blue-50 px-2 py-1 rounded-full"><?= $cart_count ?> Item</span>
                                </div>

                                <div class="max-h-60 overflow-y-auto p-4 space-y-3 scrollbar-hide">
                                    <?php if($cart_count > 0): ?>
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                                                <i class="fas fa-image"></i>
                                            </div>
                                            <div class="flex-grow">
                                                <p class="text-sm font-semibold text-gray-800 line-clamp-1">Produk di Keranjang...</p>
                                                <p class="text-xs text-gray-500">Lihat detail di halaman keranjang</p>
                                            </div>
                                        </div>
                                        <?php if($cart_count > 1): ?>
                                            <p class="text-xs text-center text-gray-400 italic">...dan <?= $cart_count - 1 ?> item lainnya</p>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <div class="text-center py-6">
                                            <i class="fas fa-shopping-basket text-4xl text-gray-200 mb-2"></i>
                                            <p class="text-sm text-gray-500">Keranjang masih kosong</p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="p-4 bg-gray-50 border-t border-gray-100">
                                    <a href="cart.php" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-xl text-sm transition-colors shadow-lg shadow-blue-500/30">
                                        Lihat Keranjang
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <div class="relative group h-20 flex items-center ml-2 z-50">
                            <button class="flex items-center gap-3 focus:outline-none group-hover:bg-blue-800/50 py-1.5 px-2 pl-1.5 rounded-full border border-transparent group-hover:border-blue-700 transition-all duration-300">
                                <div class="w-9 h-9 bg-gradient-to-br from-cyan-400 to-blue-500 rounded-full flex items-center justify-center text-white font-bold text-sm shadow ring-2 ring-transparent group-hover:ring-cyan-300/50 transition-all">
                                    <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
                                </div>
                                <div class="text-left hidden lg:block pr-2">
                                    <p class="text-[10px] text-blue-300 uppercase tracking-wider font-bold">Halo,</p>
                                    <p class="text-sm font-bold text-white leading-none max-w-[80px] truncate"><?= explode(' ', $_SESSION['name'])[0] ?></p>
                                </div>
                                <i class="fas fa-chevron-down text-xs text-blue-300 group-hover:text-white group-hover:rotate-180 transition-transform duration-300 pr-2"></i>
                            </button>

                            <div class="dropdown-menu absolute top-[60px] right-0 pt-4 w-64 invisible opacity-0 transform translate-y-4 transition-all duration-300 ease-out pointer-events-none">
                                <div class="bg-white rounded-2xl shadow-2xl overflow-hidden ring-1 ring-black ring-opacity-5 relative">
                                    <div class="absolute -top-2 right-6 w-4 h-4 bg-white rotate-45 transform border-t border-l border-gray-100"></div>

                                    <div class="px-6 py-5 bg-gradient-to-r from-blue-50 to-indigo-50 border-b border-gray-100">
                                        <p class="text-xs text-blue-600 font-bold uppercase tracking-wider mb-1">Akun Terdaftar</p>
                                        <p class="font-bold text-gray-900 truncate text-lg"><?= $_SESSION['name'] ?></p>
                                        <p class="text-xs text-gray-500 truncate mt-0.5">Member since 2024</p>
                                    </div>
                                    
                                    <div class="py-2">
                                        <?php if($_SESSION['role'] === 'admin'): ?>
                                            <a href="admin/index.php" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-50 text-gray-700 hover:text-blue-600 transition group/item">
                                                <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center group-hover/item:scale-110 transition-transform">
                                                    <i class="fas fa-tachometer-alt text-xs"></i>
                                                </div>
                                                <span class="font-medium text-sm">Admin Dashboard</span>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <a href="orders.php" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-50 text-gray-700 hover:text-blue-600 transition group/item">
                                            <div class="w-8 h-8 rounded-lg bg-purple-100 text-purple-600 flex items-center justify-center group-hover/item:scale-110 transition-transform">
                                                <i class="fas fa-receipt text-xs"></i>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="font-medium text-sm">Pesanan Saya</span>
                                                <span class="text-[10px] text-gray-400">Cek status pengiriman</span>
                                            </div>
                                        </a>

                                        <a href="cart.php" class="flex items-center gap-3 px-6 py-3 hover:bg-gray-50 text-gray-700 hover:text-blue-600 transition group/item">
                                            <div class="w-8 h-8 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center group-hover/item:scale-110 transition-transform relative">
                                                <i class="fas fa-shopping-bag text-xs"></i>
                                                <?php if($cart_count > 0): ?><div class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></div><?php endif; ?>
                                            </div>
                                            <span class="font-medium text-sm">Keranjang Belanja</span>
                                        </a>
                                    </div>

                                    <div class="border-t border-gray-100"></div>
                                    
                                    <a href="logout.php" class="flex items-center gap-3 px-6 py-4 hover:bg-red-50 text-red-600 transition font-medium group/item">
                                        <i class="fas fa-sign-out-alt w-5 text-center group-hover/item:-translate-x-1 transition-transform"></i>
                                        Keluar
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="flex items-center gap-3 ml-2">
                            <a href="login.php" class="px-5 py-2 text-sm font-bold text-blue-200 hover:text-white transition-colors">Masuk</a>
                            <a href="register.php" class="bg-gradient-to-r from-cyan-500 to-blue-500 hover:from-cyan-400 hover:to-blue-400 text-white font-bold text-sm px-6 py-2.5 rounded-full shadow-lg shadow-cyan-500/30 transition transform hover:-translate-y-0.5">
                                Daftar
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <button id="mobile-menu-btn" class="md:hidden p-2 text-blue-200 hover:text-white rounded-lg hover:bg-blue-800 transition">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>

            <div id="mobile-menu" class="hidden md:hidden absolute left-0 top-20 w-full bg-blue-900 border-b border-blue-800 shadow-2xl animate-fade-in-down origin-top">
                <div class="p-4 space-y-4">
                    <form action="index.php" method="GET" class="relative">
                        <input type="text" name="q" placeholder="Cari produk..." class="w-full py-3 pl-10 pr-4 rounded-xl bg-blue-800 border border-blue-700 text-white text-sm focus:outline-none focus:border-cyan-400 placeholder-blue-300">
                        <i class="fas fa-search absolute left-3.5 top-3.5 text-blue-300"></i>
                    </form>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <a href="index.php" class="bg-blue-800/50 p-4 rounded-xl text-center hover:bg-blue-800 transition border border-blue-700">
                            <i class="fas fa-home text-2xl mb-2 text-cyan-400"></i>
                            <p class="text-xs font-bold text-blue-200">Beranda</p>
                        </a>
                        <a href="cart.php" class="bg-blue-800/50 p-4 rounded-xl text-center hover:bg-blue-800 transition border border-blue-700 relative">
                            <i class="fas fa-shopping-cart text-2xl mb-2 text-pink-400"></i>
                            <?php if($cart_count > 0): ?>
                                <span class="absolute top-3 right-3 bg-red-500 w-2 h-2 rounded-full animate-ping"></span>
                            <?php endif; ?>
                            <p class="text-xs font-bold text-blue-200">Keranjang</p>
                        </a>
                    </div>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <div class="bg-blue-800 rounded-xl p-4 border border-blue-700">
                            <div class="flex items-center gap-3 mb-4 border-b border-blue-700 pb-3">
                                <div class="w-10 h-10 bg-white text-blue-900 rounded-full flex items-center justify-center font-bold">
                                    <?= strtoupper(substr($_SESSION['name'], 0, 1)) ?>
                                </div>
                                <div>
                                    <p class="text-xs text-blue-300">Halo, User</p>
                                    <p class="font-bold text-white"><?= $_SESSION['name'] ?></p>
                                </div>
                            </div>
                            <div class="space-y-2">
                                <a href="orders.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-blue-700 transition text-sm text-blue-200">
                                    <i class="fas fa-receipt w-5 text-center text-cyan-400"></i> Pesanan Saya
                                </a>
                                <a href="logout.php" class="flex items-center gap-3 p-3 rounded-lg hover:bg-red-900/20 text-red-400 transition text-sm mt-2">
                                    <i class="fas fa-sign-out-alt w-5 text-center"></i> Keluar
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col gap-3">
                            <a href="login.php" class="w-full text-center py-3 border border-blue-500 text-white rounded-xl hover:bg-blue-800 transition font-bold">Masuk</a>
                            <a href="register.php" class="w-full text-center py-3 bg-white text-blue-900 rounded-xl hover:bg-blue-50 transition font-bold shadow-lg">Daftar Akun</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="h-24 md:h-28"></div>
    
    <script>
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const navbar = document.getElementById('navbar');

        mobileBtn.addEventListener('click', () => { 
            mobileMenu.classList.toggle('hidden'); 
        });

        // Efek Scroll Glassmorphism
        window.addEventListener('scroll', () => {
            if (window.scrollY > 20) {
                navbar.classList.add('glass-nav', 'h-[70px]');
                navbar.classList.remove('h-20', 'bg-blue-900');
            } else {
                navbar.classList.remove('glass-nav', 'h-[70px]');
                navbar.classList.add('h-20', 'bg-blue-900');
            }
        });
    </script>
    
    <main class="flex-grow container mx-auto px-4 py-6 relative z-10 animate-fade-in-up">