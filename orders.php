<?php 
require_once 'includes/header.php'; 

// 1. Cek Login
if (!isset($_SESSION['user_id'])) {
    echo "<script>window.location='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$current_tab = isset($_GET['tab']) ? $_GET['tab'] : 'all'; // Default tab: All

// 2. Logic Query Berdasarkan Tab
$sql = "SELECT o.*, 
        (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as total_items,
        (SELECT p.name FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = o.id LIMIT 1) as product_name,
        (SELECT p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = o.id LIMIT 1) as product_image
        FROM orders o 
        WHERE o.user_id = ?";

// Filter Tambahan berdasarkan Tab
if ($current_tab === 'unpaid') {
    // Tab "Belum Bayar" -> Status Pending & COD
    $sql .= " AND o.status = 'pending' AND o.address LIKE '%COD%'";
} elseif ($current_tab === 'paid') {
    // Tab "Sudah Bayar" -> Status Pending & BUKAN COD (Transfer/QRIS)
    $sql .= " AND o.status = 'pending' AND o.address NOT LIKE '%COD%'";
} elseif ($current_tab === 'processing') {
    $sql .= " AND o.status = 'processing'";
} elseif ($current_tab === 'shipped') {
    $sql .= " AND o.status = 'shipped'";
} elseif ($current_tab === 'completed') {
    $sql .= " AND o.status = 'completed'";
} elseif ($current_tab === 'cancelled') {
    $sql .= " AND o.status = 'cancelled'";
}

$stmt = $pdo->prepare($sql . " ORDER BY o.created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

// --- FUNGSI BADGE STATUS CERDAS ---
function getSmartStatusBadge($order) {
    $status = $order['status'];
    $address = $order['address']; 
    $is_cod = (strpos($address, 'COD') !== false);
    
    if ($status == 'pending') {
        if ($is_cod) {
            return '<span class="bg-orange-50 text-orange-600 px-3 py-1 rounded-lg text-xs font-bold border border-orange-100 flex items-center gap-1 shadow-sm">
                        <i class="fas fa-hand-holding-usd animate-pulse"></i> Bayar di Tempat
                    </span>';
        } else {
            return '<span class="bg-green-50 text-green-600 px-3 py-1 rounded-lg text-xs font-bold border border-green-100 flex items-center gap-1 shadow-sm">
                        <i class="fas fa-check-circle text-green-500"></i> Sudah Bayar
                    </span>';
        }
    } 
    
    switch($status) {
        case 'processing': return '<span class="bg-blue-50 text-blue-600 px-3 py-1 rounded-lg text-xs font-bold border border-blue-100 flex items-center gap-1"><i class="fas fa-box"></i> Dikemas</span>';
        case 'shipped': return '<span class="bg-indigo-50 text-indigo-600 px-3 py-1 rounded-lg text-xs font-bold border border-indigo-100 flex items-center gap-1"><i class="fas fa-shipping-fast"></i> Dikirim</span>';
        case 'completed': return '<span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-lg text-xs font-bold border border-emerald-100 flex items-center gap-1"><i class="fas fa-star text-yellow-400"></i> Selesai</span>';
        case 'cancelled': return '<span class="bg-red-50 text-red-600 px-3 py-1 rounded-lg text-xs font-bold border border-red-100 flex items-center gap-1"><i class="fas fa-ban"></i> Dibatalkan</span>';
        default: return '<span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-full text-xs font-bold">' . ucfirst($status) . '</span>';
    }
}
?>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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

    /* Tab Styling Original Anda */
    .tab-link {
        position: relative;
        color: #6b7280;
        padding-bottom: 0.75rem;
        transition: all 0.3s ease;
        white-space: nowrap;
        font-weight: 500;
        font-size: 0.9rem;
    }
    .tab-link:hover { color: #2563eb; }
    
    .tab-link.active {
        color: #2563eb;
        font-weight: 600;
    }
    .tab-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: #2563eb;
        border-radius: 3px 3px 0 0;
    }

    /* Floating Animation for Icons */
    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-5px); }
        100% { transform: translateY(0px); }
    }
    .animate-float { animation: float 3s ease-in-out infinite; }
</style>

<div id="page-preloader">
    <div class="loader-wrapper">
        <div class="loader-ring"></div>
        <div class="loader-icon-inner">
            <i class="fas fa-box-open"></i> </div>
    </div>
    <div class="loader-text">MEMUAT PESANAN...</div>
</div>

<script>
    window.addEventListener('load', function() {
        var preloader = document.getElementById('page-preloader');
        setTimeout(function() {
            preloader.classList.add('preloader-hidden');
        }, 800);
    });
</script>
<div class="min-h-screen bg-[#f8f9fa] py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-6xl mx-auto">
        
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 mb-8 sticky top-20 z-30">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-receipt text-blue-600"></i> Pesanan Saya
                </h1>
            </div>
            
            <div class="flex overflow-x-auto px-6 gap-8 scrollbar-hide">
                <a href="orders.php?tab=all" class="tab-link <?= $current_tab == 'all' ? 'active' : '' ?>">Semua</a>
                
                <a href="orders.php?tab=unpaid" class="tab-link <?= $current_tab == 'unpaid' ? 'active' : '' ?>">
                    Belum Bayar <span class="text-[10px] bg-orange-100 text-orange-600 px-1.5 rounded ml-1">COD</span>
                </a>
                
                <a href="orders.php?tab=paid" class="tab-link <?= $current_tab == 'paid' ? 'active' : '' ?>">
                    Sudah Bayar <span class="text-[10px] bg-green-100 text-green-600 px-1.5 rounded ml-1">TF/QRIS</span>
                </a>
                
                <a href="orders.php?tab=processing" class="tab-link <?= $current_tab == 'processing' ? 'active' : '' ?>">Dikemas</a>
                <a href="orders.php?tab=shipped" class="tab-link <?= $current_tab == 'shipped' ? 'active' : '' ?>">Dikirim</a>
                <a href="orders.php?tab=completed" class="tab-link <?= $current_tab == 'completed' ? 'active' : '' ?>">Selesai</a>
                <a href="orders.php?tab=cancelled" class="tab-link <?= $current_tab == 'cancelled' ? 'active' : '' ?>">Dibatalkan</a>
            </div>
        </div>

        <div class="space-y-6">
            <?php if (count($orders) > 0): ?>
                <?php foreach ($orders as $order): 
                    $is_cod = (strpos($order['address'], 'COD') !== false);
                ?>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-all duration-300 group">
                        
                        <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                            <div class="flex items-center gap-3 text-sm">
                                <div class="bg-white p-2 rounded-lg border border-gray-200 shadow-sm">
                                    <i class="fas fa-shopping-bag text-blue-600"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-800">
                                        <?= date('d M Y', strtotime($order['created_at'])) ?>
                                        <span class="font-normal text-gray-400 mx-1">|</span>
                                        <span class="font-mono text-gray-500">#<?= $order['id'] ?></span>
                                    </p>
                                </div>
                            </div>
                            <div class="transform group-hover:scale-105 transition-transform">
                                <?= getSmartStatusBadge($order) ?>
                            </div>
                        </div>

                        <div class="p-6">
                            <div class="flex flex-col sm:flex-row gap-5 items-center">
                                <div class="w-full sm:w-24 h-24 bg-gray-100 rounded-xl border border-gray-200 overflow-hidden relative group-hover:border-blue-200 transition-colors">
                                    <img src="assets/images/<?= $order['product_image'] ?? 'default.jpg' ?>" 
                                         alt="<?= htmlspecialchars($order['product_name']) ?>" 
                                         class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700">
                                </div>
                                
                                <div class="flex-1 text-center sm:text-left w-full">
                                    <h3 class="font-bold text-gray-900 text-lg mb-1 line-clamp-1"><?= htmlspecialchars($order['product_name']) ?></h3>
                                    <?php if ($order['total_items'] > 1): ?>
                                        <p class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded inline-block">
                                            + <?= $order['total_items'] - 1 ?> produk lainnya
                                        </p>
                                    <?php endif; ?>
                                </div>

                                <div class="text-center sm:text-right w-full sm:w-auto border-t sm:border-t-0 pt-4 sm:pt-0 mt-4 sm:mt-0 border-dashed border-gray-200">
                                    <p class="text-xs text-gray-500 mb-1">Total Pesanan</p>
                                    <p class="font-extrabold text-lg text-blue-600">Rp <?= number_format($order['total_price'], 0, ',', '.') ?></p>
                                </div>
                            </div>
                        </div>

                        <div class="px-6 py-4 bg-gray-50/30 border-t border-gray-100 flex flex-col sm:flex-row justify-end gap-3">
                            <a href="order_details.php?id=<?= $order['id'] ?>" class="px-5 py-2.5 rounded-xl text-gray-600 font-bold text-sm hover:bg-gray-100 transition border border-transparent hover:border-gray-200">
                                Lihat Detail
                            </a>

                            <?php if ($order['status'] == 'pending'): ?>
                                <?php if ($is_cod): ?>
                                    <button disabled class="px-6 py-2.5 rounded-xl bg-orange-100 text-orange-600 font-bold text-sm cursor-not-allowed flex items-center justify-center gap-2 opacity-70">
                                        <i class="fas fa-truck-loading animate-bounce"></i> Menunggu Kurir
                                    </button>
                                <?php else: ?>
                                    <button disabled class="px-6 py-2.5 rounded-xl bg-green-50 text-green-600 font-bold text-sm cursor-not-allowed flex items-center justify-center gap-2 border border-green-100">
                                        <i class="fas fa-user-check"></i> Menunggu Konfirmasi Admin
                                    </button>
                                <?php endif; ?>

                            <?php elseif ($order['status'] == 'shipped'): ?>
                                <a href="order_details.php?id=<?= $order['id'] ?>" class="px-6 py-2.5 rounded-xl bg-white border border-gray-200 text-gray-700 font-bold text-sm hover:border-blue-300 hover:text-blue-600 transition shadow-sm">
                                    Lacak Paket
                                </a>
                                <button class="px-6 py-2.5 rounded-xl bg-blue-600 text-white font-bold text-sm hover:bg-blue-700 transition shadow-lg shadow-blue-200">
                                    Pesanan Diterima
                                </button>

                            <?php elseif ($order['status'] == 'completed' || $order['status'] == 'cancelled'): ?>
                                <a href="index.php" class="px-6 py-2.5 rounded-xl bg-gray-900 text-white font-bold text-sm hover:bg-black transition shadow-lg flex items-center gap-2 justify-center">
                                    <i class="fas fa-redo-alt text-xs"></i> Beli Lagi
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

            <?php else: ?>
                <div class="flex flex-col items-center justify-center py-20 bg-white rounded-3xl border border-gray-100 shadow-sm text-center">
                    
                    <div class="animate-float mb-6 relative">
                        <div class="absolute inset-0 bg-blue-100 rounded-full blur-xl opacity-60"></div>
                        <div class="w-24 h-24 bg-white rounded-full flex items-center justify-center border border-gray-100 shadow-lg relative z-10">
                            <i class="fas fa-search text-3xl text-gray-300"></i>
                        </div>
                        <div class="absolute -right-2 top-0 text-blue-400 text-xl animate-bounce"><i class="fas fa-question"></i></div>
                    </div>

                    <h3 class="text-xl font-bold text-gray-900 mb-2">Tidak ada pesanan di sini</h3>
                    <p class="text-gray-500 mb-8 max-w-xs mx-auto text-sm">Coba cek di tab lain atau mulai belanja sekarang.</p>
                    
                    <a href="index.php" class="px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg shadow-blue-200 hover:shadow-xl transition transform hover:-translate-y-1 flex items-center gap-2">
                        <i class="fas fa-shopping-bag"></i> Mulai Belanja
                    </a>
                </div>
            <?php endif; ?>
        </div>

    </div>
</div>

<?php require_once 'includes/footer.php'; ?>