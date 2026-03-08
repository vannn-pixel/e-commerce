<?php require_once 'includes/header.php'; ?>

<style>
    /* --- Universal Preloader --- */
    #preloader {
        position: fixed; inset: 0; z-index: 99999;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        display: flex; justify-content: center; align-items: center; flex-direction: column;
        transition: opacity 0.8s ease-out, visibility 0.8s ease-out;
    }
    .loader-ring {
        width: 80px; height: 80px;
        border: 4px solid rgba(255, 255, 255, 0.05); border-top: 4px solid #3b82f6; border-right: 4px solid #60a5fa;
        border-radius: 50%; animation: spin 1s cubic-bezier(0.55, 0.055, 0.675, 0.19) infinite;
        position: relative; box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
    }
    .loader-icon { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; font-size: 1.5rem; animation: pulse 1.5s infinite ease-in-out; }
    .loader-text { margin-top: 25px; color: #93c5fd; font-family: monospace; letter-spacing: 4px; font-size: 0.85rem; font-weight: bold; text-transform: uppercase; animation: blink 2s infinite; }
    .loaded { opacity: 0; visibility: hidden; }

    /* --- Custom Scrollbar Global --- */
    .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f8fafc; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    /* --- Category Menu Scrollbar (Tipis & Halus) --- */
    .category-scroll {
        -webkit-overflow-scrolling: touch; /* Smooth scroll di iOS */
        scrollbar-width: thin; /* Firefox */
    }
    .category-scroll::-webkit-scrollbar { height: 3px; } /* Tinggi scrollbar horizontal */
    .category-scroll::-webkit-scrollbar-track { background: transparent; }
    .category-scroll::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }

    /* --- Utilities & Animations --- */
    body.modal-open { overflow: hidden !important; padding-right: 0px; }
    
    @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    @keyframes pulse { 0%, 100% { transform: translate(-50%, -50%) scale(0.9); opacity: 0.8; } 50% { transform: translate(-50%, -50%) scale(1.1); opacity: 1; } }
    @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-6px); } 100% { transform: translateY(0px); } }
    @keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

    .animate-float { animation: float 3s ease-in-out infinite; }
    .animate-fadeUp { animation: fadeUp 0.6s ease-out forwards; }
    
    /* Modal Nav Active State */
    .modal-nav-btn.active { 
        background: linear-gradient(to right, #eff6ff, #ffffff); 
        border-left: 4px solid #2563eb;
        color: #1d4ed8; 
    }
    .modal-nav-btn { border-left: 4px solid transparent; }
</style>

<div id="preloader">
    <div class="relative">
        <div class="loader-ring"></div>
        <div class="loader-icon"><i class="fas fa-bolt"></i></div>
    </div>
    <div class="loader-text">System Loading...</div>
</div>

<script>
    window.addEventListener('load', () => {
        setTimeout(() => { document.getElementById('preloader').classList.add('loaded'); }, 800);
    });
</script>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<section class="relative bg-gradient-to-br from-[#0f172a] via-[#1e3a8a] to-[#1e40af] text-white py-24 lg:py-36 overflow-hidden mb-12 -mt-8 rounded-b-[3rem] shadow-2xl">
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden pointer-events-none opacity-20">
        <i class="fas fa-microchip absolute top-10 left-10 text-9xl animate-float" style="animation-duration: 6s;"></i>
        <i class="fas fa-wifi absolute bottom-20 right-20 text-8xl animate-float" style="animation-duration: 5s;"></i>
        <div class="absolute top-1/2 left-1/2 w-[500px] h-[500px] bg-blue-500 rounded-full blur-[120px] -translate-x-1/2 -translate-y-1/2 animate-pulse"></div>
    </div>

    <div class="container mx-auto px-4 relative z-10 text-center" data-aos="zoom-in" data-aos-duration="1000">
        <div class="inline-flex items-center gap-2 py-1 px-4 rounded-full bg-blue-500/20 border border-blue-400/50 text-blue-200 text-sm font-semibold mb-6 backdrop-blur-md shadow-lg">
            <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
            New Arrival Collection 2026
        </div>
        <h1 class="text-4xl md:text-5xl lg:text-7xl font-extrabold mb-6 leading-tight tracking-tight">
            Masa Depan Teknologi<br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-200 drop-shadow-lg">Ada di Tangan Anda</span>
        </h1>
        <p class="text-gray-300 text-base md:text-lg lg:text-xl mb-10 max-w-2xl mx-auto leading-relaxed">
            Temukan gadget elektronik original dengan garansi resmi dan harga terbaik. Nikmati pengalaman belanja futuristik hanya di ElectroTech.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="#katalog" class="group bg-white text-blue-900 px-8 py-4 rounded-full font-bold shadow-[0_0_20px_rgba(255,255,255,0.3)] hover:shadow-[0_0_30px_rgba(255,255,255,0.5)] hover:scale-105 transition transform duration-300 flex items-center justify-center gap-2">
                <i class="fas fa-shopping-bag group-hover:rotate-12 transition-transform"></i> Belanja Sekarang
            </a>
            <button onclick="openInfoModal()" class="group bg-transparent border-2 border-white/30 text-white px-8 py-4 rounded-full font-bold hover:bg-white/10 hover:border-white transition backdrop-blur-sm flex items-center justify-center gap-2">
                <span>Pelajari Lebih</span>
                <i class="fas fa-info-circle transform group-hover:scale-110 transition-transform"></i>
            </button>
        </div>
    </div>
</section>

<div class="container mx-auto px-4 -mt-24 mb-20 relative z-20">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 bg-white p-6 md:p-8 rounded-3xl shadow-2xl border border-gray-100">
        <div class="flex flex-col md:flex-row items-center md:items-start text-center md:text-left gap-3 md:gap-4 p-2" data-aos="fade-up" data-aos-delay="100">
            <div class="w-12 h-12 md:w-14 md:h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl md:text-2xl shadow-sm"><i class="fas fa-shipping-fast"></i></div>
            <div><h4 class="font-bold text-gray-800 text-sm md:text-base">Cepat</h4><p class="text-[10px] md:text-xs text-gray-500">Kirim Seluruh Indo</p></div>
        </div>
        <div class="flex flex-col md:flex-row items-center md:items-start text-center md:text-left gap-3 md:gap-4 p-2" data-aos="fade-up" data-aos-delay="200">
            <div class="w-12 h-12 md:w-14 md:h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center text-xl md:text-2xl shadow-sm"><i class="fas fa-shield-alt"></i></div>
            <div><h4 class="font-bold text-gray-800 text-sm md:text-base">Resmi</h4><p class="text-[10px] md:text-xs text-gray-500">100% Original</p></div>
        </div>
        <div class="flex flex-col md:flex-row items-center md:items-start text-center md:text-left gap-3 md:gap-4 p-2" data-aos="fade-up" data-aos-delay="300">
            <div class="w-12 h-12 md:w-14 md:h-14 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center text-xl md:text-2xl shadow-sm"><i class="fas fa-headset"></i></div>
            <div><h4 class="font-bold text-gray-800 text-sm md:text-base">24/7</h4><p class="text-[10px] md:text-xs text-gray-500">Support Online</p></div>
        </div>
        <div class="flex flex-col md:flex-row items-center md:items-start text-center md:text-left gap-3 md:gap-4 p-2" data-aos="fade-up" data-aos-delay="400">
            <div class="w-12 h-12 md:w-14 md:h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center text-xl md:text-2xl shadow-sm"><i class="fas fa-lock"></i></div>
            <div><h4 class="font-bold text-gray-800 text-sm md:text-base">Aman</h4><p class="text-[10px] md:text-xs text-gray-500">Enkripsi SSL</p></div>
        </div>
    </div>
</div>

<?php
// --- CONFIG & QUERY ---
$search_keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$category_filter = isset($_GET['category']) ? trim($_GET['category']) : '';
$is_filtering = ($search_keyword || $category_filter);

// Helper untuk Gambar
function getProductImage($imgSource) {
    if (empty($imgSource)) return 'https://placehold.co/600x600/f1f5f9/94a3b8?text=No+Image&font=montserrat';
    if (filter_var($imgSource, FILTER_VALIDATE_URL)) return $imgSource;
    return 'assets/images/' . $imgSource;
}

if ($is_filtering) {
    // MODE FILTER
    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];

    if ($search_keyword) {
        $sql .= " AND (name LIKE ? OR description LIKE ?)";
        $params[] = "%$search_keyword%";
        $params[] = "%$search_keyword%";
    }

    if ($category_filter) {
        $sql .= " AND category = ?";
        $params[] = $category_filter;
    }

    $sql .= " ORDER BY created_at DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $catalog_products = $stmt->fetchAll();
    $bestsellers = []; // Kosongkan bestseller saat filter aktif

} else {
    // MODE DEFAULT
    $stmt_best = $pdo->query("SELECT * FROM products ORDER BY price DESC LIMIT 4");
    $bestsellers = $stmt_best->fetchAll();

    $stmt_others = $pdo->query("SELECT * FROM products ORDER BY price DESC LIMIT 100 OFFSET 4");
    $catalog_products = $stmt_others->fetchAll();
}

$categories = ['Laptop', 'Smartphone', 'Gaming', 'Kamera', 'Audio', 'Smart Home', 'Aksesoris'];
?>

<?php if (!$is_filtering && count($bestsellers) > 0): ?>
<div id="bestsellers" class="container mx-auto px-4 pb-12">
    <div class="flex items-center justify-between mb-8" data-aos="fade-up">
        <div>
            <span class="text-orange-500 font-bold uppercase tracking-wider text-xs md:text-sm flex items-center gap-2">
                <i class="fas fa-fire"></i> Paling Diminati
            </span>
            <h2 class="text-2xl md:text-4xl font-extrabold text-gray-900 mt-1">Produk Terlaris</h2>
        </div>
        <div class="hidden md:block">
            <a href="#katalog" class="text-blue-600 font-bold hover:underline">Lihat Semua &rarr;</a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach($bestsellers as $index => $product): $delay = $index * 100; ?>
        <div class="group bg-white rounded-3xl shadow-lg border border-orange-100 overflow-hidden hover:shadow-orange-200/50 hover:shadow-2xl transition-all duration-300 hover:-translate-y-2 relative flex flex-col h-full" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
            <div class="absolute top-4 left-4 z-20">
                <span class="bg-gradient-to-r from-orange-500 to-red-500 text-white text-[10px] font-bold px-3 py-1 rounded-full shadow-lg">
                    TOP #<?= $index + 1 ?>
                </span>
            </div>

            <div class="relative overflow-hidden h-72 bg-gray-50 p-6 flex items-center justify-center">
                <div class="absolute inset-0 bg-orange-500/5 rounded-full scale-0 group-hover:scale-150 transition-transform duration-700 ease-out"></div>
                <a href="product.php?id=<?= $product['id'] ?>" class="relative z-10 w-full h-full flex items-center justify-center">
                    <img src="<?= htmlspecialchars(getProductImage($product['image'])) ?>" 
                         alt="<?= htmlspecialchars($product['name']) ?>" 
                         class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500 ease-in-out drop-shadow-sm group-hover:drop-shadow-xl mix-blend-multiply">
                </a>
            </div>
            
            <div class="p-6 flex flex-col flex-grow relative bg-white">
                <div class="text-xs font-bold text-orange-500 mb-1 uppercase tracking-wide"><?= htmlspecialchars($product['category'] ?? 'Elektronik') ?></div>
                <a href="product.php?id=<?= $product['id'] ?>" class="block">
                    <h3 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-orange-600 transition line-clamp-1" title="<?= htmlspecialchars($product['name']) ?>">
                        <?= htmlspecialchars($product['name']) ?>
                    </h3>
                </a>
                <div class="flex items-center mb-3 text-yellow-400 text-xs gap-1">
                    <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    <span class="text-gray-400 ml-1 font-medium">(5.0)</span>
                </div>
                <div class="flex items-center justify-between mt-auto pt-4 border-t border-gray-100">
                    <div class="flex flex-col">
                        <span class="text-xs text-gray-400 font-medium">Harga</span>
                        <span class="text-xl font-extrabold text-gray-900">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-orange-50 text-orange-500 flex items-center justify-center cursor-default" title="Tersedia">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<div id="katalog" class="bg-gray-50/50 py-10">
    <div class="container mx-auto px-4">
        
        <div class="sticky top-0 z-30 bg-white/90 backdrop-blur-md py-4 mb-8 border-b border-gray-100 -mx-4 px-4 md:mx-0 md:px-0 md:rounded-xl shadow-sm md:shadow-none" data-aos="fade-down">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                
                <div>
                    <?php if($is_filtering): ?>
                        <span class="text-blue-600 font-bold uppercase text-[10px] md:text-xs">Filter Aktif</span>
                        <h2 class="text-xl md:text-2xl font-extrabold text-gray-900">
                            <?= $category_filter ? "$category_filter" : "Cari: \"$search_keyword\"" ?>
                        </h2>
                    <?php else: ?>
                        <h2 class="text-xl md:text-3xl font-extrabold text-gray-900">Koleksi Lengkap</h2>
                        <div class="w-16 h-1 bg-blue-600 rounded-full mt-1"></div>
                    <?php endif; ?>
                </div>

                <div class="w-full md:w-auto">
                    <div class="flex gap-2 overflow-x-auto category-scroll pb-2 snap-x">
                        <a href="index.php#katalog" class="snap-start flex-shrink-0 px-5 py-2 rounded-full border border-gray-200 font-bold text-xs md:text-sm transition-all <?= (!$category_filter) ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-50' ?>">
                            Semua
                        </a>
                        <?php foreach($categories as $cat): ?>
                            <a href="index.php?category=<?= urlencode($cat) ?>#katalog" class="snap-start flex-shrink-0 px-5 py-2 rounded-full border border-gray-200 font-bold text-xs md:text-sm transition-all <?= ($category_filter == $cat) ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-gray-600 hover:bg-gray-50' ?>">
                                <?= $cat ?>
                            </a>
                        <?php endforeach; ?>
                        <div class="w-2 flex-shrink-0"></div>
                    </div>
                </div>
            </div>
            
            <?php if($is_filtering): ?>
                <div class="mt-2">
                    <a href="index.php#katalog" class="text-xs text-red-500 hover:underline flex items-center gap-1"><i class="fas fa-times"></i> Hapus Filter</a>
                </div>
            <?php endif; ?>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3 md:gap-6">
            <?php
            if (count($catalog_products) > 0):
                foreach ($catalog_products as $index => $product):
                    $delay = ($index % 5) * 50; 
            ?>
            <div class="group bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-xl transition-all duration-300 relative flex flex-col h-full hover:-translate-y-1" data-aos="fade-up" data-aos-delay="<?= $delay ?>">
                
                <div class="relative overflow-hidden h-36 md:h-48 bg-white p-4 flex items-center justify-center">
                    <a href="product.php?id=<?= $product['id'] ?>" class="relative z-10 w-full h-full flex items-center justify-center">
                        <img src="<?= htmlspecialchars(getProductImage($product['image'])) ?>" 
                             alt="<?= htmlspecialchars($product['name']) ?>" 
                             class="w-full h-full object-contain transform group-hover:scale-110 transition duration-500 ease-in-out">
                    </a>
                </div>
                
                <div class="p-3 md:p-4 flex flex-col flex-grow bg-white border-t border-gray-50">
                    <div class="text-[9px] md:text-[10px] font-bold text-blue-500 mb-1 uppercase tracking-wide truncate">
                        <?= htmlspecialchars($product['category'] ?? 'Umum') ?>
                    </div>
                    <a href="product.php?id=<?= $product['id'] ?>" class="block">
                        <h3 class="text-xs md:text-sm font-bold text-gray-800 mb-1 group-hover:text-blue-600 transition line-clamp-2 min-h-[32px] md:min-h-[40px]" title="<?= htmlspecialchars($product['name']) ?>">
                            <?= htmlspecialchars($product['name']) ?>
                        </h3>
                    </a>
                    
                    <div class="mt-auto pt-2">
                        <span class="block text-xs md:text-sm font-extrabold text-gray-900">Rp <?= number_format($product['price'], 0, ',', '.') ?></span>
                        <div class="flex items-center justify-between mt-2">
                            <div class="flex items-center text-yellow-400 text-[9px] md:text-[10px] gap-0.5">
                                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                <span class="text-gray-400 ml-1">(4.8)</span>
                            </div>
                            <div class="text-gray-300 group-hover:text-blue-600 transition-colors">
                                <i class="fas fa-shopping-bag text-xs md:text-sm"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; else: ?>
                <div class="col-span-full text-center py-20 bg-white rounded-3xl border-2 border-dashed border-gray-300">
                    <div class="inline-block p-6 rounded-full bg-gray-50 shadow-md mb-4 animate-bounce"><i class="fas fa-search text-4xl text-gray-400"></i></div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Produk tidak ditemukan</h3>
                    <p class="text-sm text-gray-500 mb-6">Coba kata kunci lain atau reset filter.</p>
                    <a href="index.php" class="text-sm font-bold text-blue-600 hover:underline">Lihat Semua Produk</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<section class="container mx-auto px-4 mb-20" data-aos="fade-up">
    <div class="bg-gradient-to-r from-gray-900 via-blue-900 to-indigo-900 rounded-3xl p-8 md:p-16 relative overflow-hidden shadow-2xl flex flex-col md:flex-row items-center justify-between gap-8">
        <div class="relative z-10 max-w-lg text-center md:text-left">
            <h2 class="text-2xl md:text-4xl font-bold text-white mb-4">Butuh Bantuan Rakit PC?</h2>
            <p class="text-blue-100 text-sm md:text-lg">Konsultasikan kebutuhan spesifikasi komputer impian Anda dengan tim ahli kami secara gratis.</p>
        </div>
        <div class="relative z-10 flex-shrink-0">
            <a href="#" class="inline-flex items-center gap-3 bg-green-500 hover:bg-green-400 text-white font-bold py-3 px-6 md:py-4 md:px-8 rounded-full shadow-lg transition transform hover:-translate-y-1 hover:shadow-green-500/50 text-sm md:text-base">
                <i class="fab fa-whatsapp text-xl md:text-2xl"></i> 
                <span>Chat WhatsApp</span>
            </a>
        </div>
        <div class="absolute -right-20 -bottom-32 w-96 h-96 bg-blue-500 rounded-full blur-[100px] opacity-30 pointer-events-none"></div>
        <div class="absolute -left-20 -top-32 w-96 h-96 bg-purple-500 rounded-full blur-[100px] opacity-20 pointer-events-none"></div>
    </div>
</section>

<div id="infoModal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
    
    <div class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity duration-300 opacity-0" id="modalBackdrop" onclick="closeInfoModal()"></div>
    
    <div class="relative w-full max-w-6xl bg-white rounded-2xl shadow-2xl overflow-hidden transform scale-95 opacity-0 transition-all duration-300 flex flex-col md:flex-row h-[85vh] md:h-[80vh]" id="modalPanel">
        
        <div class="w-full md:w-[280px] bg-slate-50 border-b md:border-b-0 md:border-r border-gray-200 flex flex-col flex-shrink-0 z-10">
            <div class="p-6 pb-2">
                <div class="flex items-center gap-3 mb-2">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white text-sm shadow-md animate-float">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <span class="font-bold text-lg text-gray-800 tracking-tight">ElectroTech</span>
                </div>
                <p class="text-xs text-gray-500 pl-1">Knowledge Base v2.0</p>
            </div>

            <nav class="flex-1 px-4 py-2 overflow-x-auto md:overflow-y-auto custom-scrollbar md:space-y-2 flex md:block gap-2 items-center md:items-stretch">
                <button onclick="switchTab('about')" id="tab-btn-about" class="modal-nav-btn w-auto md:w-full text-left px-4 py-3 rounded-xl font-medium text-sm transition-all duration-300 flex items-center gap-3 whitespace-nowrap group">
                    <i class="fas fa-rocket w-5 text-center group-hover:rotate-12 transition-transform"></i> Tentang Kami
                </button>
                <button onclick="switchTab('payment')" id="tab-btn-payment" class="modal-nav-btn w-auto md:w-full text-left px-4 py-3 rounded-xl font-medium text-sm transition-all duration-300 flex items-center gap-3 whitespace-nowrap text-gray-500 hover:text-blue-600 group">
                    <i class="fas fa-wallet w-5 text-center group-hover:scale-110 transition-transform"></i> Cara Bayar
                </button>
                <button onclick="switchTab('faq')" id="tab-btn-faq" class="modal-nav-btn w-auto md:w-full text-left px-4 py-3 rounded-xl font-medium text-sm transition-all duration-300 flex items-center gap-3 whitespace-nowrap text-gray-500 hover:text-blue-600 group">
                    <i class="fas fa-question-circle w-5 text-center group-hover:rotate-12 transition-transform"></i> FAQ
                </button>
                <button onclick="switchTab('contact')" id="tab-btn-contact" class="modal-nav-btn w-auto md:w-full text-left px-4 py-3 rounded-xl font-medium text-sm transition-all duration-300 flex items-center gap-3 whitespace-nowrap text-gray-500 hover:text-blue-600 group">
                    <i class="fas fa-headset w-5 text-center group-hover:scale-110 transition-transform"></i> Hubungi Kami
                </button>
            </nav>
            
            <div class="p-4 text-center border-t border-gray-200 hidden md:block">
                <p class="text-[10px] text-gray-400">&copy; 2026 ElectroTech System</p>
            </div>
        </div>

        <div class="flex-1 relative flex flex-col bg-white overflow-hidden">
            <button onclick="closeInfoModal()" class="absolute top-4 right-4 z-20 w-8 h-8 bg-gray-100 hover:bg-red-50 text-gray-400 hover:text-red-500 rounded-full flex items-center justify-center transition-colors shadow-sm group">
                <i class="fas fa-times group-hover:rotate-90 transition-transform duration-300"></i>
            </button>

            <div class="flex-1 overflow-y-auto custom-scrollbar p-6 md:p-10 scroll-smooth">
                
                <div id="tab-content-about" class="tab-content animate-fadeUp">
                    <div class="relative bg-gradient-to-r from-blue-900 to-slate-900 rounded-2xl p-8 text-white mb-8 overflow-hidden shadow-xl">
                        <div class="relative z-10">
                            <span class="bg-white/10 backdrop-blur-md text-xs font-bold px-3 py-1 rounded-full border border-white/20 mb-3 inline-block">THE FUTURE IS NOW</span>
                            <h2 class="text-3xl md:text-4xl font-extrabold mb-2 leading-tight">Revolusi Gaya Hidup<br><span class="text-blue-400">Digital Anda</span></h2>
                            <p class="text-blue-200 text-sm max-w-lg mt-2">Menghubungkan imajinasi dengan realitas melalui teknologi tercanggih.</p>
                        </div>
                        <i class="fas fa-globe absolute -bottom-8 -right-8 text-[10rem] opacity-10 animate-spin" style="animation-duration: 20s;"></i>
                    </div>

                    <div class="max-w-3xl mx-auto space-y-8">
                        <div class="prose prose-lg text-gray-600 text-justify leading-relaxed">
                            <p>
                                <span class="text-5xl float-left mr-3 mt-[-15px] font-bold text-blue-600">D</span>i era di mana algoritma dan silikon menggerakkan dunia, <strong>ElectroTech</strong> hadir bukan sekadar sebagai toko, melainkan sebagai gerbang menuju masa depan. Kami percaya bahwa teknologi bukan hanya tentang spesifikasi di atas kertas, tetapi tentang <em>possibilities</em>—kemungkinan tak terbatas yang bisa Anda capai.
                            </p>
                            <p>
                                Setiap produk di etalase kami adalah hasil kurasi ketat dari para <em>tech-enthusiast</em>. Kami memahami bahwa sebuah laptop bukan hanya alat ketik, tapi kanvas bagi desainer dan arena bagi gamer. Sebuah smartphone bukan hanya alat komunikasi, tapi jendela dunia bagi konten kreator.
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-blue-50 p-5 rounded-xl border-l-4 border-blue-500 hover:shadow-md transition-all group">
                                <div class="flex items-center gap-3 mb-2">
                                    <i class="fas fa-award text-blue-600 text-xl group-hover:scale-125 transition-transform"></i>
                                    <h4 class="font-bold text-gray-800">Kurasi Premium</h4>
                                </div>
                                <p class="text-sm text-gray-600">Kami menolak menjual barang "asal murah". Hanya kualitas terbaik yang lolos standar kami.</p>
                            </div>
                            <div class="bg-purple-50 p-5 rounded-xl border-l-4 border-purple-500 hover:shadow-md transition-all group">
                                <div class="flex items-center gap-3 mb-2">
                                    <i class="fas fa-infinity text-purple-600 text-xl group-hover:scale-125 transition-transform"></i>
                                    <h4 class="font-bold text-gray-800">Ekosistem Lengkap</h4>
                                </div>
                                <p class="text-sm text-gray-600">Dari setup gaming hingga smart home, bangun ekosistem digital Anda di satu tempat.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 divide-x divide-gray-200 border-t border-b border-gray-100 py-6">
                            <div class="text-center px-2">
                                <div class="text-2xl font-bold text-gray-900 animate-pulse">100%</div>
                                <div class="text-xs text-gray-500 uppercase tracking-wide mt-1">Original</div>
                            </div>
                            <div class="text-center px-2">
                                <div class="text-2xl font-bold text-gray-900">24/7</div>
                                <div class="text-xs text-gray-500 uppercase tracking-wide mt-1">Support</div>
                            </div>
                            <div class="text-center px-2">
                                <div class="text-2xl font-bold text-gray-900">4.9</div>
                                <div class="text-xs text-gray-500 uppercase tracking-wide mt-1">Rating</div>
                            </div>
                        </div>

                        <div class="text-center bg-gray-900 text-white p-6 rounded-xl shadow-lg">
                            <p class="italic font-medium mb-3">"Jangan biarkan teknologi membatasi imajinasi Anda. Upgrade hari ini."</p>
                            <button onclick="closeInfoModal()" class="text-xs font-bold bg-blue-600 hover:bg-blue-500 px-4 py-2 rounded-full transition">Mulai Belanja &rarr;</button>
                        </div>
                    </div>
                </div>

                <div id="tab-content-payment" class="tab-content hidden animate-fadeUp">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <i class="fas fa-credit-card text-blue-600 animate-pulse"></i> Metode Pembayaran
                    </h2>
                    <div class="space-y-4">
                        <div class="group flex flex-col md:flex-row gap-4 p-5 rounded-2xl border border-gray-200 hover:border-blue-400 hover:shadow-lg transition-all duration-300 bg-white">
                            <div class="flex-shrink-0 w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-2xl group-hover:rotate-12 transition-transform">
                                <i class="fas fa-university"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <h3 class="font-bold text-gray-800 text-lg">Transfer Bank (VA)</h3>
                                    <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2 py-1 rounded uppercase">Otomatis</span>
                                </div>
                                <p class="text-sm text-gray-500 mt-1 mb-3">Verifikasi pembayaran instan 24 jam tanpa perlu upload bukti transfer.</p>
                                <div class="flex gap-2">
                                    <span class="px-2 py-1 bg-gray-100 rounded text-xs font-bold text-gray-600">BCA</span>
                                    <span class="px-2 py-1 bg-gray-100 rounded text-xs font-bold text-gray-600">Mandiri</span>
                                    <span class="px-2 py-1 bg-gray-100 rounded text-xs font-bold text-gray-600">BRI</span>
                                </div>
                            </div>
                        </div>
                        <div class="group flex flex-col md:flex-row gap-4 p-5 rounded-2xl border border-gray-200 hover:border-purple-400 hover:shadow-lg transition-all duration-300 bg-white">
                            <div class="flex-shrink-0 w-14 h-14 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-2xl group-hover:scale-110 transition-transform">
                                <i class="fas fa-qrcode"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <h3 class="font-bold text-gray-800 text-lg">QRIS (E-Wallet)</h3>
                                    <span class="bg-purple-100 text-purple-700 text-[10px] font-bold px-2 py-1 rounded uppercase">Instan</span>
                                </div>
                                <p class="text-sm text-gray-500 mt-1 mb-3">Scan kode QR langsung dari aplikasi e-wallet atau mobile banking favorit Anda.</p>
                                <div class="text-xs text-gray-400 flex items-center gap-2">
                                    <i class="fas fa-check-circle text-green-500"></i> Support: GoPay, OVO, Dana, ShopeePay
                                </div>
                            </div>
                        </div>
                        <div class="group flex flex-col md:flex-row gap-4 p-5 rounded-2xl border border-gray-200 hover:border-orange-400 hover:shadow-lg transition-all duration-300 bg-white">
                            <div class="flex-shrink-0 w-14 h-14 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center text-2xl group-hover:rotate-12 transition-transform">
                                <i class="fas fa-hand-holding-dollar"></i>
                            </div>
                            <div class="flex-1">
                                <h3 class="font-bold text-gray-800 text-lg">COD (Bayar di Tempat)</h3>
                                <p class="text-sm text-gray-500 mt-1">Bayar tunai kepada kurir saat barang sampai. Pastikan nomor HP aktif agar kurir mudah menghubungi.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="tab-content-faq" class="tab-content hidden animate-fadeUp">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <i class="fas fa-question-circle text-blue-600 animate-pulse"></i> Pertanyaan Umum
                    </h2>
                    <div class="space-y-4">
                        <details class="group bg-gray-50 rounded-xl border border-gray-200 overflow-hidden transition-all duration-300 open:bg-blue-50 open:border-blue-200">
                            <summary class="flex justify-between items-center p-4 cursor-pointer font-semibold text-gray-700 select-none">
                                <span>Apakah produk bergaransi resmi?</span>
                                <i class="fas fa-chevron-down text-sm transition-transform group-open:rotate-180 text-gray-400 group-open:text-blue-500"></i>
                            </summary>
                            <div class="p-4 pt-0 text-sm text-gray-600 leading-relaxed border-t border-transparent group-open:border-blue-100 group-open:pt-4">
                                <strong class="text-blue-600">100% Resmi.</strong> Kami hanya menjual produk dari distributor resmi Indonesia (TAM, iBox, Sinar Mas, dll). Klaim garansi bisa dilakukan di service center resmi di seluruh Indonesia.
                            </div>
                        </details>
                        <details class="group bg-gray-50 rounded-xl border border-gray-200 overflow-hidden transition-all duration-300 open:bg-blue-50 open:border-blue-200">
                            <summary class="flex justify-between items-center p-4 cursor-pointer font-semibold text-gray-700 select-none">
                                <span>Berapa lama estimasi pengiriman?</span>
                                <i class="fas fa-chevron-down text-sm transition-transform group-open:rotate-180 text-gray-400 group-open:text-blue-500"></i>
                            </summary>
                            <div class="p-4 pt-0 text-sm text-gray-600 leading-relaxed border-t border-transparent group-open:border-blue-100 group-open:pt-4">
                                <ul class="list-disc pl-4 space-y-1">
                                    <li><strong>Instant (Gojek/Grab):</strong> Tiba di hari yang sama (Max order 15.00 WIB).</li>
                                    <li><strong>Reguler Jawa:</strong> 1-3 Hari Kerja.</li>
                                    <li><strong>Luar Jawa:</strong> 3-5 Hari Kerja.</li>
                                </ul>
                            </div>
                        </details>
                        <details class="group bg-gray-50 rounded-xl border border-gray-200 overflow-hidden transition-all duration-300 open:bg-blue-50 open:border-blue-200">
                            <summary class="flex justify-between items-center p-4 cursor-pointer font-semibold text-gray-700 select-none">
                                <span>Bagaimana kebijakan retur barang?</span>
                                <i class="fas fa-chevron-down text-sm transition-transform group-open:rotate-180 text-gray-400 group-open:text-blue-500"></i>
                            </summary>
                            <div class="p-4 pt-0 text-sm text-gray-600 leading-relaxed border-t border-transparent group-open:border-blue-100 group-open:pt-4">
                                Kami memberikan <strong>Garansi Toko 7 Hari</strong> ganti baru jika ada cacat pabrik. Wajib menyertakan video unboxing tanpa jeda (no cut). Kerusakan akibat kelalaian pengguna (jatuh/kena air) tidak ditanggung.
                            </div>
                        </details>
                    </div>
                </div>

                <div id="tab-content-contact" class="tab-content hidden animate-fadeUp">
                    <div class="flex flex-col items-center justify-center h-full text-center pt-6">
                        <div class="w-20 h-20 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-3xl mb-6 shadow-inner animate-float">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Butuh Bantuan Personal?</h2>
                        <p class="text-gray-500 max-w-md mb-8 text-sm">Tim Customer Success kami siap membantu Anda menyelesaikan masalah pemesanan atau konsultasi produk.</p>
                        
                        <div class="w-full grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <a href="#" class="group relative overflow-hidden bg-green-500 text-white p-4 rounded-xl shadow-lg transition-all hover:bg-green-600 hover:shadow-green-200 hover:-translate-y-1">
                                <div class="relative z-10 flex items-center justify-center gap-3">
                                    <i class="fab fa-whatsapp text-2xl group-hover:rotate-12 transition-transform"></i>
                                    <div class="text-left">
                                        <div class="text-[10px] uppercase opacity-80 font-bold">Chat Live</div>
                                        <div class="font-bold text-lg">WhatsApp</div>
                                    </div>
                                </div>
                            </a>
                            
                            <a href="#" class="group relative overflow-hidden bg-gray-800 text-white p-4 rounded-xl shadow-lg transition-all hover:bg-gray-900 hover:shadow-gray-400 hover:-translate-y-1">
                                <div class="relative z-10 flex items-center justify-center gap-3">
                                    <i class="fas fa-envelope text-2xl group-hover:scale-110 transition-transform"></i>
                                    <div class="text-left">
                                        <div class="text-[10px] uppercase opacity-80 font-bold">Email Support</div>
                                        <div class="font-bold text-lg">hello@electro.id</div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="mt-8 text-xs text-gray-400">
                            <p>Jam Operasional: Senin - Minggu (09.00 - 21.00 WIB)</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
    function openInfoModal() {
        const modal = document.getElementById('infoModal');
        const backdrop = document.getElementById('modalBackdrop');
        const panel = document.getElementById('modalPanel');
        modal.classList.remove('hidden');
        document.body.classList.add('modal-open');
        setTimeout(() => {
            backdrop.classList.remove('opacity-0');
            panel.classList.remove('opacity-0', 'scale-95');
            panel.classList.add('scale-100');
        }, 10);
    }

    function closeInfoModal() {
        const modal = document.getElementById('infoModal');
        const backdrop = document.getElementById('modalBackdrop');
        const panel = document.getElementById('modalPanel');
        backdrop.classList.add('opacity-0');
        panel.classList.remove('scale-100');
        panel.classList.add('opacity-0', 'scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.classList.remove('modal-open');
        }, 300); 
    }

    function switchTab(tabName) {
        document.querySelectorAll('.tab-content').forEach(el => {
            el.classList.add('hidden');
            el.classList.remove('animate-fadeUp'); 
        });
        const buttons = ['about', 'payment', 'faq', 'contact'];
        buttons.forEach(btn => {
            const el = document.getElementById('tab-btn-' + btn);
            el.classList.remove('active');
            el.classList.add('hover:bg-white', 'hover:shadow-sm');
        });
        const content = document.getElementById('tab-content-' + tabName);
        content.classList.remove('hidden');
        void content.offsetWidth;
        content.classList.add('animate-fadeUp');
        const activeBtn = document.getElementById('tab-btn-' + tabName);
        activeBtn.classList.remove('hover:bg-white', 'hover:shadow-sm');
        activeBtn.classList.add('active');
    }

    AOS.init({ once: true, offset: 100, duration: 800 });
</script>

<?php require_once 'includes/footer.php'; ?>