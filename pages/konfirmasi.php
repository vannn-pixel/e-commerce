<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">

    <nav class="bg-gray-900 text-white p-4 shadow-md">
        <div class="container mx-auto">
            <a href="../index.php" class="text-lg font-bold hover:text-blue-400 transition"><i class="fas fa-chevron-left mr-2"></i> Kembali</a>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-10 flex justify-center">
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden w-full max-w-4xl flex flex-col md:flex-row">
            
            <div class="bg-blue-600 p-8 md:w-1/3 text-white flex flex-col justify-between">
                <div>
                    <h2 class="text-3xl font-bold mb-4">Konfirmasi Pembayaran</h2>
                    <p class="text-blue-100 mb-6">Terima kasih telah berbelanja! Silakan upload bukti transfer Anda agar pesanan segera kami proses.</p>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-university text-2xl"></i>
                            <div>
                                <p class="text-xs text-blue-200">BCA</p>
                                <p class="font-bold">123 456 7890</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <i class="fas fa-wallet text-2xl"></i>
                            <div>
                                <p class="text-xs text-blue-200">Mandiri</p>
                                <p class="font-bold">987 654 3210</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-8 opacity-50">
                    <i class="fas fa-shield-alt text-6xl"></i>
                </div>
            </div>

            <div class="p-8 md:w-2/3">
                <form action="#" class="space-y-5">
                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Order ID / No. Pesanan</label>
                        <input type="text" class="w-full border border-gray-300 rounded p-3 focus:border-blue-500 focus:outline-none" placeholder="Contoh: ORD-XXXX">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Nama Pengirim</label>
                            <input type="text" class="w-full border border-gray-300 rounded p-3 focus:border-blue-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold mb-2">Jumlah Transfer</label>
                            <input type="number" class="w-full border border-gray-300 rounded p-3 focus:border-blue-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-bold mb-2">Upload Bukti Transfer</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:bg-gray-50 transition cursor-pointer">
                            <i class="fas fa-cloud-upload-alt text-3xl text-gray-400 mb-2"></i>
                            <p class="text-gray-500 text-sm">Klik untuk upload atau drag file ke sini</p>
                            <input type="file" class="hidden">
                        </div>
                    </div>

                    <button type="button" onclick="alert('Terima kasih! Bukti pembayaran berhasil dikirim.')" class="w-full bg-gray-900 text-white font-bold py-3 rounded hover:bg-blue-700 transition duration-300">
                        Kirim Konfirmasi
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>