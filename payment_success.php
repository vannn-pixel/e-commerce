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
        <div class="loader-ring"></div> <div class="loader-icon-inner">
            <i class="fas fa-file-invoice-dollar"></i> </div>
    </div>
    <div class="loader-text">MEMUAT NOTA...</div>
</div>

<script>
    window.addEventListener('load', function() {
        var preloader = document.getElementById('page-preloader');
        // Delay 1 detik agar animasi icon sempat terlihat user
        setTimeout(function() {
            preloader.classList.add('preloader-hidden');
        }, 1000);
    });
</script>
<?php
// 1. Validasi Akses
if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    echo "<script>window.location='index.php';</script>";
    exit;
}

$order_id = htmlspecialchars($_GET['id']);
$user_id = $_SESSION['user_id'];

// 2. Ambil Data Order
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$stmt->execute([$order_id, $user_id]);
$order = $stmt->fetch();

if (!$order) {
    echo "<script>window.location='index.php';</script>";
    exit;
}

// --- [FITUR: AUTO GENERATE RESI] ---
$resi = $order['tracking_number'] ?? null;
$kurir = !empty($order['courier']) ? strtoupper($order['courier']) : 'JNE';

if (empty($resi)) {
    $resi = "JP" . date('ymd') . rand(1000, 9999) . strtoupper(substr(uniqid(), -2));
    try {
        $updateResi = $pdo->prepare("UPDATE orders SET tracking_number = ?, courier = ? WHERE id = ?");
        $updateResi->execute([$resi, $kurir, $order_id]);
    } catch (PDOException $e) {
        $resi_display_only = $resi; 
    }
}
// -----------------------------------------

// 3. Parsing Metode Pembayaran
$payment_info_raw = $order['address']; 
$payment_method = '';
$bank_name = '';

if (strpos($payment_info_raw, 'Transfer Bank') !== false) {
    $payment_method = 'TRANSFER';
    if (strpos($payment_info_raw, 'BCA') !== false) $bank_name = 'BCA';
    elseif (strpos($payment_info_raw, 'Mandiri') !== false) $bank_name = 'MANDIRI';
    else $bank_name = 'BRI';
} elseif (strpos($payment_info_raw, 'QRIS') !== false) {
    $payment_method = 'QRIS';
} elseif (strpos($payment_info_raw, 'COD') !== false) {
    $payment_method = 'COD';
}

// Deadline Pembayaran
$created_time = strtotime($order['created_at']);
$deadline_time = $created_time + (24 * 60 * 60); 
$deadline_display = date('d M Y, H:i', $deadline_time);
?>

<div class="bg-gray-50 min-h-screen py-12">
    <div class="container mx-auto px-4 max-w-3xl">
        
        <div class="bg-white rounded-t-3xl shadow-sm border border-b-0 border-gray-100 p-8 text-center">
            <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce-slow">
                <i class="fas fa-check text-4xl"></i>
            </div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Pesanan Berhasil Dibuat!</h1>
            <p class="text-gray-500">ID Pesanan: <span class="font-mono font-bold text-gray-800">#<?= $order_id ?></span></p>
        </div>

        <?php if ($payment_method !== 'COD'): ?>
        <div class="bg-blue-600 text-white p-4 text-center text-sm">
            <p>Selesaikan pembayaran sebelum:</p>
            <p class="font-bold text-lg mt-1"><i class="far fa-clock"></i> <?= $deadline_display ?> WIB</p>
        </div>
        <?php endif; ?>

        <div class="bg-white rounded-b-3xl shadow-lg border border-gray-100 p-8 mb-8">
            
            <div class="bg-gradient-to-r from-blue-50 to-white rounded-xl p-5 mb-8 border border-blue-100 relative overflow-hidden shadow-sm">
                <div class="absolute right-0 top-0 text-blue-100 transform translate-x-4 -translate-y-4">
                    <i class="fas fa-truck text-8xl opacity-30"></i>
                </div>

                <div class="relative z-10">
                    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-box-open text-blue-600"></i> Status Pengiriman
                    </h3>
                    
                    <div class="flex flex-col md:flex-row justify-between items-stretch gap-4">
                        <div class="flex-1">
                            <p class="text-xs text-gray-500 uppercase tracking-wide font-semibold mb-1">Jasa Ekspedisi</p>
                            <p class="font-bold text-gray-800 text-lg flex items-center gap-2">
                                <?= $kurir ?> <span class="bg-green-100 text-green-700 text-[10px] px-2 py-0.5 rounded-full uppercase">Reguler</span>
                            </p>
                            <p class="text-xs text-gray-500 mt-2">Estimasi Tiba: 2-3 Hari</p>
                        </div>
                        
                        <div class="flex-1 bg-white border-2 border-dashed border-blue-200 rounded-xl p-3 flex flex-col justify-center gap-2">
                            <p class="text-[10px] text-gray-400 uppercase font-bold tracking-wider text-center">Nomor Resi (Otomatis)</p>
                            
                            <div class="flex items-center justify-between gap-2 bg-gray-50 rounded px-2 py-1 border border-gray-100">
                                <p class="font-mono font-bold text-gray-800 text-lg tracking-widest w-full text-center truncate" id="text-resi"><?= $resi ?></p>
                                <button onclick="copyText('text-resi')" class="text-gray-400 hover:text-blue-600 transition p-1" title="Salin">
                                    <i class="far fa-copy"></i>
                                </button>
                            </div>

                            <a href="https://cekresi.com/?noresi=<?= $resi ?>" target="_blank" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold py-2 rounded-lg transition shadow hover:shadow-md">
                                Lacak Paket
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-between items-center border-b border-gray-100 pb-6 mb-6">
                <span class="text-gray-600">Total Tagihan</span>
                <span class="text-2xl font-extrabold text-blue-600">Rp <?= number_format($order['total_price'], 0, ',', '.') ?></span>
            </div>

            <?php if ($payment_method === 'TRANSFER'): ?>
                <div class="space-y-6">
                    <div class="bg-blue-50 border border-blue-100 rounded-xl p-6">
                        <p class="text-sm text-center text-blue-800 mb-4">Silakan transfer ke rekening berikut:</p>
                        <div class="flex flex-col items-center gap-2">
                             <?php if($bank_name === 'BCA'): ?>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/5/5c/Bank_Central_Asia.svg/2560px-Bank_Central_Asia.svg.png" class="h-6 mb-2">
                                <p class="font-mono text-2xl font-bold text-gray-800" id="rek-copy">1234 5678 90</p>
                            <?php elseif($bank_name === 'MANDIRI'): ?>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/ad/Bank_Mandiri_logo_2016.svg/2560px-Bank_Mandiri_logo_2016.svg.png" class="h-6 mb-2">
                                <p class="font-mono text-2xl font-bold text-gray-800" id="rek-copy">123 000 456 7890</p>
                            <?php else: ?>
                                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/68/BANK_BRI_logo.svg/1280px-BANK_BRI_logo.svg.png" class="h-8 mb-2">
                                <p class="font-mono text-2xl font-bold text-gray-800" id="rek-copy">034 101 000 789 303</p>
                            <?php endif; ?>
                            <p class="text-sm text-gray-500 mb-2">a/n PT ElectroTech</p>
                            <button onclick="copyText('rek-copy')" class="bg-white border border-blue-200 text-blue-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-blue-50 transition flex items-center gap-2">
                                <i class="far fa-copy"></i> Salin No. Rekening
                            </button>
                        </div>
                    </div>
                    <div class="text-sm text-gray-600 bg-gray-50 p-4 rounded-lg">
                        <ul class="list-disc pl-5 space-y-1">
                            <li>Resi pengiriman sudah diterbitkan (Lihat di atas).</li>
                            <li>Mohon segera transfer agar pesanan dapat diproses gudang.</li>
                        </ul>
                    </div>
                </div>

            <?php elseif ($payment_method === 'QRIS'): ?>
                <div class="flex flex-col items-center space-y-6">
                    <div class="bg-white p-4 border rounded-xl shadow-sm inline-block relative group">
                        <img id="qris-image" src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" alt="QR Code" class="w-48 h-48 mx-auto">
                    </div>
                    <div class="text-center">
                        <p class="font-bold text-gray-800">PT ElectroTech Indonesia</p>
                        <p class="text-xs text-gray-500">NMID: ID10200300400</p>
                    </div>
                    <button onclick="downloadQR()" class="bg-blue-50 text-blue-600 px-6 py-2 rounded-full text-sm font-bold hover:bg-blue-100 transition flex items-center gap-2">
                        <i class="fas fa-download"></i> Simpan Gambar QR
                    </button>
                </div>

            <?php else: ?>
                <div class="text-center space-y-4">
                    <div class="bg-orange-50 border border-orange-100 p-6 rounded-xl">
                        <h3 class="font-bold text-orange-800 mb-2">Menunggu Pengiriman</h3>
                        <p class="text-sm text-orange-700">Resi telah dibuat otomatis. Kurir akan menghubungi Anda saat menuju lokasi.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="flex flex-col md:flex-row gap-4 justify-center">
            <a href="index.php" class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 transition text-center w-full md:w-auto">
                Belanja Lagi
            </a>
            
            <a href="order_details.php?id=<?= $order_id ?>" class="px-6 py-3 rounded-xl bg-blue-600 text-white font-bold hover:bg-blue-700 transition text-center w-full md:w-auto shadow-lg shadow-blue-200 flex items-center justify-center gap-2">
                <i class="fas fa-box-open"></i> Detail & Lacak
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Fungsi Copy Text (Universal)
    function copyText(elementId) {
        const element = document.getElementById(elementId);
        if(!element) return;
        
        const text = element.innerText.replace(/\s/g, ''); 
        navigator.clipboard.writeText(text).then(() => {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            })

            Toast.fire({
                icon: 'success',
                title: 'Berhasil disalin'
            })
        });
    }

    // Fungsi Download QR
    async function downloadQR() {
        const imageSrc = document.getElementById('qris-image').src;
        const image = await fetch(imageSrc);
        const imageBlog = await image.blob();
        const imageURL = URL.createObjectURL(imageBlog);

        const link = document.createElement('a');
        link.href = imageURL;
        link.download = 'QRIS-Pembayaran-<?= $order_id ?>.png';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
</script>

<?php require_once 'includes/footer.php'; ?>