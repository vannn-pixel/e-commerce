<?php 
require_once '../config/db.php';

// Cek Keamanan Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Update Status Pesanan
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$new_status, $order_id]);
    
    // Redirect agar tidak resubmit form
    header("Location: orders.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Manajemen Pesanan - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-7xl mx-auto bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-blue-900 text-white">
            <h1 class="text-2xl font-bold"><i class="fas fa-list-alt"></i> Daftar Semua Pesanan</h1>
            <a href="index.php" class="bg-blue-700 hover:bg-blue-600 px-4 py-2 rounded text-sm">Kembali ke Dashboard</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-4 border-b">ID Order</th>
                        <th class="p-4 border-b">Pelanggan</th>
                        <th class="p-4 border-b">Alamat</th>
                        <th class="p-4 border-b">Total</th>
                        <th class="p-4 border-b">Tanggal</th>
                        <th class="p-4 border-b">Status</th>
                        <th class="p-4 border-b text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Join table orders dan users
                    $sql = "SELECT o.*, u.name, u.email 
                            FROM orders o 
                            JOIN users u ON o.user_id = u.id 
                            ORDER BY o.created_at DESC";
                    $stmt = $pdo->query($sql);
                    
                    while ($row = $stmt->fetch()):
                        // Warna status badge
                        $badge_color = match($row['status']) {
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'completed' => 'bg-green-100 text-green-800',
                            'cancelled' => 'bg-red-100 text-red-800',
                            default => 'bg-gray-100'
                        };
                    ?>
                    <tr class="hover:bg-gray-50 border-b">
                        <td class="p-4 font-bold">#<?= $row['id'] ?></td>
                        <td class="p-4">
                            <div class="font-bold"><?= htmlspecialchars($row['name']) ?></div>
                            <div class="text-xs text-gray-500"><?= htmlspecialchars($row['email']) ?></div>
                        </td>
                        <td class="p-4 text-sm truncate max-w-xs" title="<?= htmlspecialchars($row['address']) ?>">
                            <?= htmlspecialchars(substr($row['address'], 0, 50)) ?>...
                        </td>
                        <td class="p-4 font-bold text-blue-600">Rp <?= number_format($row['total_price'], 0, ',', '.') ?></td>
                        <td class="p-4 text-sm"><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                        <td class="p-4">
                            <span class="px-2 py-1 rounded-full text-xs font-bold uppercase <?= $badge_color ?>">
                                <?= $row['status'] ?>
                            </span>
                        </td>
                        <td class="p-4 text-center">
                            <form method="POST" class="inline-block">
                                <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                <input type="hidden" name="update_status" value="1">
                                <select name="status" onchange="this.form.submit()" class="border text-sm rounded p-1 cursor-pointer hover:border-blue-500 focus:outline-none">
                                    <option value="pending" <?= $row['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="completed" <?= $row['status'] == 'completed' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="cancelled" <?= $row['status'] == 'cancelled' ? 'selected' : '' ?>>Batal</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>