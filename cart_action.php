<?php
session_start();
// require_once 'includes/db.php'; // Aktifkan jika butuh koneksi DB untuk validasi harga/stok

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data yang dikirim dari Javascript
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $action = $_POST['action'];

    if ($product_id > 0 && $quantity > 0) {
        
        // --- LOGIKA SIMPAN KE SESSION ---
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // Jika barang sudah ada, tambahkan jumlahnya. Jika belum, buat baru.
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        // --------------------------------

        // Respon sukses kembali ke Javascript
        echo json_encode([
            'status' => 'success', 
            'message' => 'Produk berhasil diproses'
        ]);
        exit;
    }
}

echo json_encode(['status' => 'error', 'message' => 'Gagal memproses permintaan']);
?>