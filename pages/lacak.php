<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Live Tracking - ElectroTech</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    
    <style>
        /* Animasi Pulse untuk Marker Peta */
        .pulse-icon {
            background-color: #2563eb;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            box-shadow: 0 0 0 0 rgba(37, 99, 235, 1);
            animation: pulse-blue 2s infinite;
        }
        @keyframes pulse-blue {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(37, 99, 235, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(37, 99, 235, 0); }
        }
        #map { height: 400px; width: 100%; border-radius: 1rem; z-index: 0; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="container mx-auto px-4 h-16 flex items-center justify-between">
            <a href="../index.php" class="text-gray-600 hover:text-blue-600 font-bold flex items-center gap-2">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <span class="font-bold text-gray-800">Lacak Pesanan</span>
            <div class="w-20"></div> </div>
    </nav>

    <div class="container mx-auto px-4 py-8">

        <?php if (!isset($_GET['order_id'])): ?>
        <div class="max-w-xl mx-auto mt-10 bg-white p-8 rounded-2xl shadow-xl text-center">
            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-search-location text-4xl text-blue-600"></i>
            </div>
            <h1 class="text-2xl font-bold mb-2">Cek Status Pengiriman</h1>
            <p class="text-gray-500 mb-6">Masukkan Nomor Resi atau Order ID Anda</p>
            <form method="GET" class="relative">
                <input type="text" name="order_id" placeholder="Contoh: INV/2023/XI/001" class="w-full pl-6 pr-32 py-4 border rounded-full focus:ring-2 focus:ring-blue-500 outline-none shadow-sm" required>
                <button type="submit" class="absolute right-2 top-2 bottom-2 bg-gray-900 text-white px-6 rounded-full font-bold hover:bg-blue-700 transition">
                    Lacak
                </button>
            </form>
        </div>
        <?php else: ?>

        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div>
                <div class="flex items-center gap-3 mb-1">
                    <h1 class="text-3xl font-bold text-gray-900">#<?= htmlspecialchars($_GET['order_id']) ?></h1>
                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">Sedang Diantar</span>
                </div>
                <p class="text-gray-500">Estimasi Tiba: <span class="text-green-600 font-bold">Hari ini, 14:00 - 16:00 WIB</span></p>
            </div>
            <a href="lacak.php" class="text-blue-600 text-sm font-bold hover:underline">Cek Resi Lain</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-6">
                
                <div class="bg-white p-2 rounded-2xl shadow-lg border border-gray-100 relative overflow-hidden group">
                    <div id="map"></div>
                    
                    <div class="absolute bottom-4 left-4 right-4 bg-white/90 backdrop-blur-md p-4 rounded-xl shadow-lg border border-white/50 z-[400] flex justify-between items-center">
                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-sm font-bold text-gray-700">Live Tracking</span>
                        </div>
                        <span class="text-xs text-gray-500">Update: 1 menit lalu</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex flex-col sm:flex-row items-center gap-6">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1633332755192-727a05c4013d?w=200&auto=format&fit=crop&q=60" alt="Kurir" class="w-20 h-20 rounded-full object-cover border-4 border-gray-100 shadow-md">
                        <div class="absolute bottom-0 right-0 bg-blue-600 text-white text-xs px-2 py-0.5 rounded-full border-2 border-white">4.9 ★</div>
                    </div>
                    <div class="text-center sm:text-left flex-1">
                        <p class="text-gray-500 text-sm mb-1">Kurir Anda</p>
                        <h3 class="text-xl font-bold text-gray-900">Budi Santoso</h3>
                        <p class="text-sm text-gray-500">Honda Vario • B 1234 XYZ</p>
                    </div>
                    <div class="flex gap-3 w-full sm:w-auto">
                        <button class="flex-1 sm:flex-none py-2 px-4 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition font-bold text-sm flex items-center justify-center gap-2">
                            <i class="fab fa-whatsapp text-lg"></i> Chat
                        </button>
                        <button class="flex-1 sm:flex-none py-2 px-4 bg-blue-100 text-blue-700 rounded-lg hover:bg-blue-200 transition font-bold text-sm flex items-center justify-center gap-2">
                            <i class="fas fa-phone-alt"></i> Telepon
                        </button>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-2xl shadow-lg border border-gray-100 h-full">
                    <h3 class="font-bold text-lg mb-6 border-b pb-4">Riwayat Perjalanan</h3>
                    
                    <div class="relative border-l-2 border-gray-200 ml-3 space-y-8 pb-4">
                        
                        <div class="relative pl-8">
                            <div class="absolute -left-[9px] top-0 bg-blue-600 h-5 w-5 rounded-full border-4 border-white shadow-md"></div>
                            <p class="text-xs text-gray-400 font-mono mb-1">Hari ini, 09:30 WIB</p>
                            <h4 class="font-bold text-gray-800">Sedang Diantar Kurir</h4>
                            <p class="text-sm text-gray-500 mt-1">Kurir sedang menuju lokasi Anda di Jl. Teknologi No. 88.</p>
                        </div>

                        <div class="relative pl-8 opacity-70">
                            <div class="absolute -left-[9px] top-0 bg-gray-300 h-5 w-5 rounded-full border-4 border-white"></div>
                            <p class="text-xs text-gray-400 font-mono mb-1">08:15 WIB</p>
                            <h4 class="font-bold text-gray-700">Paket Keluar Hub Bandung</h4>
                            <p class="text-sm text-gray-500 mt-1">Paket sedang dibawa kurir.</p>
                        </div>

                        <div class="relative pl-8 opacity-50">
                            <div class="absolute -left-[9px] top-0 bg-gray-300 h-5 w-5 rounded-full border-4 border-white"></div>
                            <p class="text-xs text-gray-400 font-mono mb-1">Kemarin, 23:00 WIB</p>
                            <h4 class="font-bold text-gray-700">Tiba di Sortation Center</h4>
                            <p class="text-sm text-gray-500 mt-1">Paket telah sampai di fasilitas penyortiran.</p>
                        </div>

                        <div class="relative pl-8 opacity-40">
                            <div class="absolute -left-[9px] top-0 bg-gray-300 h-5 w-5 rounded-full border-4 border-white"></div>
                            <p class="text-xs text-gray-400 font-mono mb-1">Kemarin, 14:00 WIB</p>
                            <h4 class="font-bold text-gray-700">Penjual Mengirim Paket</h4>
                            <p class="text-sm text-gray-500 mt-1">Paket telah diserahkan ke pihak ekspedisi.</p>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-xl mt-6">
                        <p class="text-xs text-gray-500 uppercase font-bold tracking-wider mb-2">Alamat Penerima</p>
                        <div class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt text-red-500 mt-1"></i>
                            <div>
                                <p class="font-bold text-sm text-gray-800">Ahmad Zulfikar</p>
                                <p class="text-xs text-gray-500 leading-relaxed">Jl. Teknologi No. 88, Coblong, Dago, Bandung, Jawa Barat, 40135</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        // Inisialisasi Peta (Hanya jalan jika elemen map ada)
        if (document.getElementById('map')) {
            // Koordinat (Contoh: Bandung)
            const kurirCoords = [-6.89148, 107.610659]; // Dago
            const tujuanCoords = [-6.914744, 107.609810]; // Alun alun

            // Buat Map
            var map = L.map('map').setView([-6.903, 107.610], 13);

            // Tambahkan Tile Layer (Tampilan Peta dari OpenStreetMap)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            // Icon Custom untuk Kurir (Motor)
            var courierIcon = L.divIcon({
                className: 'custom-div-icon',
                html: "<div style='background-color:#fff; border-radius:50%; padding:5px; box-shadow:0 2px 5px rgba(0,0,0,0.3);'><i class='fas fa-motorcycle text-blue-600 text-xl'></i></div>",
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });

            // Icon Custom untuk Rumah (Tujuan)
            var homeIcon = L.divIcon({
                className: 'custom-div-icon',
                html: "<div style='background-color:#fff; border-radius:50%; padding:5px; box-shadow:0 2px 5px rgba(0,0,0,0.3);'><i class='fas fa-home text-red-600 text-xl'></i></div>",
                iconSize: [30, 30],
                iconAnchor: [15, 15]
            });

            // Tambahkan Marker Kurir
            var markerKurir = L.marker(kurirCoords, {icon: courierIcon}).addTo(map)
                .bindPopup("<b>Posisi Kurir</b><br>Sedang bergerak...");

            // Tambahkan Marker Tujuan
            var markerTujuan = L.marker(tujuanCoords, {icon: homeIcon}).addTo(map)
                .bindPopup("<b>Lokasi Anda</b><br>Jl. Teknologi No. 88");

            // Buat Garis Rute (Polyline)
            var latlngs = [
                kurirCoords,
                [-6.900, 107.612], // Titik tengah imajiner agar garis belok
                tujuanCoords
            ];
            var polyline = L.polyline(latlngs, {color: 'blue', weight: 4, opacity: 0.7, dashArray: '10, 10'}).addTo(map);

            // Fit map agar semua marker terlihat
            map.fitBounds(polyline.getBounds(), {padding: [50, 50]});
        }
    </script>
</body>
</html>