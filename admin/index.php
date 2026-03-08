<?php 
require_once '../config/db.php';

// Cek Admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}

// Handle Tambah Produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $image = $_POST['image']; // Bisa diganti logic upload file
    
    $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $desc, $price, $image]);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-blue-900">Dashboard Admin</h1>
            <a href="../logout.php" class="bg-red-500 text-white px-4 py-2 rounded">Logout</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-bold mb-4">Tambah Produk Baru</h2>
                <form method="POST">
                    <input type="hidden" name="add_product" value="1">
                    <div class="mb-3"><input type="text" name="name" placeholder="Nama Produk" class="w-full border p-2 rounded" required></div>
                    <div class="mb-3"><textarea name="description" placeholder="Deskripsi" class="w-full border p-2 rounded"></textarea></div>
                    <div class="mb-3"><input type="number" name="price" placeholder="Harga" class="w-full border p-2 rounded" required></div>
                    <div class="mb-3"><input type="text" name="image" placeholder="URL Gambar (https://...)" class="w-full border p-2 rounded"></div>
                    <button class="bg-blue-600 text-white px-4 py-2 rounded w-full">Simpan Produk</button>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h2 class="text-xl font-bold mb-4">Pesanan Masuk</h2>
                <div class="overflow-auto h-64">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-left">
                            <tr><th>ID</th><th>User</th><th>Total</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $orders = $pdo->query("SELECT o.*, u.name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
                            while($o = $orders->fetch()):
                            ?>
                            <tr class="border-b">
                                <td class="py-2">#<?= $o['id'] ?></td>
                                <td><?= htmlspecialchars($o['name']) ?></td>
                                <td>Rp <?= number_format($o['total_price']) ?></td>
                                <td><span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs"><?= $o['status'] ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>