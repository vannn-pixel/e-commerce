<?php 
require_once 'includes/header.php'; 

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
// Mengambil data produk
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

// [TAMBAHAN] Cek Status Login untuk logic Javascript nanti
$isLoggedIn = isset($_SESSION['user_id']) ? 'true' : 'false';

if (!$product) {
    echo "<div class='min-h-screen flex items-center justify-center flex-col'>
            <i class='fas fa-box-open text-6xl text-gray-300 mb-4'></i>
            <h2 class='text-2xl font-bold text-gray-700'>Produk tidak ditemukan</h2>
            <a href='index.php' class='text-blue-600 hover:underline mt-2'>Kembali ke Beranda</a>
          </div>";
    require_once 'includes/footer.php';
    exit;
}

// Simulasi Data (Karena DB terbatas, kita mock data specs agar terlihat pro)
$rating = 4.8;
$terjual = rand(50, 500);
$diskon = 0; 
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
            <i class="fas fa-box-open"></i> </div>
    </div>
    <div class="loader-text">MEMUAT PRODUK...</div>
</div>

<script>
    window.addEventListener('load', function() {
        var preloader = document.getElementById('page-preloader');
        setTimeout(function() {
            preloader.classList.add('preloader-hidden');
        }, 800);
    });
</script>
<div id="toast" class="fixed top-20 right-5 z-50 transform transition-all duration-300 translate-x-full opacity-0">
    <div class="bg-white border-l-4 border-green-500 rounded-lg shadow-2xl p-4 flex items-center gap-4 min-w-[300px]">
        <div class="text-green-500 text-2xl">
            <i class="fas fa-check-circle"></i>
        </div>
        <div>
            <h4 class="font-bold text-gray-800">Berhasil!</h4>
            <p class="text-sm text-gray-600">Produk ditambahkan ke keranjang.</p>
        </div>
        <button onclick="hideToast()" class="ml-auto text-gray-400 hover:text-gray-600">
            <i class="fas fa-times"></i>
        </button>
    </div>
</div>

<div class="bg-gray-50 py-3 border-b border-gray-200">
    <div class="container mx-auto px-4">
        <ol class="flex text-sm text-gray-500">
            <li><a href="index.php" class="hover:text-blue-600 transition">Home</a></li>
            <li><span class="mx-2">/</span></li>
            <li><a href="#" class="hover:text-blue-600 transition">Elektronik</a></li>
            <li><span class="mx-2">/</span></li>
            <li class="text-gray-800 font-medium truncate"><?= htmlspecialchars($product['name']) ?></li>
        </ol>
    </div>
</div>

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 p-6 md:p-10">
            
            <div class="space-y-4">
                <div class="aspect-w-1 aspect-h-1 w-full overflow-hidden rounded-xl bg-gray-50 border relative group">
                    <img id="mainImage" class="w-full h-[400px] object-contain p-4 transform transition duration-500 group-hover:scale-105" 
                         src="<?= htmlspecialchars($product['image']) ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>">
                </div>
            </div>
            
            <div class="flex flex-col">
                <div class="mb-6">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="bg-blue-600 text-white text-[10px] font-bold px-2 py-1 rounded uppercase tracking-wider">Official Store</span>
                        <div class="flex items-center text-yellow-400 text-sm">
                            <i class="fas fa-star"></i>
                            <span class="text-gray-600 ml-1 font-bold"><?= $rating ?> <span class="text-gray-400 font-normal mx-1">•</span> <?= $terjual ?> Terjual</span>
                        </div>
                    </div>
                    <h1 class="text-3xl font-extrabold text-gray-900 leading-tight mb-4">
                        <?= htmlspecialchars($product['name']) ?>
                    </h1>
                    <div class="flex items-end gap-3 p-4 bg-gray-50 rounded-lg border border-gray-100">
                        <span class="text-4xl font-bold text-gray-900">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                    </div>
                </div>

                <div class="mb-6 text-sm text-gray-600 space-y-2">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-map-marker-alt text-red-500 w-5 text-center"></i>
                        <span>Dikirim dari <strong>Jakarta Pusat</strong></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-truck text-blue-500 w-5 text-center"></i>
                        <span>Estimasi tiba: <strong>Besok - Lusa</strong></span>
                    </div>
                </div>

                <hr class="border-gray-100 mb-6">

                <div class="mt-auto">
                    <?php if($product['stock'] > 0): ?>
                    <form id="productForm" onsubmit="return false;">
                        <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                        
                        <div class="mb-6">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Atur Jumlah</label>
                            <div class="flex items-center gap-4">
                                <div class="flex items-center border border-gray-300 rounded-lg">
                                    <button type="button" onclick="updateQty(-1)" class="px-3 py-2 text-gray-600 hover:bg-gray-100 rounded-l-lg transition"><i class="fas fa-minus text-xs"></i></button>
                                    <input type="number" name="quantity" id="qtyInput" value="1" min="1" max="<?= $product['stock'] ?>" class="w-12 text-center border-none focus:ring-0 text-gray-900 font-bold" readonly>
                                    <button type="button" onclick="updateQty(1)" class="px-3 py-2 text-gray-600 hover:bg-gray-100 rounded-r-lg transition"><i class="fas fa-plus text-xs"></i></button>
                                </div>
                                <span class="text-sm text-gray-500">Stok Total: <strong><?= $product['stock'] ?></strong></span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-3">
                            <button onclick="handleTransaction('buy_now')" class="w-full bg-blue-600 text-white font-bold py-3.5 px-6 rounded-lg hover:bg-blue-700 transition shadow-lg hover:shadow-blue-500/30 flex items-center justify-center gap-2">
                                Beli Sekarang
                            </button>
                            
                            <button onclick="handleTransaction('add_ajax')" class="w-full bg-white border border-blue-600 text-blue-600 font-bold py-3.5 px-6 rounded-lg hover:bg-blue-50 transition flex items-center justify-center gap-2">
                                <i class="fas fa-plus"></i> Keranjang
                            </button>
                        </div>
                    </form>
                    <?php else: ?>
                        <button disabled class="w-full bg-gray-200 text-gray-400 font-bold py-4 rounded-lg cursor-not-allowed">Stok Habis</button>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-8">
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4 border-b pb-2">Deskripsi Produk</h3>
                <div class="prose max-w-none text-gray-600 leading-relaxed">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-6">Spesifikasi Teknis</h3>
                <div class="overflow-hidden border border-gray-200 rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <tr class="bg-gray-50">
                                <td class="px-6 py-3 text-sm font-medium text-gray-500 w-1/3">Kategori</td>
                                <td class="px-6 py-3 text-sm text-gray-900">Elektronik</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-3 text-sm font-medium text-gray-500">Kondisi</td>
                                <td class="px-6 py-3 text-sm text-gray-900">Baru (BNIB)</td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-3 text-sm font-medium text-gray-500">Berat Satuan</td>
                                <td class="px-6 py-3 text-sm text-gray-900">500 g</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-3 text-sm font-medium text-gray-500">Garansi</td>
                                <td class="px-6 py-3 text-sm text-gray-900">12 Bulan Resmi</td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td class="px-6 py-3 text-sm font-medium text-gray-500">Etalase</td>
                                <td class="px-6 py-3 text-sm text-blue-600 font-bold">Promo Unggulan</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                <h4 class="font-bold text-gray-900 mb-4">Layanan Kami</h4>
                <ul class="space-y-4">
                    <li class="flex items-start gap-3">
                        <div class="bg-blue-100 text-blue-600 p-2 rounded-lg"><i class="fas fa-medal"></i></div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">Produk 100% Original</p>
                            <p class="text-xs text-gray-500">Garansi uang kembali jika palsu.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="bg-green-100 text-green-600 p-2 rounded-lg"><i class="fas fa-check-shield"></i></div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">Garansi Resmi</p>
                            <p class="text-xs text-gray-500">Klaim garansi mudah di seluruh service center.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="bg-purple-100 text-purple-600 p-2 rounded-lg"><i class="fas fa-box-open"></i></div>
                        <div>
                            <p class="text-sm font-bold text-gray-800">Apa yang ada di kotak?</p>
                            <p class="text-xs text-gray-500">1x Unit, 1x Kabel Data, 1x Kartu Garansi, 1x Buku Manual.</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. Logic Quantity
    function updateQty(change) {
        const input = document.getElementById('qtyInput');
        let newVal = parseInt(input.value) + change;
        const max = parseInt(input.getAttribute('max'));
        
        if (newVal >= 1 && newVal <= max) {
            input.value = newVal;
        }
    }

    // 2. Logic Toast (Notifikasi Keranjang)
    function showToast() {
        const toast = document.getElementById('toast');
        toast.classList.remove('translate-x-full', 'opacity-0');
        setTimeout(() => { hideToast(); }, 3000); 
    }

    function hideToast() {
        const toast = document.getElementById('toast');
        toast.classList.add('translate-x-full', 'opacity-0');
    }

    // 3. Logic Transaksi Utama (REVISI)
    function handleTransaction(actionType) {
        // Ambil status login dari PHP
        const isLoggedIn = <?php echo $isLoggedIn; ?>;

        // [LOGIC BARU] Cek Login Khusus untuk 'buy_now'
        if (actionType === 'buy_now' && !isLoggedIn) {
            Swal.fire({
                title: '', 
                html: `
                    <div class="flex flex-col items-center pt-4">
                        <div class="w-24 h-24 bg-blue-50 rounded-full flex items-center justify-center mb-6 shadow-sm border border-blue-100 relative">
                            <div class="absolute w-full h-full rounded-full border-4 border-blue-50 animate-ping opacity-20"></div>
                            <i class="fas fa-lock text-4xl text-blue-600"></i>
                        </div>

                        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Login Diperlukan</h2>
                        
                        <p class="text-gray-500 text-sm mt-3 px-4 leading-relaxed text-center">
                            Untuk melanjutkan proses <strong>Checkout Instan</strong>, silakan login terlebih dahulu demi keamanan transaksi Anda.
                        </p>
                    </div>
                `,
                showCancelButton: true,
                confirmButtonText: '<span class="flex items-center gap-2">Login Sekarang <i class="fas fa-arrow-right text-xs"></i></span>',
                cancelButtonText: 'Nanti Saja',
                reverseButtons: true,
                
                // Styling SweetAlert
                width: '420px',
                padding: '2rem',
                buttonsStyling: false,
                customClass: {
                    popup: 'rounded-3xl font-sans border border-gray-100 shadow-2xl', 
                    actions: 'flex gap-3 w-full mt-8',
                    confirmButton: 'flex-1 bg-gray-900 hover:bg-black text-white px-6 py-3.5 rounded-xl font-bold shadow-lg shadow-gray-200 transition-all transform hover:-translate-y-0.5 justify-center items-center text-sm',
                    cancelButton: 'flex-1 bg-white hover:bg-gray-50 text-gray-500 font-semibold px-6 py-3.5 rounded-xl transition-all border border-gray-200 hover:border-gray-300 justify-center items-center text-sm'
                },
                backdrop: `rgba(255, 255, 255, 0.8) backdrop-blur-sm`,
                showClass: { popup: 'animate__animated animate__fadeInUp animate__faster' },
                hideClass: { popup: 'animate__animated animate__fadeOutDown animate__faster' }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect ke halaman login dengan return url ke halaman produk ini
                    window.location.href = 'login.php?redirect=product&id=<?= $id ?>';
                }
            });
            
            return; // Hentikan proses jika belum login
        }

        // [PROCESS AJAX] Jika sudah login (atau jika aksinya hanya 'add_ajax' ke keranjang)
        const form = document.getElementById('productForm');
        const formData = new FormData(form);
        formData.append('action', actionType);

        fetch('cart_action.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                if (actionType === 'buy_now') {
                    window.location.href = 'checkout.php';
                } else {
                    showToast(); // Kalau cuma add cart, tampilkan toast
                }
            } else {
                Swal.fire('Gagal', data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire('Error', 'Gagal menghubungi server.', 'error');
        });
    }
</script>

<?php require_once 'includes/footer.php'; ?>