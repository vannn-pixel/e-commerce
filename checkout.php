<?php 
require_once 'includes/header.php'; 

// --- [LOGIKA CEK LOGIN & SESSION KERANJANG] ---
if (!isset($_SESSION['user_id'])) {
    echo "<script>
        Swal.fire({
            icon: 'warning',
            title: 'Login Diperlukan',
            text: 'Silakan login untuk melanjutkan checkout',
            confirmButtonColor: '#2563EB'
        }).then(() => { window.location='login.php'; });
    </script>";
    exit;
}

if (empty($_SESSION['cart'])) {
    echo "<script>window.location='index.php';</script>";
    exit;
}

// --- [AMBIL DATA KERANJANG] ---
$cart_items_display = [];
$subtotal_display = 0;
$ids = implode(',', array_keys($_SESSION['cart']));
if ($ids) {
    $stmt_display = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    while($row = $stmt_display->fetch()) {
        $qty = $_SESSION['cart'][$row['id']];
        $row['qty'] = $qty;
        $row['subtotal'] = $row['price'] * $qty;
        $subtotal_display += $row['subtotal'];
        $cart_items_display[] = $row;
    }
}
$shipping_cost = 0; 
$grand_total = $subtotal_display + $shipping_cost;

// --- [PROSES ORDER (SERVER SIDE)] ---
// Tambahkan pengecekan 'is_checkout_submit' agar tidak bentrok dengan POST dari cart.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['is_checkout_submit'])) {
    $address = htmlspecialchars($_POST['address']);
    $payment_method = htmlspecialchars($_POST['payment_group']); 
    $selected_bank = isset($_POST['bank_selection']) ? htmlspecialchars($_POST['bank_selection']) : '';
    
    // --- VALIDASI PHP ---
    if ($payment_method === 'TRANSFER' && empty($selected_bank)) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'warning',
                    title: 'Metode Pembayaran Belum Lengkap',
                    text: 'Anda memilih Transfer Bank namun belum memilih Bank Tujuan.',
                    confirmButtonColor: '#2563EB'
                });
            });
        </script>";
    } else {
        // Tentukan String Metode Pembayaran
        if ($payment_method === 'TRANSFER') {
            $final_payment_info = "Transfer Bank ($selected_bank)";
        } elseif ($payment_method === 'QRIS') {
            $final_payment_info = "QRIS (E-Wallet)";
        } else {
            $final_payment_info = "COD (Bayar di Tempat)";
        }

        $user_id = $_SESSION['user_id'];
        
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
            $products = $stmt->fetchAll();
            
            $total_price_db = 0;
            foreach($products as $p) {
                $total_price_db += $p['price'] * $_SESSION['cart'][$p['id']];
            }
            $total_price_db += $shipping_cost;

            $full_address_info = $address . " | Pembayaran: " . $final_payment_info;

            // Insert ke tabel orders
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, address, status, created_at) VALUES (?, ?, ?, 'pending', NOW())");
            $stmt->execute([$user_id, $total_price_db, $full_address_info]);
            
            $order_id = $pdo->lastInsertId();

            // Insert order_items & Kurangi Stok
            $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt_stock = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

            foreach($products as $p) {
                $qty = $_SESSION['cart'][$p['id']];
                $stmt_item->execute([$order_id, $p['id'], $qty, $p['price']]);
                $stmt_stock->execute([$qty, $p['id']]);
            }

            $pdo->commit();
            unset($_SESSION['cart']);
            echo "<script>window.location='payment_success.php?id=" . $order_id . "';</script>";
            exit;

        } catch (Exception $e) {
            $pdo->rollBack();
            $error_msg = $e->getMessage();
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Memproses',
                    text: 'Terjadi kesalahan sistem: $error_msg'
                });
            </script>";
        }
    }
}
?>

<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<style>
    /* Styling Scrollbar */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f1f1; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
    
    /* Animasi Fade & Shake */
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-down { animation: fadeInDown 0.3s ease-out forwards; }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-4px); }
        20%, 40%, 60%, 80% { transform: translateX(4px); }
    }
    .animate-shake {
        animation: shake 0.5s cubic-bezier(.36,.07,.19,.97) both;
        border-color: #ef4444 !important; /* Border Merah */
        background-color: #fef2f2 !important; /* Bg Merah Muda */
    }

    /* --- [PRELOADER STYLES - FIXED] --- */
    .loader-overlay-fixed {
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: linear-gradient(to right, #1e3a8a, #312e81, #1e40af);
        display: flex; /* Default tampil */
        justify-content: center;
        align-items: center;
        flex-direction: column;
        transition: opacity 0.8s ease-out, visibility 0.8s ease-out;
    }

    /* PERBAIKAN: Pastikan element hidden benar-benar hilang agar bisa klik form */
    .loader-overlay-fixed.hidden {
        display: none !important;
        pointer-events: none !important;
    }

    .loader-ring {
        width: 80px;
        height: 80px;
        border: 4px solid rgba(255, 255, 255, 0.05);
        border-top: 4px solid #60a5fa;
        border-right: 4px solid #3b82f6;
        border-radius: 50%;
        animation: spin 1s cubic-bezier(0.55, 0.055, 0.675, 0.19) infinite;
        position: relative;
        box-shadow: 0 0 15px rgba(59, 130, 246, 0.4);
    }

    .loader-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 1.5rem;
        animation: pulse 1.5s infinite ease-in-out;
    }

    .loader-text {
        margin-top: 25px;
        color: #93c5fd;
        font-family: 'Courier New', Courier, monospace;
        letter-spacing: 4px;
        font-size: 0.85rem;
        font-weight: bold;
        text-transform: uppercase;
        animation: blink 2s infinite;
    }

    /* Class untuk menghilangkan preloader awal */
    .preloader-hidden { 
        opacity: 0; 
        visibility: hidden; 
        pointer-events: none; /* PENTING: Agar tembus klik */
    }

    /* Keyframes */
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    @keyframes pulse { 0%, 100% { transform: translate(-50%, -50%) scale(0.85); opacity: 0.8; } 50% { transform: translate(-50%, -50%) scale(1.1); opacity: 1; } }
    @keyframes blink { 0%, 100% { opacity: 0.4; } 50% { opacity: 1; } }
</style>

<div id="page-preloader" class="loader-overlay-fixed">
    <div class="relative">
        <div class="loader-ring"></div>
        <div class="loader-icon"><i class="fas fa-wallet"></i></div>
    </div>
    <div class="loader-text">Memuat Pembayaran...</div>
</div>

<script>
    // Hilangkan preloader saat halaman selesai dimuat
    window.addEventListener('load', () => {
        const preloader = document.getElementById('page-preloader');
        // Tambahkan delay sedikit agar transisi halus
        setTimeout(() => { 
            preloader.classList.add('preloader-hidden'); 
        }, 800);
        
        // Init AOS
        setTimeout(() => {
            AOS.init({ once: true, offset: 50, duration: 800 });
        }, 600);
    });
</script>

<div class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-4">
        
        <div class="text-center mb-10" data-aos="fade-down">
            <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Checkout Aman</h1>
            <p class="text-gray-500">Selesaikan pesanan Anda langkah demi langkah.</p>
        </div>

        <form method="POST" id="checkoutForm" onsubmit="return showLoading()">
            <input type="hidden" name="is_checkout_submit" value="1">
            <div class="flex flex-col lg:flex-row gap-8 max-w-6xl mx-auto">
                
                <div class="w-full lg:w-2/3 space-y-6">
                    
                    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                        <div class="flex items-center gap-3 mb-6 border-b pb-4 border-gray-100">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">1</div>
                            <h2 class="text-lg font-bold text-gray-800">Alamat Pengiriman</h2>
                        </div>
                        <div class="space-y-4">
                            <label class="block text-sm font-medium text-gray-700">Detail Alamat Lengkap</label>
                            <textarea name="address" required placeholder="Contoh: Jl. Merdeka No. 45, RT 01/RW 02, Kec. Coblong, Bandung (Pagar Hitam)" class="w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition h-32 text-gray-700 leading-relaxed resize-none text-sm"></textarea>
                        </div>
                    </div>

                    <div class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                        <div class="flex items-center gap-3 mb-6 border-b pb-4 border-gray-100">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-sm">2</div>
                            <h2 class="text-lg font-bold text-gray-800">Pilih Metode Pembayaran</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                            <label class="cursor-pointer">
                                <input type="radio" name="payment_group" value="TRANSFER" class="peer sr-only" checked onchange="togglePaymentDetail('transfer')">
                                <div class="text-center p-4 rounded-xl border-2 border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition hover:bg-gray-50 h-full flex flex-col justify-center items-center gap-2">
                                    <i class="fas fa-university text-2xl text-gray-600 peer-checked:text-blue-600"></i>
                                    <div class="font-bold text-sm text-gray-700 peer-checked:text-blue-800">Transfer Bank</div>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="payment_group" value="QRIS" class="peer sr-only" onchange="togglePaymentDetail('qris')">
                                <div class="text-center p-4 rounded-xl border-2 border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition hover:bg-gray-50 h-full flex flex-col justify-center items-center gap-2">
                                    <i class="fas fa-qrcode text-2xl text-gray-600 peer-checked:text-blue-600"></i>
                                    <div class="font-bold text-sm text-gray-700 peer-checked:text-blue-800">QRIS</div>
                                </div>
                            </label>

                            <label class="cursor-pointer">
                                <input type="radio" name="payment_group" value="COD" class="peer sr-only" onchange="togglePaymentDetail('cod')">
                                <div class="text-center p-4 rounded-xl border-2 border-gray-200 peer-checked:border-blue-600 peer-checked:bg-blue-50 transition hover:bg-gray-50 h-full flex flex-col justify-center items-center gap-2">
                                    <i class="fas fa-truck text-2xl text-gray-600 peer-checked:text-blue-600"></i>
                                    <div class="font-bold text-sm text-gray-700 peer-checked:text-blue-800">COD</div>
                                </div>
                            </label>
                        </div>

                        <div id="transfer-section" class="space-y-6 animate-fade-in-down transition-all duration-300 rounded-xl p-2">
                            <div>
                                <h3 class="text-sm font-semibold text-gray-700 mb-3">Pilih Bank Tujuan:</h3>
                                <div class="space-y-3">
                                    <label class="block relative cursor-pointer group">
                                        <input type="radio" name="bank_selection" value="BCA" class="peer sr-only">
                                        <div class="p-4 border rounded-xl hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:ring-1 peer-checked:ring-blue-500 transition bg-white flex items-center justify-between">
                                            <div class="flex items-center gap-4">
                                                <div class="w-14 h-9 bg-white border rounded flex items-center justify-center overflow-hidden">
                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/Bank_Central_Asia.svg/2560px-Bank_Central_Asia.svg.png" class="h-4 object-contain" alt="BCA">
                                                </div>
                                                <div>
                                                    <div class="font-bold text-gray-800 text-sm">Bank BCA</div>
                                                    <div class="text-xs text-gray-500">Cek Otomatis</div>
                                                </div>
                                            </div>
                                            <div class="hidden peer-checked:block text-blue-600"><i class="fas fa-check-circle"></i></div>
                                        </div>
                                        <div class="hidden peer-checked:block mt-2 pl-2 border-l-2 border-gray-200 ml-4 pb-2">
                                            <div class="bg-gray-50 p-3 rounded-lg flex justify-between items-center">
                                                <div>
                                                    <p class="font-mono font-bold text-lg text-gray-800 tracking-wide" id="rek-bca">1234 5678 90</p>
                                                    <p class="text-xs text-gray-500">a/n PT ElectroTech</p>
                                                </div>
                                                <button type="button" onclick="copyToClipboard('rek-bca')" class="text-blue-600 text-xs font-bold hover:bg-blue-100 px-3 py-1 rounded transition">SALIN</button>
                                            </div>
                                        </div>
                                    </label>

                                    <label class="block relative cursor-pointer group">
                                        <input type="radio" name="bank_selection" value="MANDIRI" class="peer sr-only">
                                        <div class="p-4 border rounded-xl hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:ring-1 peer-checked:ring-blue-500 transition bg-white flex items-center justify-between">
                                            <div class="flex items-center gap-4">
                                                <div class="w-14 h-9 bg-white border rounded flex items-center justify-center overflow-hidden">
                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/ad/Bank_Mandiri_logo_2016.svg/2560px-Bank_Mandiri_logo_2016.svg.png" class="h-4 object-contain" alt="Mandiri">
                                                </div>
                                                <div>
                                                    <div class="font-bold text-gray-800 text-sm">Bank Mandiri</div>
                                                    <div class="text-xs text-gray-500">Cek Otomatis</div>
                                                </div>
                                            </div>
                                            <div class="hidden peer-checked:block text-blue-600"><i class="fas fa-check-circle"></i></div>
                                        </div>
                                        <div class="hidden peer-checked:block mt-2 pl-2 border-l-2 border-gray-200 ml-4 pb-2">
                                            <div class="bg-gray-50 p-3 rounded-lg flex justify-between items-center">
                                                <div>
                                                    <p class="font-mono font-bold text-lg text-gray-800 tracking-wide" id="rek-mandiri">123 000 456 7890</p>
                                                    <p class="text-xs text-gray-500">a/n PT ElectroTech</p>
                                                </div>
                                                <button type="button" onclick="copyToClipboard('rek-mandiri')" class="text-blue-600 text-xs font-bold hover:bg-blue-100 px-3 py-1 rounded transition">SALIN</button>
                                            </div>
                                        </div>
                                    </label>

                                    <label class="block relative cursor-pointer group">
                                        <input type="radio" name="bank_selection" value="BRI" class="peer sr-only">
                                        <div class="p-4 border rounded-xl hover:bg-gray-50 peer-checked:border-blue-500 peer-checked:ring-1 peer-checked:ring-blue-500 transition bg-white flex items-center justify-between">
                                            <div class="flex items-center gap-4">
                                                <div class="w-14 h-9 bg-white border rounded flex items-center justify-center overflow-hidden">
                                                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/68/BANK_BRI_logo.svg/1280px-BANK_BRI_logo.svg.png" class="h-6 object-contain" alt="BRI">
                                                </div>
                                                <div>
                                                    <div class="font-bold text-gray-800 text-sm">Bank BRI</div>
                                                    <div class="text-xs text-gray-500">Cek Manual</div>
                                                </div>
                                            </div>
                                            <div class="hidden peer-checked:block text-blue-600"><i class="fas fa-check-circle"></i></div>
                                        </div>
                                        <div class="hidden peer-checked:block mt-2 pl-2 border-l-2 border-gray-200 ml-4 pb-2">
                                            <div class="bg-gray-50 p-3 rounded-lg flex justify-between items-center">
                                                <div>
                                                    <p class="font-mono font-bold text-lg text-gray-800 tracking-wide" id="rek-bri">034 101 000 789 303</p>
                                                    <p class="text-xs text-gray-500">a/n PT ElectroTech</p>
                                                </div>
                                                <button type="button" onclick="copyToClipboard('rek-bri')" class="text-blue-600 text-xs font-bold hover:bg-blue-100 px-3 py-1 rounded transition">SALIN</button>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="bg-blue-50 rounded-xl p-5 border border-blue-100">
                                <h4 class="font-bold text-blue-800 text-sm mb-3 flex items-center gap-2">
                                    <i class="fas fa-info-circle"></i> Cara Pembayaran Transfer
                                </h4>
                                <ol class="list-decimal pl-4 space-y-2 text-xs text-gray-700 leading-relaxed">
                                    <li>Pilih salah satu <strong>Bank Tujuan</strong> di atas.</li>
                                    <li>Salin <strong>Nomor Rekening</strong> yang tertera.</li>
                                    <li>Buka aplikasi <strong>Mobile Banking</strong> atau menuju <strong>ATM</strong> terdekat.</li>
                                    <li>Lakukan transfer sesuai dengan <strong>Total Tagihan</strong>.</li>
                                </ol>
                            </div>
                        </div>

                        <div id="qris-section" class="hidden animate-fade-in-down space-y-6">
                            <div class="flex flex-col items-center">
                                <div class="flex items-center justify-center gap-3 mb-4 opacity-70 grayscale hover:grayscale-0 transition-all duration-300">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/8/86/Gopay_logo.svg" alt="Gopay" class="h-5">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/e/e6/Logo_OVO_purple.svg" alt="OVO" class="h-5">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_dana_blue.svg" alt="Dana" class="h-5">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/f/fe/Shopee.svg" alt="ShopeePay" class="h-5">
                                    <span class="text-xs text-gray-400 font-semibold">+ Lainnya</span>
                                </div>

                                <div class="bg-white border shadow-md rounded-2xl overflow-hidden w-full max-w-xs relative">
                                    <div class="bg-red-600 p-4 text-center relative overflow-hidden">
                                        <div class="absolute inset-0 bg-white opacity-10" style="background-image: radial-gradient(circle, #fff 1px, transparent 1px); background-size: 10px 10px;"></div>
                                        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" alt="QRIS Logo" class="h-8 mx-auto bg-white rounded px-2 py-1 shadow-sm relative z-10">
                                    </div>

                                    <div class="p-6 flex flex-col items-center">
                                        <h3 class="font-bold text-gray-800 text-lg">PT ElectroTech Indonesia</h3>
                                        <p class="text-xs text-gray-500 mb-4">NMID: ID10200300400</p>
                                        
                                        <div class="p-2 border-2 border-gray-800 rounded-lg mb-4 bg-white shadow-inner">
                                            <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" alt="QR Code" class="w-48 h-48 object-contain">
                                        </div>
                                        
                                        <div class="w-full text-center border-t border-dashed border-gray-200 pt-4 mt-1">
                                            <p class="text-xs text-gray-500 mb-1">Total Pembayaran</p>
                                            <p class="font-bold text-xl text-gray-900">Rp <?= number_format($grand_total, 0, ',', '.') ?></p>
                                        </div>
                                    </div>
                                    
                                    <div class="bg-gray-50 px-4 py-2 text-center border-t text-xs text-red-600 font-medium flex items-center justify-center gap-1">
                                        <i class="fas fa-stopwatch"></i> Bayar sebelum 23:59 WIB
                                    </div>
                                </div>
                            </div>

                            <div class="bg-white rounded-xl p-5 border border-gray-200 shadow-sm">
                                <h4 class="font-bold text-gray-800 text-sm mb-3">Cara Scan QRIS:</h4>
                                <ul class="space-y-3">
                                    <li class="flex gap-3 text-xs text-gray-600">
                                        <span class="flex-shrink-0 w-5 h-5 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-[10px]">1</span>
                                        Buka aplikasi E-Wallet (GoPay, OVO, Dana, LinkAja, dll) atau M-Banking.
                                    </li>
                                    <li class="flex gap-3 text-xs text-gray-600">
                                        <span class="flex-shrink-0 w-5 h-5 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-[10px]">2</span>
                                        Scan kode QR di atas.
                                    </li>
                                    <li class="flex gap-3 text-xs text-gray-600">
                                        <span class="flex-shrink-0 w-5 h-5 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-[10px]">3</span>
                                        Periksa nama merchant <strong>PT ElectroTech Indonesia</strong> dan total nominal.
                                    </li>
                                    <li class="flex gap-3 text-xs text-gray-600">
                                        <span class="flex-shrink-0 w-5 h-5 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center font-bold text-[10px]">4</span>
                                        Masukkan PIN Anda dan pembayaran selesai.
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div id="cod-section" class="hidden animate-fade-in-down space-y-4">
                            <div class="bg-orange-50 border border-orange-200 rounded-xl p-6 relative overflow-hidden">
                                <div class="absolute -right-6 -top-6 w-24 h-24 bg-orange-100 rounded-full opacity-50"></div>
                                
                                <div class="flex items-start gap-4 relative z-10">
                                    <div class="bg-white p-3 rounded-full shadow-sm text-orange-600">
                                        <i class="fas fa-hand-holding-dollar text-2xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-bold text-gray-800 text-lg">Bayar di Tempat (COD)</h3>
                                        <p class="text-sm text-gray-600 mt-1">Lakukan pembayaran tunai kepada kurir saat paket diterima.</p>
                                    </div>
                                </div>

                                <div class="mt-6 bg-white/80 backdrop-blur-sm rounded-lg p-4 border border-orange-100">
                                    <div class="flex justify-between items-center text-sm mb-1">
                                        <span class="text-gray-500">Total yang harus dibayar:</span>
                                        <span class="font-bold text-orange-700 text-lg">Rp <?= number_format($grand_total, 0, ',', '.') ?></span>
                                    </div>
                                    <div class="text-[10px] text-gray-400 italic">*Pastikan menyiapkan uang pas untuk memudahkan kurir.</div>
                                </div>
                            </div>

                            <div class="flex gap-3 p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded-r-lg shadow-sm">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mt-0.5"></i>
                                <div class="space-y-1">
                                    <h4 class="text-sm font-bold text-gray-800">Syarat & Ketentuan COD</h4>
                                    <ul class="text-xs text-gray-700 list-disc list-inside space-y-1">
                                        <li>Pastikan <strong>Nomor HP/WhatsApp Aktif</strong> agar kurir bisa mengkonfirmasi pengiriman.</li>
                                        <li>Dilarang menolak paket jika kemasan dalam kondisi baik.</li>
                                        <li>Pembayaran dilakukan sebelum paket dibuka.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="w-full lg:w-1/3">
                    <div class="sticky top-24 bg-white p-6 md:p-8 rounded-2xl shadow-xl shadow-blue-900/5 border border-gray-100" data-aos="fade-left" data-aos-delay="300">
                        <h3 class="text-lg font-bold text-gray-800 mb-6">Ringkasan Pesanan</h3>
                        
                        <div class="space-y-4 mb-6 max-h-60 overflow-y-auto pr-2 custom-scrollbar">
                            <?php foreach($cart_items_display as $item): ?>
                            <div class="flex gap-4 items-start">
                                <div class="w-14 h-14 bg-gray-100 rounded-lg overflow-hidden flex-shrink-0 border">
                                    <img src="assets/images/<?= $item['image'] ?>" alt="Product" class="w-full h-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-xs font-semibold text-gray-800 line-clamp-2"><?= $item['name'] ?></h4>
                                    <p class="text-[10px] text-gray-500 mt-1"><?= $item['qty'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></p>
                                </div>
                                <div class="text-xs font-bold text-gray-700">
                                    Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="border-t border-dashed border-gray-300 my-4"></div>

                        <div class="space-y-2 text-sm text-gray-600 mb-6">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span>Rp <?= number_format($subtotal_display, 0, ',', '.') ?></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Ongkos Kirim</span>
                                <?php if($shipping_cost == 0): ?>
                                    <span class="text-green-600 font-bold text-xs uppercase bg-green-50 px-2 py-0.5 rounded">Gratis</span>
                                <?php else: ?>
                                    <span>Rp <?= number_format($shipping_cost, 0, ',', '.') ?></span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mb-8 pt-4 border-t border-gray-200">
                            <span class="text-base font-bold text-gray-800">Total Tagihan</span>
                            <span class="text-2xl font-extrabold text-blue-600">Rp <?= number_format($grand_total, 0, ',', '.') ?></span>
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-xl hover:shadow-blue-500/30 transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center gap-2 group">
                            <span>Bayar Sekarang</span>
                            <i class="fas fa-lock text-sm opacity-70"></i>
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>
</div>

<div id="loadingOverlay" class="loader-overlay-fixed hidden opacity-0">
    <div class="relative">
        <div class="loader-ring"></div>
        <div class="loader-icon"><i class="fas fa-server"></i></div>
    </div>
    <div class="loader-text">Memproses Transaksi...</div>
</div>

<div id="toast" class="fixed bottom-10 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white px-6 py-3 rounded-full shadow-2xl opacity-0 transition-opacity duration-300 pointer-events-none z-50 text-sm flex items-center gap-2">
    <i class="fas fa-check-circle text-green-400"></i> Disalin!
</div>

<script>
    // 1. Logic Toggle Payment
    function togglePaymentDetail(type) {
        const transferSec = document.getElementById('transfer-section');
        const qrisSec = document.getElementById('qris-section');
        const codSec = document.getElementById('cod-section');
        
        transferSec.classList.add('hidden');
        qrisSec.classList.add('hidden');
        codSec.classList.add('hidden');

        if (type === 'transfer') {
            transferSec.classList.remove('hidden');
        } else if (type === 'qris') {
            qrisSec.classList.remove('hidden');
            resetBankSelection();
        } else if (type === 'cod') {
            codSec.classList.remove('hidden');
            resetBankSelection();
        }
    }

    function resetBankSelection() {
        const radios = document.getElementsByName('bank_selection');
        radios.forEach(r => r.checked = false);
    }

    // 2. Logic Copy to Clipboard
    function copyToClipboard(elementId) {
        const textToCopy = document.getElementById(elementId).innerText.replace(/\s/g, ''); 
        navigator.clipboard.writeText(textToCopy).then(() => {
            const toast = document.getElementById('toast');
            toast.classList.remove('opacity-0');
            setTimeout(() => {
                toast.classList.add('opacity-0');
            }, 2000);
        });
    }

    // 3. Logic Loading & Validasi (SweetAlert2)
    function showLoading() {
        const address = document.querySelector('textarea[name="address"]').value;
        const paymentGroup = document.querySelector('input[name="payment_group"]:checked').value;
        
        // Validasi Alamat
        if(address.trim().length < 10) {
            Swal.fire({
                icon: 'warning',
                title: 'Alamat Belum Lengkap',
                text: 'Mohon isi detail alamat pengiriman minimal 10 karakter agar kurir tidak bingung.',
                confirmButtonColor: '#2563EB'
            });
            return false;
        }

        // Validasi Metode TRANSFER
        if (paymentGroup === 'TRANSFER') {
            const bankSelected = document.querySelector('input[name="bank_selection"]:checked');
            if (!bankSelected) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Metode Pembayaran Belum Lengkap',
                    html: 'Anda memilih metode <b>Transfer Bank</b>, namun belum memilih Bank Tujuan.',
                    confirmButtonText: 'Pilih Bank Sekarang',
                    confirmButtonColor: '#2563EB',
                    backdrop: `rgba(0,0,123,0.1) left top no-repeat`
                }).then((result) => {
                    if (result.isConfirmed) {
                        const transferSection = document.getElementById('transfer-section');
                        transferSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        transferSection.classList.add('animate-shake');
                        setTimeout(() => { transferSection.classList.remove('animate-shake'); }, 500);
                    }
                });
                return false; 
            }
        }
        
        // JIKA VALID: Tampilkan Overlay Loading
        const overlay = document.getElementById('loadingOverlay');
        overlay.classList.remove('hidden'); // Hilangkan display:none
        // Delay sedikit agar transisi opacity bekerja
        setTimeout(() => {
            overlay.classList.remove('opacity-0');
        }, 10);
        
        return true; 
    }
</script>

<?php require_once 'includes/footer.php'; ?>