<?php
/*
|--------------------------------------------------------------------------
| DATABASE CONFIGURATION & GLOBAL SETTINGS
|--------------------------------------------------------------------------
*/

// 1. Mulai Session (Cek dulu biar tidak double start)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Atur Zona Waktu (PENTING: Agar timer & tanggal pesanan sinkron WIB)
date_default_timezone_set('Asia/Jakarta');

// 3. Kredensial Database (Default XAMPP)
$host = 'localhost';
$db   = 'electrotech'; // Pastikan nama database di phpMyAdmin sama dengan ini
$user = 'root';
$pass = '';            // Password default XAMPP biasanya kosong
$charset = 'utf8mb4';

// 4. Data Source Name (DSN)
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// 5. Opsi PDO (Untuk performa & keamanan)
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Error mode try-catch
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,      // Hasil query jadi array asosiatif
    PDO::ATTR_EMULATE_PREPARES   => false,                 // Mencegah SQL Injection level dasar
];

// 6. Eksekusi Koneksi
try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Tampilan Error yang Lebih Manusiawi (Jika koneksi gagal)
    die("
        <div style='font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, Helvetica, Arial, sans-serif; 
                    height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; 
                    background-color: #f8f9fa; text-align: center; padding: 20px;'>
            
            <div style='background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); max-width: 500px;'>
                <h1 style='color: #e11d48; margin-bottom: 10px; font-size: 24px;'>Koneksi Database Gagal</h1>
                <p style='color: #4b5563; margin-bottom: 20px; line-height: 1.6;'>
                    Sistem tidak dapat terhubung ke database <strong>'$db'</strong>.<br>
                    Pastikan XAMPP (MySQL) sudah menyala.
                </p>
                <div style='background: #f1f5f9; padding: 15px; border-radius: 8px; font-family: monospace; font-size: 12px; color: #64748b; word-break: break-all;'>
                    Error: " . $e->getMessage() . "
                </div>
            </div>
        </div>
    ");
}
?>