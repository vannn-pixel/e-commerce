<?php
// file: cancel_order.php
session_start();
require_once 'includes/db_connect.php'; // Sesuaikan dengan koneksi DB Anda

header('Content-Type: application/json');

// 1. Cek Login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

// 2. Ambil Data
$data = json_decode(file_get_contents('php://input'), true);
$order_id = $data['order_id'] ?? null;
$user_id = $_SESSION['user_id'];

if (!$order_id) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Order ID']);
    exit;
}

// 3. Eksekusi Pembatalan (Hanya jika status masih pending)
try {
    // Cek dulu apakah order milik user dan statusnya pending
    $stmt = $pdo->prepare("SELECT status FROM orders WHERE id = ? AND user_id = ?");
    $stmt->execute([$order_id, $user_id]);
    $order = $stmt->fetch();

    if (!$order) {
        echo json_encode(['status' => 'error', 'message' => 'Pesanan tidak ditemukan']);
        exit;
    }

    if ($order['status'] !== 'pending') {
        echo json_encode(['status' => 'error', 'message' => 'Pesanan tidak dapat dibatalkan karena sudah diproses/selesai']);
        exit;
    }

    // Update status ke cancelled
    $update = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ?");
    $update->execute([$order_id]);

    echo json_encode(['status' => 'success', 'message' => 'Pesanan berhasil dibatalkan']);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>