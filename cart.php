<?php 
ob_start(); // Buffer output di awal sekali 
require_once 'includes/header.php'; 

// ---------------------------------------------------------
// 1. LOGIC HANDLER (PHP)
// ---------------------------------------------------------

// Cek Login Status untuk dipakai di JS nanti
$isLoggedIn = isset($_SESSION['user_id']) ? 'true' : 'false';

// Init Cart
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// A. HANDLE AJAX REQUEST (Update Quantity Professional)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_action'])) {
    // Bersihkan semua output/spasi yang mungkin ter-render dari header.php
    ob_end_clean(); 
    
    header('Content-Type: application/json');
    
    try {
        $id = $_POST['product_id'];
        $action = $_POST['ajax_action'];

        if ($action === 'update_qty') {
            // 1. Ambil Data Real-time
            $stmt = $pdo->prepare("SELECT price, stock FROM products WHERE id = ?");
            $stmt->execute([$id]);
            $product = $stmt->fetch();

            if (!$product) {
                throw new Exception('Produk tidak ditemukan');
            }

            // 2. Validasi Input
            $qty = intval($_POST['qty']);
            $message = null;

            // 3. Logic Stok
            if ($qty < 1) $qty = 1;
            if ($qty > $product['stock']) {
                $qty = $product['stock'];
                $message = 'Stok mentok di ' . $product['stock'];
            }

            // 4. Simpan Session
            $_SESSION['cart'][$id] = $qty;
            $newSubtotal = $product['price'] * $qty;

            echo json_encode([
                'status' => 'success',
                'new_qty' => $qty,
                'stock_limit' => $product['stock'], // Kirim info stok
                'new_subtotal' => $newSubtotal,
                'new_subtotal_formatted' => number_format($newSubtotal, 0, ',', '.'),
                'message' => $message
            ]);
            exit;
        }
    } catch (Exception $e) {
        // Tangkap error PHP agar tetap return JSON valid
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        exit;
    }
}

// B. HANDLE FORM SUBMIT BIASA (Remove Item)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['ajax_action'])) {
    // Pastikan ID diset sebelum diproses
    if(isset($_POST['product_id']) && isset($_POST['action'])) {
        $id = $_POST['product_id'];
        $action = $_POST['action'];

        if ($action === 'remove') {
            unset($_SESSION['cart'][$id]);
        } 
    }
    
    // Redirect agar tidak resubmit form saat refresh
    echo "<script>window.location.href='cart.php';</script>";
    exit;
}
?>

<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* 1. Preloader Overlay */
    #preloader {
        position: fixed; top: 0; left: 0; width: 100%; height: 100%;
        background: #ffffff; z-index: 9999;
        display: flex; justify-content: center; align-items: center;
        transition: opacity 0.5s ease-out, visibility 0.5s;
    }
    .loader {
        width: 48px; height: 48px;
        border: 5px solid #E5E7EB; border-bottom-color: #2563EB;
        border-radius: 50%; animation: rotation 1s linear infinite;
    }
    @keyframes rotation { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

    /* 2. Entry Animation */
    .animate-entry { opacity: 0; transform: translateY(20px); animation: fadeInUp 0.6s ease-out forwards; }
    @keyframes fadeInUp { to { opacity: 1; transform: translateY(0); } }
    tr.animate-entry:nth-child(1) { animation-delay: 0.1s; }
    tr.animate-entry:nth-child(2) { animation-delay: 0.2s; }
    tr.animate-entry:nth-child(3) { animation-delay: 0.3s; }

    /* 3. Custom Checkbox */
    .custom-checkbox {
        width: 1.25rem; height: 1.25rem; border-radius: 0.25rem;
        border: 2px solid #D1D5DB; cursor: pointer; accent-color: #2563EB;
        transition: transform 0.2s;
    }
    .custom-checkbox:checked { transform: scale(1.1); }

    /* Hide Number Input Arrows */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    
    /* Empty State Animation */
    @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-15px); } }
    .animate-float { animation: float 4s ease-in-out infinite; }
</style>

<div id="preloader">
    <div class="text-center">
        <div class="loader mx-auto mb-4"></div>
        <p class="text-gray-500 text-sm font-medium tracking-wider animate-pulse">MEMUAT KERANJANG...</p>
    </div>
</div>

<div class="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto animate-entry">
        
        <div class="flex flex-col md:flex-row items-center justify-between mb-10">
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                Keranjang Belanja <span class="text-blue-600">.</span>
            </h2>
            <?php if (!empty($_SESSION['cart'])): ?>
                <div class="mt-4 md:mt-0 flex items-center gap-2 text-sm font-medium text-blue-700 bg-blue-50 px-5 py-2.5 rounded-full border border-blue-100 shadow-sm">
                    <i class="fas fa-shopping-bag"></i>
                    <span id="total-items-badge"><?= count($_SESSION['cart']) ?></span> Item di Keranjang
                </div>
            <?php endif; ?>
        </div>

        <?php if (empty($_SESSION['cart'])): ?>
            <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-16 text-center max-w-3xl mx-auto relative overflow-hidden animate-entry">
                <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-blue-400 to-indigo-500"></div>
                <div class="animate-float mb-8 inline-block relative">
                    <div class="absolute inset-0 bg-blue-100 rounded-full blur-xl opacity-50"></div>
                    <i class="fas fa-cart-arrow-down text-9xl text-gray-300 relative z-10"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-3">Wah, Keranjangmu Kosong!</h3>
                <p class="text-gray-500 mb-10 max-w-md mx-auto">Sepertinya Anda belum menemukan barang yang cocok.</p>
                <a href="index.php" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-4 rounded-xl font-bold shadow-lg shadow-blue-200 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <i class="fas fa-arrow-left"></i> Mulai Belanja
                </a>
            </div>

        <?php else: ?>
            <div class="flex flex-col xl:flex-row gap-8">
                
                <div class="xl:w-2/3 w-full">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider border-b border-gray-200">
                                    <tr>
                                        <th class="p-6 w-10">
                                            <input type="checkbox" id="selectAll" class="custom-checkbox" onchange="toggleSelectAll(this)" checked>
                                        </th>
                                        <th class="p-6">Produk</th>
                                        <th class="p-6 text-center">Jumlah</th>
                                        <th class="p-6 text-right">Total</th>
                                        <th class="p-6 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <?php 
                                    $ids = implode(',', array_keys($_SESSION['cart']));
                                    // Pastikan query mengambil kolom 'stock' juga
                                    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
                                    
                                    while($item = $stmt->fetch()):
                                        $qty = $_SESSION['cart'][$item['id']];
                                        // Validasi qty vs stock saat load halaman
                                        $safeQty = min($qty, $item['stock']);
                                        $subtotal = $item['price'] * $safeQty;
                                    ?>
                                    <tr class="group hover:bg-blue-50/30 transition-colors duration-300 animate-entry" id="row-<?= $item['id'] ?>">
                                        <td class="p-6">
                                            <input type="checkbox" 
                                                   class="item-checkbox custom-checkbox" 
                                                   value="<?= $item['id'] ?>" 
                                                   data-current-subtotal="<?= $subtotal ?>" 
                                                   onchange="calculateTotal()" 
                                                   checked>
                                        </td>
                                        
                                        <td class="p-6">
                                            <div class="flex items-center gap-4">
                                                <div class="w-20 h-20 rounded-xl bg-gray-100 border border-gray-200 overflow-hidden flex-shrink-0">
                                                    <img src="assets/images/<?= $item['image'] ?? 'default.jpg' ?>" 
                                                         alt="<?= htmlspecialchars($item['name']) ?>" 
                                                         class="w-full h-full object-cover">
                                                </div>
                                                <div>
                                                    <h4 class="font-bold text-gray-900"><?= htmlspecialchars($item['name']) ?></h4>
                                                    <p class="text-xs text-gray-500 mt-1">ID: #<?= $item['id'] ?></p>
                                                    <span class="text-blue-600 text-xs font-semibold bg-blue-50 px-2 py-0.5 rounded mt-1 inline-block">
                                                        Rp <?= number_format($item['price'], 0, ',', '.') ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="p-6">
                                            <div class="flex items-center border border-gray-300 rounded-lg shadow-sm overflow-hidden w-fit mx-auto bg-white relative">
                                                
                                                <button type="button" 
                                                        onclick="changeQty(<?= $item['id'] ?>, -1)"
                                                        class="btn-minus-<?= $item['id'] ?> w-8 h-10 flex items-center justify-center bg-gray-50 hover:bg-gray-200 transition text-gray-600 active:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed"
                                                        <?= ($safeQty <= 1) ? 'disabled' : '' ?>>
                                                    <i class="fas fa-minus text-xs"></i>
                                                </button>
                                                
                                                <input type="number" 
                                                       id="qty-input-<?= $item['id'] ?>" 
                                                       value="<?= $safeQty ?>" 
                                                       min="1"
                                                       max="<?= $item['stock'] ?>"
                                                       data-stock="<?= $item['stock'] ?>"
                                                       oninput="handleManualInput(<?= $item['id'] ?>, this.value)"
                                                       class="w-12 h-10 text-center border-x border-gray-200 text-sm font-bold text-gray-700 focus:ring-0 focus:outline-none appearance-none m-0">
                                                
                                                <button type="button" 
                                                        onclick="changeQty(<?= $item['id'] ?>, 1)"
                                                        class="btn-plus-<?= $item['id'] ?> w-8 h-10 flex items-center justify-center bg-gray-50 hover:bg-gray-200 transition text-gray-600 active:bg-gray-300 disabled:opacity-50 disabled:cursor-not-allowed"
                                                        <?= ($safeQty >= $item['stock']) ? 'disabled' : '' ?>>
                                                    <i class="fas fa-plus text-xs"></i>
                                                </button>

                                                <div id="spinner-<?= $item['id'] ?>" class="hidden absolute inset-0 bg-white/90 flex items-center justify-center z-10">
                                                    <i class="fas fa-circle-notch fa-spin text-blue-600 text-xs"></i>
                                                </div>
                                            </div>
                                            
                                            <div class="text-center mt-2">
                                                <span class="text-[10px] text-gray-400">Stok: <?= $item['stock'] ?></span>
                                            </div>
                                        </td>

                                        <td class="p-6 text-right font-bold text-gray-800">
                                            <span id="subtotal-text-<?= $item['id'] ?>">
                                                Rp <?= number_format($subtotal, 0, ',', '.') ?>
                                            </span>
                                        </td>
                                        
                                        <td class="p-6 text-center">
                                            <form action="cart.php" method="POST">
                                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                                <input type="hidden" name="action" value="remove">
                                                <button type="button" onclick="confirmRemove(this)" class="w-9 h-9 rounded-lg flex items-center justify-center text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all shadow-sm border border-transparent hover:border-red-100">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="xl:w-1/3 w-full animate-entry" style="animation-delay: 0.5s;">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6 sticky top-24">
                        <h3 class="text-lg font-bold text-gray-900 mb-5 border-b border-gray-100 pb-3">Ringkasan Pesanan</h3>
                        
                        <div class="space-y-3 mb-6">
                            <div class="flex justify-between text-sm text-gray-500">
                                <span>Total Item Dipilih</span>
                                <span class="font-medium text-gray-900" id="selected-count">0 Item</span>
                            </div>
                            <div class="flex justify-between text-sm text-gray-500 items-center">
                                <span>Pajak (PPN)</span>
                                <span class="text-xs font-bold text-green-600 bg-green-50 px-2 py-1 rounded">Termasuk</span>
                            </div>
                            <div class="pt-4 border-t border-dashed border-gray-200 flex justify-between items-end">
                                <span class="font-bold text-gray-900">Total Bayar</span>
                                <span class="font-extrabold text-2xl text-blue-600" id="grand-total">Rp 0</span>
                            </div>
                        </div>

                        <form id="checkoutForm" action="checkout.php" method="POST">
                            </form>

                        <button onclick="handleCheckout()" id="checkoutBtn"
                                class="w-full bg-gray-900 hover:bg-black text-white py-4 rounded-xl font-bold shadow-lg hover:shadow-gray-400/50 transform hover:-translate-y-1 transition-all duration-300 flex items-center justify-center gap-3 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span>Checkout Sekarang</span>
                            <i class="fas fa-lock text-sm opacity-70"></i>
                        </button>
                    </div>
                </div>

            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// --- GLOBAL VARS ---
let debounceTimer = {};

// --- 1. PAGE LOAD ---
window.addEventListener('load', () => {
    document.getElementById('preloader').style.opacity = '0';
    setTimeout(() => document.getElementById('preloader').style.display = 'none', 500);
    calculateTotal();
    
    document.querySelectorAll('input[type="number"]').forEach(input => {
        input.setAttribute('data-old-value', input.value);
    });
});

const formatRupiah = (num) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(num);

// --- 2. KLIK TOMBOL (+/-) ---
function changeQty(id, delta) {
    const input = document.getElementById(`qty-input-${id}`);
    let currentQty = parseInt(input.value) || 0;
    let maxStock = parseInt(input.getAttribute('data-stock'));
    let newQty = currentQty + delta;

    if (newQty < 1) return;
    if (newQty > maxStock) {
        showToast('warning', `Stok maksimal ${maxStock}`);
        return;
    }
    input.value = newQty;
    sendQtyToServer(id, newQty);
}

// --- 3. KETIK MANUAL ---
function handleManualInput(id, value) {
    const input = document.getElementById(`qty-input-${id}`);
    let qty = parseInt(value);
    let maxStock = parseInt(input.getAttribute('data-stock'));

    clearTimeout(debounceTimer[id]);
    if (value === '') return;
    if (qty < 1) qty = 1;
    if (qty > maxStock) {
        showToast('warning', `Maksimal stok ${maxStock}`);
        qty = maxStock;
        input.value = maxStock;
    }
    debounceTimer[id] = setTimeout(() => {
        sendQtyToServer(id, qty);
    }, 800);
}

// --- 4. KIRIM KE SERVER (CORE) ---
async function sendQtyToServer(id, qty) {
    const spinner = document.getElementById(`spinner-${id}`);
    const input = document.getElementById(`qty-input-${id}`);
    
    // Simple UI Lock
    if(spinner) spinner.classList.remove('hidden');

    const formData = new FormData();
    formData.append('product_id', id);
    formData.append('ajax_action', 'update_qty');
    formData.append('qty', qty);

    try {
        const response = await fetch('cart.php', { method: 'POST', body: formData });
        const text = await response.text();
        let data = JSON.parse(text);

        if (data.status === 'success') {
            input.value = data.new_qty;
            input.setAttribute('data-old-value', data.new_qty);
            document.getElementById(`subtotal-text-${id}`).innerText = `Rp ${data.new_subtotal_formatted}`;
            
            const checkbox = document.querySelector(`.item-checkbox[value="${id}"]`);
            if(checkbox) checkbox.setAttribute('data-current-subtotal', data.new_subtotal);

            if (data.message) showToast('info', data.message);
            calculateTotal();
        } else {
            throw new Error(data.message);
        }
    } catch (error) {
        console.warn('Sync Fail, rollback:', error);
        input.value = input.getAttribute('data-old-value') || 1;
    } finally {
        if(spinner) spinner.classList.add('hidden');
        // Re-validate buttons state
        const currentVal = parseInt(input.value);
        const maxStock = parseInt(input.getAttribute('data-stock'));
        const btnMinus = document.querySelector(`.btn-minus-${id}`);
        const btnPlus = document.querySelector(`.btn-plus-${id}`);
        if(btnMinus) btnMinus.disabled = (currentVal <= 1);
        if(btnPlus) btnPlus.disabled = (currentVal >= maxStock);
    }
}

// --- 5. CALCULATE & UTILS ---
function calculateTotal() {
    let total = 0, count = 0;
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const checkoutBtn = document.getElementById('checkoutBtn');
    
    checkboxes.forEach(box => {
        if (box.checked) {
            total += parseFloat(box.getAttribute('data-current-subtotal') || 0);
            count++;
        }
    });

    document.getElementById('grand-total').innerText = formatRupiah(total);
    document.getElementById('selected-count').innerText = count + " Item";
    
    if(checkoutBtn) {
        const isEmpty = (count === 0);
        checkoutBtn.disabled = isEmpty;
        if(isEmpty) checkoutBtn.classList.add('opacity-50', 'cursor-not-allowed');
        else checkoutBtn.classList.remove('opacity-50', 'cursor-not-allowed');
    }
}

function showToast(icon, title) {
    const Toast = Swal.mixin({
        toast: true, position: 'top-end', showConfirmButton: false, timer: 3000,
        didOpen: (toast) => { toast.addEventListener('mouseenter', Swal.stopTimer); toast.addEventListener('mouseleave', Swal.resumeTimer); }
    });
    Toast.fire({ icon: icon, title: title });
}

function toggleSelectAll(master) {
    document.querySelectorAll('.item-checkbox').forEach(box => box.checked = master.checked);
    calculateTotal();
}

function confirmRemove(btn) {
    Swal.fire({
        title: 'Hapus?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya'
    }).then((res) => { if(res.isConfirmed) btn.closest('form').submit(); });
}

// --- 6. HANDLE CHECKOUT (INI YANG DIPERBAIKI) ---
function handleCheckout() {
    const isLoggedIn = <?php echo $isLoggedIn; ?>;
    const selectedIds = [];
    
    // 1. Ambil semua item yang dicentang
    document.querySelectorAll('.item-checkbox:checked').forEach(box => {
        selectedIds.push(box.value);
    });

    // 2. Validasi: Harus ada barang dipilih
    if (selectedIds.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Belum ada item',
            text: 'Silakan centang minimal satu barang untuk checkout.',
            confirmButtonColor: '#2563EB'
        });
        return;
    }

    // 3. Validasi: Harus Login
    if (!isLoggedIn) {
        Swal.fire({
            icon: 'info',
            title: 'Login Diperlukan',
            text: 'Silakan login terlebih dahulu untuk melanjutkan.',
            showCancelButton: true,
            confirmButtonText: 'Login',
            confirmButtonColor: '#2563EB'
        }).then((result) => {
            if (result.isConfirmed) {
                // Ganti URL login sesuai sistem Anda
                window.location.href = 'login.php?redirect=cart';
            }
        });
        return;
    }

    // 4. Proses Submit Form ke checkout.php
    const form = document.getElementById('checkoutForm');
    form.innerHTML = 'checkout.php'; // Bersihkan input lama jika ada

    // Masukkan ID produk yang dipilih ke dalam form hidden
    selectedIds.forEach(id => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'selected_products[]'; // Kirim array ke PHP
        input.value = id;
        form.appendChild(input);
    });

    // Animasi tombol
    const btn = document.getElementById('checkoutBtn');
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
    btn.disabled = true;

    // Submit form (akan lari ke action="checkout.php" method="POST")
    setTimeout(() => {
        form.submit();
    }, 500);
}
</script>

<?php require_once 'includes/footer.php'; ?>