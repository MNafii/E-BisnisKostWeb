<?php
include_once 'config/config.php';
include_once 'model/KostModel.php';

$database = new Database();
$db = $database->getConnection();
$kostModel = new KostModel($db);

// Ambil ID dari parameter URL
$id = $_GET['id'] ?? 1;
$kost = $kostModel->getKostById($id);

if (!$kost) {
    header("Location: index.php");
    exit;
}

$diskon = $kostModel->hitungDiskon($kost['harga_normal'], $kost['harga_promo']);

// Handle galeri
$galeri = [];
if (!empty($kost['galeri'])) {
    $galeri = json_decode($kost['galeri'], true);
}
// Jika tidak ada galeri, gunakan default
if (empty($galeri)) {
    for ($i = 0; $i < 6; $i++) {
        $galeri[] = 'kost-' . rand(101, 110) . '.jpg';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($kost['nama_kost']); ?> - KostMalangHub</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        .facility-icon {
            background-color: #f0fdf4;
            color: #28A745;
        }

        .gallery-thumbnail:hover {
            border: 2px solid #28A745;
        }
    </style>
</head>

<body class="font-poppins bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <i data-feather="home" class="text-green-600"></i>
                <span class="text-xl font-bold text-green-600">MalangKostData</span>
            </div>
            <div class="hidden md:flex space-x-6">
                <a href="index.php" class="text-gray-700 hover:text-green-600 font-medium">Beranda</a>
                <a href="tentang.html" class="text-gray-700 hover:text-green-600 font-medium">Tentang</a>
            </div>
            <button class="md:hidden">
                <i data-feather="menu"></i>
            </button>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <!-- Back Button -->
        <a href="index.php" class="inline-flex items-center text-green-600 hover:text-green-700 mb-6">
            <i data-feather="arrow-left" class="w-5 h-5 mr-1"></i> Kembali ke hasil pencarian
        </a>

        <!-- Kost Header -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden mb-8">
            <div class="relative">
                <!-- PERBAIKAN: Gunakan gambar utama dari database -->
                <img src="uploads/<?php echo htmlspecialchars($kost['gambar_utama'] ?? 'kost-' . rand(101, 110) . '.jpg'); ?>"
                    alt="<?php echo htmlspecialchars($kost['nama_kost']); ?>"
                    class="w-full h-64 md:h-80 object-cover"
                    onerror="this.src='http://static.photos/house/1200x630/<?php echo rand(101, 110); ?>'">
                <?php if ($diskon > 0): ?>
                    <div class="absolute top-4 left-4 bg-red-500 text-white text-sm px-3 py-1 rounded-full">
                        Promo <?php echo $diskon; ?>%
                    </div>
                <?php endif; ?>
            </div>

            <div class="p-6 md:p-8">
                <div class="flex flex-col md:flex-row md:items-start md:justify-between">
                    <div class="mb-4 md:mb-0">
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-800 mb-2"><?php echo htmlspecialchars($kost['nama_kost']); ?></h1>
                        <div class="flex items-center text-gray-600 mb-4">
                            <i data-feather="map-pin" class="w-5 h-5 mr-1"></i>
                            <span><?php echo htmlspecialchars($kost['alamat']); ?></span>
                        </div>
                        <span class="bg-green-100 text-green-800 text-sm px-3 py-1 rounded-full">
                            <?php echo htmlspecialchars($kost['tipe_kost']); ?>
                        </span>
                    </div>

                    <div class="bg-gray-100 p-4 rounded-lg">
                        <div class="flex items-center mb-2">
                            <?php if ($diskon > 0): ?>
                                <span class="text-red-500 text-lg line-through mr-2">
                                    <?php echo $kostModel->formatRupiah($kost['harga_normal']); ?>
                                </span>
                            <?php endif; ?>
                            <span class="font-bold text-2xl"><?php echo $kostModel->formatRupiah($kost['harga_promo']); ?></span>
                        </div>
                        <span class="text-gray-500 block mb-4">/bulan (promo hingga <?php echo date('d F Y', strtotime($kost['promo_berlaku_hingga'])); ?>)</span>
                        <a href="https://wa.me/<?php echo preg_replace("/[^0-9]/", "", $kost['telepon']); ?>"
                            target="_blank"
                            class="block w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-medium text-center">
                            Hubungi Pemilik
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gallery & Main Info -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Gallery -->
            <div class="lg:col-span-2">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Galeri Foto</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-4">
                    <?php foreach ($galeri as $index => $gambar): ?>
                        <div class="aspect-w-16 aspect-h-9">
                            <!-- PERBAIKAN: Gunakan gambar galeri dari database -->
                            <img src="uploads/<?php echo htmlspecialchars($gambar); ?>"
                                alt="Foto <?php echo $index + 1; ?>"
                                class="w-full h-full object-cover rounded-lg gallery-thumbnail cursor-pointer"
                                onerror="this.src='http://static.photos/house/640x360/<?php echo rand(101, 110); ?>'">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Quick Facts -->
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Cepat</h2>
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="space-y-4">
                        <div class="flex items-center">
                            <div class="bg-green-100 p-2 rounded-full mr-3">
                                <i data-feather="home" class="text-green-600 w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-500">Tipe Kost</h4>
                                <p><?php echo htmlspecialchars($kost['tipe_kost']); ?></p>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <div class="bg-green-100 p-2 rounded-full mr-3">
                                <i data-feather="dollar-sign" class="text-green-600 w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-500">Harga</h4>
                                <p><?php echo $kostModel->formatRupiah($kost['harga_promo']); ?>/bulan (Normal <?php echo $kostModel->formatRupiah($kost['harga_normal']); ?>)</p>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <div class="bg-green-100 p-2 rounded-full mr-3">
                                <i data-feather="check-circle" class="text-green-600 w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-500">Kamar Tersedia</h4>
                                <p><?php echo $kost['kamar_tersedia']; ?> dari <?php echo $kost['total_kamar']; ?> kamar</p>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <div class="bg-green-100 p-2 rounded-full mr-3">
                                <i data-feather="clock" class="text-green-600 w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-500">Durasi Sewa</h4>
                                <p><?php echo htmlspecialchars($kost['durasi_sewa']); ?></p>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <div class="bg-green-100 p-2 rounded-full mr-3">
                                <i data-feather="users" class="text-green-600 w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-500">Kapasitas</h4>
                                <p><?php echo htmlspecialchars($kost['kapasitas']); ?> Orang/Kamar</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="font-bold text-gray-800 mb-3">Fasilitas Kamar</h4>
                        <div class="flex flex-wrap gap-2">
                            <?php
                            $fasilitas_kamar = explode(',', $kost['fasilitas_kamar']);
                            foreach ($fasilitas_kamar as $fasilitas):
                                $icon = 'wifi';
                                $fasilitas_lower = strtolower(trim($fasilitas));
                                if (strpos($fasilitas_lower, 'tv') !== false) $icon = 'tv';
                                elseif (strpos($fasilitas_lower, 'mandi') !== false) $icon = 'droplet';
                                elseif (strpos($fasilitas_lower, 'lemari') !== false) $icon = 'lock';
                                elseif (strpos($fasilitas_lower, 'ac') !== false) $icon = 'wind';
                                elseif (strpos($fasilitas_lower, 'kasur') !== false) $icon = 'bed';
                                elseif (strpos($fasilitas_lower, 'kunci') !== false) $icon = 'key';
                            ?>
                                <span class="facility-icon text-sm px-3 py-1 rounded-full flex items-center">
                                    <i data-feather="<?php echo $icon; ?>" class="w-4 h-4 mr-1"></i>
                                    <?php echo htmlspecialchars(trim($fasilitas)); ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description & Features -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
            <!-- Main Description -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Deskripsi Kost</h2>
                    <div class="text-gray-700 whitespace-pre-line">
                        <?php echo htmlspecialchars($kost['deskripsi']); ?>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Fasilitas Bersama</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <?php
                        $fasilitas_bersama = explode(',', $kost['fasilitas_bersama']);
                        foreach ($fasilitas_bersama as $fasilitas):
                        ?>
                            <div class="flex items-center">
                                <i data-feather="check" class="text-green-600 w-5 h-5 mr-2"></i>
                                <span><?php echo htmlspecialchars(trim($fasilitas)); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Rules & Contact -->
            <div>
                <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Peraturan Kost</h2>
                    <div class="space-y-3">
                        <?php
                        $peraturan = explode("\n", $kost['peraturan_kost']);
                        foreach ($peraturan as $aturan):
                            if (trim($aturan)):
                        ?>
                                <div class="flex items-start">
                                    <i data-feather="alert-circle" class="text-red-500 w-5 h-5 mt-0.5 mr-2"></i>
                                    <span><?php echo htmlspecialchars(trim($aturan)); ?></span>
                                </div>
                        <?php
                            endif;
                        endforeach;
                        ?>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Hubungi Pemilik</h2>
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-3">
                            <i data-feather="user" class="text-green-600 w-6 h-6"></i>
                        </div>
                        <div>
                            <h4 class="font-medium"><?php echo htmlspecialchars($kost['nama_pemilik']); ?></h4>
                            <p class="text-gray-600 text-sm">Pemilik sejak 2015</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center">
                            <i data-feather="phone" class="text-gray-500 w-5 h-5 mr-2"></i>
                            <span><?php echo htmlspecialchars($kost['telepon']); ?></span>
                        </div>
                        <div class="flex items-center">
                            <i data-feather="mail" class="text-gray-500 w-5 h-5 mr-2"></i>
                            <span><?php echo htmlspecialchars($kost['email']); ?></span>
                        </div>
                        <div class="flex items-center">
                            <i data-feather="clock" class="text-gray-500 w-5 h-5 mr-2"></i>
                            <span><?php echo htmlspecialchars($kost['jam_respon']); ?></span>
                        </div>
                    </div>

                    <a href="https://wa.me/<?php echo preg_replace("/[^0-9]/", "", $kost['telepon']); ?>"
                        target="_blank"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-medium mt-6 flex items-center justify-center">
                        <i data-feather="message-circle" class="w-5 h-5 mr-1"></i> Chat via WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-gray-300 py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i data-feather="home" class="text-green-500"></i>
                        <span class="text-xl font-bold text-white">MalangKostData</span>
                    </div>
                    <p class="mb-4">Sistem pendataan kost digital untuk Kota Malang yang menyediakan informasi lengkap dan akurat tentang kualitas dan aksesibilitas kost.</p>
                    <div class="flex space-x-4">
                        <a href="#"><i data-feather="facebook" class="hover:text-white"></i></a>
                        <a href="#"><i data-feather="twitter" class="hover:text-white"></i></a>
                        <a href="#"><i data-feather="instagram" class="hover:text-white"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-4">Navigasi</h4>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="hover:text-white">Beranda</a></li>
                        <li><a href="tentang.html" class="hover:text-white">Tentang Sistem</a></li>
                        <li><a href="admin/login.php" class="hover:text-white">Admin Panel</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-white mb-4">Kontak</h4>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <i data-feather="mail" class="w-4 h-4 mr-2"></i>
                            <a href="#" class="hover:text-white">info@malangkostdata.com</a>
                        </li>
                        <li class="flex items-center">
                            <i data-feather="phone" class="w-4 h-4 mr-2"></i>
                            <span>+62 812 3456 7890</span>
                        </li>
                        <li class="flex items-center">
                            <i data-feather="map-pin" class="w-4 h-4 mr-2"></i>
                            <span>Universitas Brawijaya, Malang</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-sm">
                <p>© 2023 MalangKostData. Data Pendataan Kost Kota Malang.</p>
            </div>
        </div>
    </footer>

    <script>
        feather.replace();
    </script>
</body>

</html>