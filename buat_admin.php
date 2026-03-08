<?php
require_once 'config/db.php';

$name = "Admin Darurat";
$email = "admin_baru@electrotech.com";
$password = "123456"; // Password sederhana
$role = "admin";

// Hash password baru
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    // Hapus user dengan email ini jika ada (biar tidak duplikat)
    $stmt = $pdo->prepare("DELETE FROM users WHERE email = ?");
    $stmt->execute([$email]);

    // Insert Admin Baru
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $hashed_password, $role]);

    echo "<h1>Sukses!</h1>";
    echo "Akun Admin berhasil dibuat.<br>";
    echo "Email: <b>$email</b><br>";
    echo "Password: <b>$password</b><br>";
    echo "<br><a href='login.php'>Login Sekarang</a>";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>