<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat & Ketentuan - ElectroTech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 font-sans">

    <nav class="bg-gray-900 text-white p-4 sticky top-0 z-50 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <a href="../index.php" class="font-bold hover:text-blue-400 transition flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali ke Toko
            </a>
            <span class="text-sm text-gray-400">Terakhir diperbarui: <?= date('d M Y') ?></span>
        </div>
    </nav>

    <div class="bg-white border-b border-gray-200 py-12">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-2">Syarat & Ketentuan</h1>
            <p class="text-gray-500 max-w-2xl mx-auto">Harap membaca syarat dan ketentuan ini dengan saksama sebelum menggunakan layanan ElectroTech.</p>
        </div>
    </div>

    <div class="container mx-auto px-4 py-10">
        <div class="flex flex-col md:flex-row gap-10">
            
            <aside class="md:w-1/4">
                <div class="sticky top-24 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
                    <h3 class="font-bold text-gray-900 mb-4 uppercase text-sm tracking-wider">Daftar Isi</h3>
                    <ul class="space-y-3 text-sm">
                        <li><a href="#umum" class="flex items-center gap-2 text-gray-600 hover:text-blue-600 transition"><i class="fas fa-info-circle w-5"></i> Ketentuan Umum</a></li>
                        <li><a href="#produk" class="flex items-center gap-2 text-gray-600 hover:text-blue-600 transition"><i class="fas fa-box w-5"></i> Produk & Harga</a></li>
                        <li><a href="#pembayaran" class="flex items-center gap-2 text-gray-600 hover:text-blue-600 transition"><i class="fas fa-money-bill-wave w-5"></i> Pembayaran</a></li>
                        <li><a href="#pengiriman" class="flex items-center gap-2 text-gray-600 hover:text-blue-600 transition"><i class="fas fa-truck w-5"></i> Pengiriman</a></li>
                        <li><a href="#garansi" class="flex items-center gap-2 text-gray-600 hover:text-blue-600 transition"><i class="fas fa-shield-alt w-5"></i> Garansi & Retur</a></li>
                    </ul>
                </div>
            </aside>

            <main class="md:w-3/4 space-y-12">
                
                <section id="umum" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2 bg-blue-100 text-blue-600 rounded-lg"><i class="fas fa-info-circle"></i></div>
                        <h2 class="text-2xl font-bold text-gray-900">1. Ketentuan Umum</h2>
                    </div>
                    <p class="text-gray-600 leading-relaxed mb-4">
                        Dengan mengakses dan melakukan transaksi di ElectroTech, Anda dianggap telah membaca, memahami, dan menyetujui semua isi dalam Syarat & Ketentuan ini. Syarat & ketentuan ini dapat berubah sewaktu-waktu tanpa pemberitahuan sebelumnya.
                    </p>
                </section>

                <section id="produk" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2 bg-purple-100 text-purple-600 rounded-lg"><i class="fas fa-box"></i></div>
                        <h2 class="text-2xl font-bold text-gray-900">2. Informasi Produk & Harga</h2>
                    </div>
                    <ul class="list-disc list-inside text-gray-600 leading-relaxed space-y-2">
                        <li>Semua produk yang dijual adalah <strong>100% Original</strong> dan baru (BNIB), kecuali dinyatakan lain.</li>
                        <li>Harga yang tertera dapat berubah sewaktu-waktu mengikuti kebijakan pasar dan nilai tukar mata uang.</li>
                        <li>Warna produk pada layar mungkin sedikit berbeda dengan aslinya dikarenakan pencahayaan foto.</li>
                    </ul>
                </section>

                <section id="pembayaran" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2 bg-green-100 text-green-600 rounded-lg"><i class="fas fa-money-bill-wave"></i></div>
                        <h2 class="text-2xl font-bold text-gray-900">3. Pembayaran</h2>
                    </div>
                    <p class="text-gray-600 leading-relaxed">
                        Kami menerima pembayaran melalui Transfer Bank (BCA, Mandiri, BNI) dan E-Wallet. Pesanan akan diproses setelah pembayaran dikonfirmasi valid. Batas waktu pembayaran adalah 1x24 jam setelah pesanan dibuat.
                    </p>
                </section>

                <section id="pengiriman" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2 bg-orange-100 text-orange-600 rounded-lg"><i class="fas fa-truck"></i></div>
                        <h2 class="text-2xl font-bold text-gray-900">4. Pengiriman</h2>
                    </div>
                    <p class="text-gray-600 leading-relaxed">
                        Pengiriman dilakukan menggunakan jasa logistik pihak ketiga (JNE, J&T, SiCepat). Risiko kerusakan atau kehilangan selama pengiriman adalah tanggung jawab pihak ekspedisi, namun kami akan membantu proses klaim asuransi jika Anda memilih opsi asuransi pengiriman.
                    </p>
                </section>

                <section id="garansi" class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="p-2 bg-red-100 text-red-600 rounded-lg"><i class="fas fa-shield-alt"></i></div>
                        <h2 class="text-2xl font-bold text-gray-900">5. Kebijakan Garansi & Retur</h2>
                    </div>
                    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mb-4">
                        <p class="text-yellow-700 text-sm font-bold">Penting: Wajib menyertakan Video Unboxing untuk klaim retur.</p>
                    </div>
                    <ul class="list-disc list-inside text-gray-600 leading-relaxed space-y-2">
                        <li>Garansi Resmi berlaku sesuai ketentuan masing-masing brand (Asus, Samsung, Apple, dll).</li>
                        <li>Garansi Toko 7 hari ganti baru jika terdapat cacat pabrik.</li>
                        <li>Garansi tidak berlaku jika kerusakan disebabkan oleh kesalahan pengguna (jatuh, terkena air, modifikasi software/rooting).</li>
                    </ul>
                </section>

            </main>
        </div>
    </div>

    <footer class="bg-gray-900 text-white py-6 text-center mt-12">
        <p>&copy; <?= date('Y') ?> ElectroTech. All rights reserved.</p>
    </footer>

</body>
</html>