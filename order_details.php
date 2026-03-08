<?php 
require_once 'includes/header.php'; 
?>

<style>
    /* 1. Container Utama */
    #page-preloader {
        position: fixed;
        inset: 0;
        z-index: 99999;
        background: linear-gradient(to right, #1e3a8a, #1e40af); /* Biru Elegan */
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        transition: opacity 0.8s ease-out, visibility 0.8s ease-out;
    }

    /* 2. Wrapper untuk Ring dan Icon */
    .loader-wrapper {
        position: relative;
        width: 80px;
        height: 80px;
        margin-bottom: 20px;
    }

    /* 3. Lingkaran Luar Berputar */
    .loader-ring {
        position: absolute;
        width: 100%;
        height: 100%;
        border: 4px solid rgba(255, 255, 255, 0.1);
        border-top: 4px solid #60a5fa; /* Biru Muda */
        border-right: 4px solid #3b82f6; /* Biru Sedang */
        border-radius: 50%;
        animation: spin 1s cubic-bezier(0.55, 0.055, 0.675, 0.19) infinite;
        box-shadow: 0 0 15px rgba(59, 130, 246, 0.4);
    }

    /* 4. Icon Animasi di Tengah */
    .loader-icon-inner {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        color: white;
        font-size: 1.8rem; /* Ukuran Icon */
        animation: pulse-icon 1.5s infinite ease-in-out;
    }

    /* 5. Teks Loading */
    .loader-text {
        color: #bfdbfe;
        font-family: monospace;
        letter-spacing: 3px;
        font-size: 14px;
        font-weight: bold;
        animation: blink 2s infinite;
    }

    /* Helper Hide */
    .preloader-hidden {
        opacity: 0;
        visibility: hidden;
    }

    /* --- Keyframes Animasi --- */
    @keyframes spin { 
        0% { transform: rotate(0deg); } 
        100% { transform: rotate(360deg); } 
    }
    
    @keyframes pulse-icon { 
        0%, 100% { transform: translate(-50%, -50%) scale(0.85); opacity: 0.7; } 
        50% { transform: translate(-50%, -50%) scale(1.1); opacity: 1; text-shadow: 0 0 10px rgba(255,255,255,0.8); } 
    }
    
    @keyframes blink { 
        0%, 100% { opacity: 0.4; } 
        50% { opacity: 1; } 
    }
</style>

<div id="page-preloader">
    <div class="loader-wrapper">
        <div class="loader-ring"></div>
        <div class="loader-icon-inner">
            <i class="fas fa-file-invoice"></i> </div>
    </div>
    <div class="loader-text">MEMUAT DETAIL...</div>
</div>

<script>
    window.addEventListener('load', function() {
        var preloader = document.getElementById('page-preloader');
        setTimeout(function() {
            preloader.classList.add('preloader-hidden');
        }, 800);
    });
</script>
<?php 
// 1. Validasi & Ambil Data
if (!isset($_GET['id']) || !isset($_SESSION['user_id'])) {
    echo "<script>window.location='index.php';</script>"; exit;
}

$order_id = htmlspecialchars($_GET['id']);
$user_id = $_SESSION['user_id'];

// --- [LOGIKA BATALKAN PESANAN (Backend)] ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'cancel_order') {
    // Cek Server Side: Apakah waktu masih valid (3 Menit)
    $stmt_check = $pdo->prepare("SELECT created_at FROM orders WHERE id = ?");
    $stmt_check->execute([$order_id]);
    $order_data = $stmt_check->fetch();
    
    if ($order_data) {
        $created_time = strtotime($order_data['created_at']);
        $time_limit = $created_time + (3 * 60); // 3 Menit
        
        // Hanya proses jika waktu server masih <= limit
        if (time() <= $time_limit) {
            $stmt_cancel = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status != 'cancelled'");
            $stmt_cancel->execute([$order_id, $user_id]);
        }
    }
    
    echo "<script>window.location.href='order_details.php?id=$order_id';</script>";
    exit;
}
// ----------------------------------------

// Ambil Order Header
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    echo "<div class='container mx-auto py-20 text-center text-red-600 font-bold'>Order tidak ditemukan.</div>";
    require_once 'includes/footer.php'; exit;
}

// Ambil Detail Barang
$stmt_items = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
$stmt_items->execute([$order_id]);
$items = $stmt_items->fetchAll();

$status = $order['status'];

// --- [DETEKSI METODE PEMBAYARAN] ---
$payment_info = $order['address'];
$is_cod = (strpos($payment_info, 'COD') !== false);
// Logika Status Tampilan: Transfer/QRIS = "Lunas", COD = "Bayar di Tempat"
$payment_label = $is_cod ? 'Bayar di Tempat (COD)' : 'Lunas (Menunggu Verifikasi)';
$payment_color = $is_cod ? 'text-orange-600 bg-orange-50' : 'text-green-600 bg-green-50';

// --- [LOGIKA TIMER 3 MENIT (REVISI TIMEZONE)] ---
// 1. PENTING: Set Zona Waktu ke WIB agar sinkron dengan waktu Database
date_default_timezone_set('Asia/Jakarta'); 

$created_time = strtotime($order['created_at']);
$current_time = time(); // Waktu sekarang (sudah diset ke Asia/Jakarta)

// 2. Hitung berapa detik yang sudah berlalu sejak order dibuat
$seconds_passed = $current_time - $created_time;

// 3. Batas waktu 3 menit (180 detik)
$max_duration = 3 * 60; 

// 4. Hitung sisa waktu
$remaining_seconds = $max_duration - $seconds_passed;

// 5. SAFETY CHECK:
if ($remaining_seconds > $max_duration) {
    $remaining_seconds = 0; 
}
// Jika negatif (waktu habis), jadikan 0
if ($remaining_seconds < 0) {
    $remaining_seconds = 0;
}

$can_cancel = ($remaining_seconds > 0 && $status != 'cancelled' && $status != 'shipped' && $status != 'completed');

// Helper function visual step
function getStepClass($current_status, $step_level) {
    $levels = ['pending' => 1, 'paid' => 2, 'processing' => 2, 'shipped' => 3, 'completed' => 4, 'cancelled' => 0];
    $current_level = $levels[$current_status] ?? 1;
    if ($current_status == 'cancelled') return 'text-red-500 border-red-500';
    if ($current_level >= $step_level) return 'text-blue-600 border-blue-600 bg-blue-50';
    return 'text-gray-300 border-gray-200';
}
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="bg-gray-50 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-5xl">
        
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <div>
                <a href="index.php" class="text-gray-500 hover:text-blue-600 text-sm mb-1 inline-flex items-center gap-1 font-medium transition">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
                <h1 class="text-3xl font-extrabold text-gray-900">Detail Pesanan <span class="text-blue-600">#<?= $order_id ?></span></h1>
                <p class="text-sm text-gray-500 mt-1">Dipesan pada: <?= date('d M Y, H:i', strtotime($order['created_at'])) ?></p>
            </div>
            
            <?php if($status == 'cancelled'): ?>
                <div class="px-4 py-2 bg-red-100 text-red-700 rounded-lg font-bold border border-red-200 shadow-sm flex items-center gap-2">
                    <i class="fas fa-times-circle"></i> Dibatalkan
                </div>
            <?php else: ?>
                <div class="px-4 py-2 <?= $payment_color ?> rounded-lg font-bold border border-current shadow-sm flex items-center gap-2">
                    <i class="fas <?= $is_cod ? 'fa-hand-holding-usd' : 'fa-check-circle' ?>"></i> <?= $payment_label ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 relative overflow-hidden">
                    <?php if($status == 'cancelled'): ?>
                        <div class="text-center py-6">
                            <div class="w-16 h-16 bg-red-50 text-red-500 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl border border-red-100">
                                <i class="fas fa-ban"></i>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800">Pesanan Telah Dibatalkan</h3>
                            <p class="text-gray-500 text-sm">Anda telah membatalkan pesanan ini.</p>
                        </div>
                    <?php else: ?>
                        <div class="absolute top-[3.5rem] left-10 right-10 h-1 bg-gray-100 -z-0"></div>
                        
                        <div class="relative z-10 flex justify-between w-full">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-10 h-10 rounded-full border-2 bg-white flex items-center justify-center transition-all duration-300 <?= getStepClass($status, 1) ?>">
                                    <i class="fas fa-file-invoice"></i>
                                </div>
                                <p class="text-xs font-bold text-gray-600">Dipesan</p>
                            </div>
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-10 h-10 rounded-full border-2 bg-white flex items-center justify-center transition-all duration-300 <?= getStepClass($status, 2) ?>">
                                    <i class="fas fa-box-open"></i>
                                </div>
                                <p class="text-xs font-bold text-gray-600">Diproses</p>
                            </div>
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-10 h-10 rounded-full border-2 bg-white flex items-center justify-center transition-all duration-300 <?= getStepClass($status, 3) ?>">
                                    <i class="fas fa-truck-fast"></i>
                                </div>
                                <p class="text-xs font-bold text-gray-600">Dikirim</p>
                            </div>
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-10 h-10 rounded-full border-2 bg-white flex items-center justify-center transition-all duration-300 <?= getStepClass($status, 4) ?>">
                                    <i class="fas fa-check"></i>
                                </div>
                                <p class="text-xs font-bold text-gray-600">Selesai</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <i class="fas fa-shopping-bag text-gray-400"></i> Rincian Produk
                    </h3>
                    <div class="space-y-6">
                        <?php foreach($items as $item): ?>
                        <div class="flex gap-5 items-start">
                            <div class="w-20 h-20 bg-gray-50 rounded-xl overflow-hidden flex-shrink-0 border border-gray-100">
                                <img src="assets/images/<?= $item['image'] ?>" class="w-full h-full object-cover">
                            </div>
                            <div class="flex-1">
                                <h4 class="font-bold text-gray-800 text-sm md:text-base leading-tight mb-1"><?= $item['name'] ?></h4>
                                <p class="text-xs text-gray-500 mb-2">Varian: Default</p>
                                <div class="flex justify-between items-center">
                                    <p class="text-sm font-medium text-gray-600"><?= $item['quantity'] ?> x Rp <?= number_format($item['price'], 0, ',', '.') ?></p>
                                    <p class="font-bold text-blue-600">Rp <?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?></p>
                                </div>
                            </div>
                        </div>
                        <div class="border-b border-gray-50 last:border-0"></div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-gray-400"></i> Informasi Pengiriman
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                        <div class="space-y-1">
                            <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Kurir</p>
                            <p class="font-bold text-gray-800">JNE Express - Reguler</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Nomor Resi</p>
                            <?php if(!empty($order['tracking_number'])): ?>
                                <p class="font-mono font-bold text-blue-600 bg-blue-50 inline-block px-2 rounded"><?= $order['tracking_number'] ?></p>
                            <?php else: ?>
                                <p class="text-gray-400 italic">Sedang diproses</p>
                            <?php endif; ?>
                        </div>
                        <div class="md:col-span-2 space-y-1">
                            <p class="text-gray-500 text-xs uppercase font-bold tracking-wider">Alamat Tujuan</p>
                            <p class="font-medium text-gray-800 leading-relaxed"><?= nl2br($order['address']) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <h3 class="font-bold text-gray-800 mb-4">Rincian Biaya</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between text-gray-500">
                            <span>Subtotal Produk</span>
                            <span>Rp <?= number_format($order['total_price'], 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>Biaya Pengiriman</span>
                            <span>Rp 0</span>
                        </div>
                        <div class="flex justify-between text-gray-500">
                            <span>Biaya Layanan</span>
                            <span>Rp 0</span>
                        </div>
                        <div class="border-t border-dashed border-gray-200 pt-3 flex justify-between items-center">
                            <span class="font-bold text-gray-800">Total Belanja</span>
                            <span class="font-extrabold text-xl text-blue-600">Rp <?= number_format($order['total_price'], 0, ',', '.') ?></span>
                        </div>
                    </div>
                </div>

                <?php if($status != 'cancelled' && $status != 'shipped' && $status != 'completed'): ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="font-bold text-gray-800 mb-2">Atur Pesanan</h3>
                        <p class="text-xs text-gray-500 mb-4">
                            Pesanan dapat dibatalkan otomatis dalam waktu 3 menit setelah dibuat.
                        </p>

                        <div id="cancel-timer-container" class="mb-4 <?= ($remaining_seconds <= 0) ? 'bg-gray-100 border-gray-200' : 'bg-orange-50 border-orange-100' ?> border rounded-lg p-3 flex items-center justify-between transition-colors duration-300">
                            <span class="text-xs font-bold <?= ($remaining_seconds <= 0) ? 'text-gray-500' : 'text-orange-700' ?>">Sisa Waktu Batal:</span>
                            <span id="timer" class="font-mono font-bold text-lg <?= ($remaining_seconds <= 0) ? 'text-gray-400' : 'text-orange-600' ?>">
                                <?= ($remaining_seconds <= 0) ? '00:00' : '--:--' ?>
                            </span>
                        </div>

                        <form id="form-cancel" method="POST" action="">
                            <input type="hidden" name="action" value="cancel_order">
                        </form>

                        <button type="button" onclick="handleCancelRequest()" class="w-full py-3 px-4 border-2 border-red-100 text-red-600 font-bold rounded-xl hover:bg-red-50 hover:border-red-200 transition flex items-center justify-center gap-2 group">
                            <i class="fas fa-ban group-hover:scale-110 transition-transform"></i> Batalkan Pesanan
                        </button>
                    </div>
                <?php endif; ?>

                <?php if($status == 'cancelled'): ?>
                    <div class="bg-gray-100 rounded-2xl border border-gray-200 p-6 text-center">
                        <p class="text-sm text-gray-500 mb-3">Pesanan ini telah dibatalkan.</p>
                        <a href="index.php" class="block w-full py-3 bg-white border border-gray-300 text-gray-700 font-bold rounded-xl hover:bg-gray-50 transition shadow-sm">
                            Belanja Lagi
                        </a>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<script>
    // --- 1. LOGIC COUNTDOWN TIMER 3 MENIT ---
    // Mengambil sisa waktu dari server (PHP)
    let timeLeft = <?= $remaining_seconds ?>; 
    
    // SAFETY JS: Paksa maksimal 180 detik (3 menit) di sisi klien juga
    if (timeLeft > 180) { timeLeft = 0; }

    const timerElement = document.getElementById('timer');
    const timerContainer = document.getElementById('cancel-timer-container');

    // Update Timer setiap 1 detik
    if (timeLeft > 0) {
        // Tampilkan awal sebelum interval jalan
        updateTimerDisplay(timeLeft);

        const countdown = setInterval(() => {
            timeLeft--;
            
            if (timeLeft <= 0) {
                clearInterval(countdown);
                timeLeft = 0;
                updateTimerDisplay(0);
                
                // Ubah style container jadi abu-abu (Waktu Habis)
                if(timerContainer) {
                    timerContainer.classList.remove('bg-orange-50', 'border-orange-100');
                    timerContainer.classList.add('bg-gray-100', 'border-gray-200');
                    // Ubah warna text
                    timerContainer.querySelector('span:first-child').classList.replace('text-orange-700', 'text-gray-500');
                    timerElement.classList.replace('text-orange-600', 'text-gray-400');
                }
            } else {
                updateTimerDisplay(timeLeft);
            }
        }, 1000);
    } else {
        // Jika load halaman dan waktu sudah habis
        updateTimerDisplay(0);
    }

    function updateTimerDisplay(seconds) {
        if(!timerElement) return;
        
        let m = Math.floor(seconds / 60);
        let s = seconds % 60;
        
        // Format 2 digit (03:05)
        m = m < 10 ? "0" + m : m;
        s = s < 10 ? "0" + s : s;
        
        timerElement.innerHTML = m + ":" + s;
    }

    // --- 2. LOGIC TOMBOL BATAL (POPUP GANDA) ---
    function handleCancelRequest() {
        // Cek sisa waktu (Real-time client side check)
        if (timeLeft <= 0) {
            // SCENARIO A: Waktu Habis -> Tampilkan Popup Error
            Swal.fire({
                icon: 'error',
                title: 'Tidak Bisa Dibatalkan',
                text: 'Maaf, batas waktu 3 menit untuk pembatalan otomatis telah habis. Pesanan Anda sedang diproses oleh sistem.',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'rounded-2xl'
                }
            });
        } else {
            // SCENARIO B: Masih Ada Waktu -> Konfirmasi Batal
            Swal.fire({
                title: 'Yakin Batalkan Pesanan?',
                html: "Apakah Anda yakin ingin membatalkan pesanan ini?<br>Tindakan ini <b>tidak dapat dikembalikan</b>.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Tidak',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-2xl'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Tampilkan Loading
                    Swal.fire({
                        title: 'Memproses...',
                        timer: 800,
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading()
                        }
                    }).then(() => {
                        // Submit Form
                        document.getElementById('form-cancel').submit();
                    });
                }
            });
        }
    }
</script>

<?php require_once 'includes/footer.php'; ?>