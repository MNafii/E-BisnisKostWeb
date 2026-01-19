<?php
include_once 'config/config.php';
include_once 'model/KostModel.php';

$database = new Database();
$db = $database->getConnection();
$kostModel = new KostModel($db);

// Handle search parameters
$keyword = $_GET['keyword'] ?? '';
$tipe_kost = $_GET['tipe_kost'] ?? '';
$harga_min = $_GET['harga_min'] ?? 0;
$harga_max = $_GET['harga_max'] ?? 10000000;

// Get all kost data dengan filter
if (!empty($keyword) || !empty($tipe_kost) || $harga_min > 0 || $harga_max < 10000000) {
    $allKost = $kostModel->searchKost($keyword, $tipe_kost, $harga_min, $harga_max);
} else {
    $allKost = $kostModel->getAllKost();
}

// Get semua tipe kost untuk filter
$allTipeKost = $kostModel->getAllTipeKost();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KostMalangHub - Pendataan Kost Digital</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
    <style>
        .kost-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .facility-icon {
            background-color: #f0fdf4;
            color: #28A745;
        }

        .search-results-info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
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
            <div class="hidden md:flex space-x-6 items-center">
                <a href="index.php" class="text-gray-700 hover:text-green-600 font-medium">Beranda</a>
                <a href="tentang.html" class="text-gray-700 hover:text-green-600 font-medium">Tentang</a>
            </div>
            <button class="md:hidden" id="mobileMenuButton">
                <i data-feather="menu"></i>
            </button>
        </div>
    </nav>

    <!-- Hero Search -->
    <div class="bg-green-600 py-12 px-4">
        <div class="container mx-auto max-w-4xl">
            <h1 class="text-2xl md:text-3xl font-bold text-white text-center mb-6">Sistem Pendataan Kost Digital Kota Malang</h1>

            <div class="bg-white rounded-lg shadow-lg p-2">
                <form method="GET" action="" id="searchForm">
                    <div class="flex flex-col md:flex-row">
                        <div class="flex-grow relative">
                            <i data-feather="search" class="absolute left-3 top-3 text-gray-400"></i>
                            <input type="text" name="keyword" placeholder="Masukkan nama lokasi/area/alamat/fasilitas"
                                class="w-full pl-10 pr-4 py-3 focus:outline-none text-gray-700 rounded-lg"
                                value="<?php echo htmlspecialchars($keyword); ?>">
                        </div>
                        <button type="submit"
                            class="mt-2 md:mt-0 md:ml-2 bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-3 rounded-lg">
                            Cari Kost
                        </button>
                    </div>

                    <!-- Advanced Filters -->
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-3 gap-4" id="advancedFilters">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Kost</label>
                            <select name="tipe_kost" class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                                <option value="">Semua Tipe</option>
                                <?php foreach ($allTipeKost as $tipe): ?>
                                    <option value="<?php echo htmlspecialchars($tipe); ?>"
                                        <?php echo $tipe_kost == $tipe ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($tipe); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Minimal</label>
                            <input type="number" name="harga_min" placeholder="Harga minimal"
                                class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600"
                                value="<?php echo $harga_min; ?>">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Harga Maksimal</label>
                            <input type="number" name="harga_max" placeholder="Harga maksimal"
                                class="w-full p-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600"
                                value="<?php echo $harga_max == 10000000 ? '' : $harga_max; ?>">
                        </div>
                    </div>

                    <div class="mt-3 flex justify-between items-center">
                        <button type="button" id="toggleFilters" class="text-green-600 hover:text-green-700 text-sm flex items-center">
                            <i data-feather="filter" class="w-4 h-4 mr-1"></i>
                            <span id="filterText">Tampilkan Filter Lanjutan</span>
                        </button>

                        <?php if (!empty($keyword) || !empty($tipe_kost) || $harga_min > 0 || $harga_max < 10000000): ?>
                            <a href="index.php" class="text-red-600 hover:text-red-700 text-sm flex items-center">
                                <i data-feather="x" class="w-4 h-4 mr-1"></i>
                                Hapus Filter
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        <!-- Search Results Info -->
        <?php if (!empty($keyword) || !empty($tipe_kost) || $harga_min > 0 || $harga_max < 10000000): ?>
            <div class="search-results-info mb-6">
                <h3 class="font-bold text-gray-800 mb-2">Hasil Pencarian:</h3>
                <div class="flex flex-wrap gap-2">
                    <?php if (!empty($keyword)): ?>
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">Kata kunci: "<?php echo htmlspecialchars($keyword); ?>"</span>
                    <?php endif; ?>
                    <?php if (!empty($tipe_kost)): ?>
                        <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded">Tipe: <?php echo htmlspecialchars($tipe_kost); ?></span>
                    <?php endif; ?>
                    <?php if ($harga_min > 0): ?>
                        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded">Harga min: Rp<?php echo number_format((float)$harga_min, 0, ',', '.'); ?></span>
                    <?php endif; ?>
                    <?php if ($harga_max < 10000000 && $harga_max > 0): ?>
                        <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded">Harga max: Rp<?php echo number_format((float)$harga_max, 0, ',', '.'); ?></span>
                    <?php endif; ?>
                    <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded">Ditemukan: <?php echo count($allKost); ?> kost</span>
                </div>
            </div>
        <?php endif; ?>

        <!-- Kost Section -->
        <div class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    <?php echo !empty($keyword) ? 'Hasil Pencarian' : 'Kost Malang'; ?>
                </h2>
                <?php if (count($allKost) > 0): ?>
                    <div class="text-sm text-gray-600">
                        Menampilkan <?php echo count($allKost); ?> kost
                    </div>
                <?php endif; ?>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php if (count($allKost) > 0): ?>
                    <?php foreach ($allKost as $kost): ?>
                        <?php
                        // Hitung diskon
                        $diskon = $kostModel->hitungDiskon($kost['harga_normal'], $kost['harga_promo']);
                        // Tentukan badge warna berdasarkan tipe kost
                        $badgeColor = 'bg-green-100 text-green-800';
                        if (strpos($kost['tipe_kost'], 'Putri') !== false) {
                            $badgeColor = 'bg-pink-100 text-pink-800';
                        } elseif (strpos($kost['tipe_kost'], 'Campur') !== false) {
                            $badgeColor = 'bg-purple-100 text-purple-800';
                        }
                        ?>
                        <div class="kost-card bg-white rounded-xl overflow-hidden shadow-md transition duration-300">
                            <div class="relative">
                                <img src="uploads/<?php echo htmlspecialchars($kost['gambar_utama'] ?? 'kost-' . rand(101, 110) . '.jpg'); ?>"
                                    alt="<?php echo htmlspecialchars($kost['nama_kost']); ?>"
                                    class="w-full h-48 object-cover"
                                    onerror="this.src='http://static.photos/house/640x360/<?php echo rand(101, 110); ?>'">
                                <?php if ($diskon > 0): ?>
                                    <div class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded">
                                        Promo <?php echo $diskon; ?>%
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="p-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-lg mb-1"><?php echo htmlspecialchars($kost['nama_kost']); ?></h3>
                                        <div class="flex items-center text-sm text-gray-600 mb-2">
                                            <i data-feather="map-pin" class="w-4 h-4 mr-1"></i>
                                            <?php
                                            $alamat = explode(',', $kost['alamat']);
                                            echo htmlspecialchars(trim($alamat[1] ?? $alamat[0]));
                                            ?>
                                        </div>
                                    </div>
                                    <span class="<?php echo $badgeColor; ?> text-xs px-2 py-1 rounded">
                                        <?php echo htmlspecialchars($kost['tipe_kost']); ?>
                                    </span>
                                </div>

                                <div class="flex items-center mb-3">
                                    <?php if ($diskon > 0): ?>
                                        <span class="text-red-500 text-sm line-through mr-2">
                                            <?php echo $kostModel->formatRupiah($kost['harga_normal']); ?>
                                        </span>
                                    <?php endif; ?>
                                    <span class="font-bold text-lg"><?php echo $kostModel->formatRupiah($kost['harga_promo']); ?></span>
                                    <span class="text-gray-500 text-sm ml-auto">/bulan</span>
                                </div>

                                <div class="flex flex-wrap gap-2 mb-3">
                                    <?php
                                    $fasilitas = explode(',', $kost['fasilitas_kamar']);
                                    $fasilitas_display = array_slice($fasilitas, 0, 3);
                                    foreach ($fasilitas_display as $fasilitas_item):
                                        $icon = 'wifi';
                                        $fasilitas_lower = strtolower(trim($fasilitas_item));
                                        if (strpos($fasilitas_lower, 'tv') !== false) $icon = 'tv';
                                        elseif (strpos($fasilitas_lower, 'mandi') !== false) $icon = 'droplet';
                                        elseif (strpos($fasilitas_lower, 'lemari') !== false) $icon = 'lock';
                                        elseif (strpos($fasilitas_lower, 'ac') !== false) $icon = 'wind';
                                    ?>
                                        <span class="facility-icon text-xs px-2 py-1 rounded-full flex items-center">
                                            <i data-feather="<?php echo $icon; ?>" class="w-3 h-3 mr-1"></i>
                                            <?php echo htmlspecialchars(trim($fasilitas_item)); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                                <a href="detail.php?id=<?php echo $kost['id']; ?>"
                                    class="block w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg text-center">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-span-3 text-center py-12">
                        <i data-feather="search" class="w-16 h-16 text-gray-400 mx-auto mb-4"></i>
                        <h3 class="text-xl font-bold text-gray-600 mb-2">
                            <?php echo !empty($keyword) ? 'Tidak ada hasil pencarian' : 'Belum ada data kost'; ?>
                        </h3>
                        <p class="text-gray-500 mb-4">
                            <?php if (!empty($keyword)): ?>
                                Coba gunakan kata kunci lain atau hapus filter untuk melihat semua kost.
                            <?php else: ?>
                                Silakan login sebagai admin untuk menambahkan data kost.
                            <?php endif; ?>
                        </p>
                        <?php if (!empty($keyword)): ?>
                            <a href="index.php" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                                Tampilkan Semua Kost
                            </a>
                        <?php else: ?>
                            <a href="admin/login.php" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                                Login Admin
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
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
                    <p class="mb-4">Sistem pendataan kost digital untuk Kota Malang yang menyediakan informasi lengkap
                        dan akurat tentang kualitas dan aksesibilitas kost.</p>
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

        // Toggle advanced filters
        document.addEventListener('DOMContentLoaded', function() {
            const advancedFilters = document.getElementById('advancedFilters');
            const toggleFilters = document.getElementById('toggleFilters');
            const filterText = document.getElementById('filterText');

            // Sembunyikan filter lanjutan secara default
            advancedFilters.style.display = 'none';

            toggleFilters.addEventListener('click', function() {
                if (advancedFilters.style.display === 'none') {
                    advancedFilters.style.display = 'grid';
                    filterText.textContent = 'Sembunyikan Filter Lanjutan';
                } else {
                    advancedFilters.style.display = 'none';
                    filterText.textContent = 'Tampilkan Filter Lanjutan';
                }
            });

            // Auto format harga saat input
            const hargaMinInput = document.querySelector('input[name="harga_min"]');
            const hargaMaxInput = document.querySelector('input[name="harga_max"]');

            function formatHargaInput(input) {
                if (input.value) {
                    // Hapus semua karakter non-digit
                    let value = input.value.replace(/\D/g, '');
                    if (value) {
                        value = new Intl.NumberFormat('id-ID').format(value);
                        input.value = value;
                    }
                }
            }

            function getNumericValue(input) {
                return parseInt(input.value.replace(/\./g, '')) || 0;
            }

            hargaMinInput.addEventListener('blur', function() {
                formatHargaInput(this);
            });

            hargaMaxInput.addEventListener('blur', function() {
                formatHargaInput(this);
            });

            // Validasi form
            document.getElementById('searchForm').addEventListener('submit', function(e) {
                const hargaMin = getNumericValue(hargaMinInput);
                const hargaMax = getNumericValue(hargaMaxInput) || 10000000;

                if (hargaMin > hargaMax && hargaMax > 0) {
                    e.preventDefault();
                    alert('Harga minimal tidak boleh lebih besar dari harga maksimal!');
                    return false;
                }

                // Set nilai default jika kosong
                if (!hargaMinInput.value) {
                    hargaMinInput.value = '0';
                }
                if (!hargaMaxInput.value) {
                    hargaMaxInput.value = '10000000';
                }
            });
        });
    </script>
</body>

</html>