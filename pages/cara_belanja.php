<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cara Belanja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-white">

    <nav class="bg-gray-900 text-white p-4">
        <div class="container mx-auto">
            <a href="../index.php" class="font-bold"><i class="fas fa-arrow-left mr-2"></i> Kembali</a>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-16">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-4">Cara Belanja Mudah</h1>
            <p class="text-gray-500 text-lg">Dapatkan gadget impian Anda hanya dalam 4 langkah sederhana.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
            <div class="hidden md:block absolute top-12 left-0 w-full h-1 bg-gray-200 -z-10"></div>

            <div class="bg-white p-6 rounded-xl shadow-lg text-center transform hover:-translate-y-2 transition duration-300 border border-gray-100">
                <div class="w-24 h-24 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6 border-4 border-white shadow-sm">
                    <i class="fas fa-search text-3xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">1. Cari Produk</h3>
                <p class="text-gray-500 text-sm">Cari barang elektronik favorit Anda melalui kolom pencarian atau kategori.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg text-center transform hover:-translate-y-2 transition duration-300 border border-gray-100">
                <div class="w-24 h-24 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-6 border-4 border-white shadow-sm">
                    <i class="fas fa-shopping-cart text-3xl text-purple-600"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">2. Masukkan Keranjang</h3>
                <p class="text-gray-500 text-sm">Klik tombol "Beli" dan cek kembali pesanan Anda di halaman checkout.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg text-center transform hover:-translate-y-2 transition duration-300 border border-gray-100">
                <div class="w-24 h-24 bg-pink-100 rounded-full flex items-center justify-center mx-auto mb-6 border-4 border-white shadow-sm">
                    <i class="fas fa-credit-card text-3xl text-pink-600"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">3. Lakukan Pembayaran</h3>
                <p class="text-gray-500 text-sm">Bayar melalui Transfer Bank atau E-Wallet dan upload bukti pembayaran.</p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-lg text-center transform hover:-translate-y-2 transition duration-300 border border-gray-100">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6 border-4 border-white shadow-sm">
                    <i class="fas fa-box-open text-3xl text-green-600"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">4. Terima Barang</h3>
                <p class="text-gray-500 text-sm">Duduk manis, kurir kami akan mengantarkan pesanan sampai ke depan pintu Anda.</p>
            </div>
        </div>

        <div class="mt-16 text-center">
            <a href="../index.php" class="bg-blue-600 text-white px-8 py-3 rounded-full font-bold hover:bg-blue-700 transition shadow-lg hover:shadow-xl">
                Mulai Belanja Sekarang <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</body>
</html>