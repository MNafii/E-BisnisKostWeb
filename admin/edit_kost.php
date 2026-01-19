<?php
include_once '../config/config.php';
include_once '../model/AdminModel.php';
include_once '../model/KostModel.php';

$database = new Database();
$db = $database->getConnection();
$adminModel = new AdminModel($db);
$kostModel = new KostModel($db);

// Check login
if (!$adminModel->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$isEdit = isset($_GET['id']);
$kostData = [];
$success = '';
$error = '';

// Get existing data if editing
if ($isEdit) {
    $kostData = $kostModel->getKostById($_GET['id']);
    if (!$kostData) {
        header("Location: dashboard.php");
        exit;
    }
}

// Handle form submission
if ($_POST && isset($_POST['nama_kost'])) {

    // Handle upload gambar utama
    $gambar_utama = $kostData['gambar_utama'] ?? 'kost-' . rand(101, 110) . '.jpg';
    if (isset($_FILES['gambar_utama']) && $_FILES['gambar_utama']['error'] == 0) {
        try {
            $gambar_utama = $kostModel->uploadGambar($_FILES['gambar_utama'], 'kost-utama');
            // Hapus gambar lama jika ada
            if ($isEdit && !empty($kostData['gambar_utama'])) {
                $kostModel->hapusGambar($kostData['gambar_utama']);
            }
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }

    // Handle upload galeri
    $galeri = $kostData['galeri'] ?? $kostModel->generateGaleriDefault();
    if (isset($_FILES['galeri'])) {
        $galeri_files = [];
        foreach ($_FILES['galeri']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['galeri']['error'][$key] == 0) {
                try {
                    $galeri_file = $kostModel->uploadGambar([
                        'name' => $_FILES['galeri']['name'][$key],
                        'type' => $_FILES['galeri']['type'][$key],
                        'tmp_name' => $_FILES['galeri']['tmp_name'][$key],
                        'error' => $_FILES['galeri']['error'][$key],
                        'size' => $_FILES['galeri']['size'][$key]
                    ], 'kost-galeri');
                    $galeri_files[] = $galeri_file;
                } catch (Exception $e) {
                    $error = $e->getMessage();
                }
            }
        }

        // Gabungkan dengan galeri existing jika edit
        if (!empty($galeri_files)) {
            if ($isEdit && !empty($kostData['galeri'])) {
                $existing_galeri = json_decode($kostData['galeri'], true);
                $galeri_files = array_merge($existing_galeri, $galeri_files);
            }
            $galeri = json_encode($galeri_files);
        }
    }

    // Handle hapus gambar galeri
    if (isset($_POST['hapus_galeri']) && is_array($_POST['hapus_galeri'])) {
        $current_galeri = json_decode($galeri, true);
        foreach ($_POST['hapus_galeri'] as $index) {
            if (isset($current_galeri[$index])) {
                $kostModel->hapusGambar($current_galeri[$index]);
                unset($current_galeri[$index]);
            }
        }
        $galeri = json_encode(array_values($current_galeri));
    }

    // Prepare data dengan nilai default yang aman
    $data = [
        'nama_kost' => $_POST['nama_kost'] ?? '',
        'alamat' => $_POST['alamat'] ?? '',
        'tipe_kost' => $_POST['tipe_kost'] ?? 'Putra (Khusus laki-laki)',
        'harga_normal' => isset($_POST['harga_normal']) ? (float) str_replace(['Rp', '.', ','], '', $_POST['harga_normal']) : 0,
        'harga_promo' => isset($_POST['harga_promo']) ? (float) str_replace(['Rp', '.', ','], '', $_POST['harga_promo']) : 0,
        'kamar_tersedia' => $_POST['kamar_tersedia'] ?? 0,
        'total_kamar' => $_POST['total_kamar'] ?? 0,
        'durasi_sewa' => $_POST['durasi_sewa'] ?? 'Minimal 6 bulan',
        'kapasitas' => $_POST['kapasitas'] ?? '1 orang/kamar',
        'deskripsi' => $_POST['deskripsi'] ?? '',
        'fasilitas_kamar' => $_POST['fasilitas_kamar'] ?? '',
        'fasilitas_bersama' => $_POST['fasilitas_bersama'] ?? '',
        'peraturan_kost' => $_POST['peraturan_kost'] ?? '',
        'nama_pemilik' => $_POST['nama_pemilik'] ?? '',
        'telepon' => $_POST['telepon'] ?? '',
        'email' => $_POST['email'] ?? '',
        'jam_respon' => $_POST['jam_respon'] ?? '08.00 - 21.00 WIB',
        'promo_berlaku_hingga' => $_POST['promo_berlaku_hingga'] ?? date('Y-m-d'),
        'gambar_utama' => $gambar_utama,
        'galeri' => $galeri
    ];

    try {
        if ($isEdit) {
            $result = $kostModel->updateKost($_GET['id'], $data);
            $success = "Data kost berhasil diperbarui!";
            // Refresh data setelah update
            $kostData = $kostModel->getKostById($_GET['id']);
        } else {
            $result = $kostModel->createKost($data);
            $success = "Data kost berhasil ditambahkan!";
            // Redirect ke dashboard setelah sukses
            if ($result) {
                header("Location: dashboard.php?success=1");
                exit;
            }
        }
    } catch (Exception $e) {
        $error = "Terjadi kesalahan: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $isEdit ? 'Edit' : 'Tambah'; ?> Data Kost - Admin</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5f5;
        }

        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 24px;
        }

        .nav-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 8px 15px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }

        .form-container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .gallery-preview {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }

        .gallery-item {
            position: relative;
            border-radius: 5px;
            overflow: hidden;
            border: 2px solid #ddd;
        }

        .gallery-item img {
            width: 100%;
            height: 80px;
            object-fit: cover;
        }

        .gallery-item .remove-btn {
            position: absolute;
            top: 5px;
            right: 5px;
            background: red;
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .image-preview {
            max-width: 200px;
            margin-bottom: 10px;
        }

        .image-preview img {
            width: 100%;
            height: auto;
            border-radius: 5px;
            border: 2px solid #ddd;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .header-content {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .gallery-preview {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="header-content">
            <h1><?php echo $isEdit ? 'Edit Data Kost' : 'Tambah Data Kost'; ?></h1>
            <div class="nav-buttons">
                <a href="dashboard.php" class="btn btn-secondary">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>

    <div class="container">
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="nama_kost">Nama Kost *</label>
                    <input type="text" id="nama_kost" name="nama_kost" required
                        value="<?php echo htmlspecialchars($kostData['nama_kost'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat Lengkap *</label>
                    <textarea id="alamat" name="alamat" required><?php echo htmlspecialchars($kostData['alamat'] ?? ''); ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="tipe_kost">Tipe Kost *</label>
                        <select id="tipe_kost" name="tipe_kost" required>
                            <option value="Putra (Khusus laki-laki)" <?php echo ($kostData['tipe_kost'] ?? '') == 'Putra (Khusus laki-laki)' ? 'selected' : ''; ?>>Putra (Khusus laki-laki)</option>
                            <option value="Putri (Khusus perempuan)" <?php echo ($kostData['tipe_kost'] ?? '') == 'Putri (Khusus perempuan)' ? 'selected' : ''; ?>>Putri (Khusus perempuan)</option>
                            <option value="Campur (Laki-laki & Perempuan)" <?php echo ($kostData['tipe_kost'] ?? '') == 'Campur (Laki-laki & Perempuan)' ? 'selected' : ''; ?>>Campur (Laki-laki & Perempuan)</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="kapasitas">Kapasitas per Kamar *</label>
                        <input type="text" id="kapasitas" name="kapasitas" required
                            value="<?php echo htmlspecialchars($kostData['kapasitas'] ?? '1 orang/kamar'); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="harga_normal">Harga Normal *</label>
                        <input type="text" id="harga_normal" name="harga_normal" required
                            value="<?php echo isset($kostData['harga_normal']) ? 'Rp' . number_format($kostData['harga_normal'], 0, ',', '.') : 'Rp1.800.000'; ?>">
                    </div>

                    <div class="form-group">
                        <label for="harga_promo">Harga Promo *</label>
                        <input type="text" id="harga_promo" name="harga_promo" required
                            value="<?php echo isset($kostData['harga_promo']) ? 'Rp' . number_format($kostData['harga_promo'], 0, ',', '.') : 'Rp1.440.000'; ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="total_kamar">Total Kamar *</label>
                        <input type="number" id="total_kamar" name="total_kamar" required min="1"
                            value="<?php echo $kostData['total_kamar'] ?? '15'; ?>">
                    </div>

                    <div class="form-group">
                        <label for="kamar_tersedia">Kamar Tersedia *</label>
                        <input type="number" id="kamar_tersedia" name="kamar_tersedia" required min="0"
                            value="<?php echo $kostData['kamar_tersedia'] ?? '3'; ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="durasi_sewa">Durasi Sewa Minimal *</label>
                    <input type="text" id="durasi_sewa" name="durasi_sewa" required
                        value="<?php echo htmlspecialchars($kostData['durasi_sewa'] ?? 'Minimal 6 bulan'); ?>">
                </div>

                <div class="form-group">
                    <label for="fasilitas_kamar">Fasilitas Kamar (pisahkan dengan koma) *</label>
                    <input type="text" id="fasilitas_kamar" name="fasilitas_kamar" required
                        value="<?php echo htmlspecialchars($kostData['fasilitas_kamar'] ?? 'WIFI, TV, Kamar Mandi Dalam, Lemari, AC, Kursi Kamar'); ?>">
                </div>

                <div class="form-group">
                    <label for="fasilitas_bersama">Fasilitas Bersama (pisahkan dengan koma) *</label>
                    <input type="text" id="fasilitas_bersama" name="fasilitas_bersama" required
                        value="<?php echo htmlspecialchars($kostData['fasilitas_bersama'] ?? 'Dapur Bersama, Parkir Motor, Air Minum Galon, Kebersihan Rutin, Ruang Tamu, Mesin Cuci, Security CCTV, Area Nyaman'); ?>">
                </div>

                <div class="form-group">
                    <label for="peraturan_kost">Peraturan Kost (pisahkan dengan baris baru) *</label>
                    <textarea id="peraturan_kost" name="peraturan_kost" required><?php echo htmlspecialchars($kostData['peraturan_kost'] ?? "Dilarang membawa tamu masuk ke kamar\nTamu hanya diperbolehkan di ruang tamu hingga pukul 21.00\nTidak boleh membawa hewan peliharaan\nJam malam pukul 23.00 (pintu kost dikunci)\nDilarang mengadakan pesta di dalam kamar"); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi Kost *</label>
                    <textarea id="deskripsi" name="deskripsi" required><?php echo htmlspecialchars($kostData['deskripsi'] ?? ''); ?></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="nama_pemilik">Nama Pemilik *</label>
                        <input type="text" id="nama_pemilik" name="nama_pemilik" required
                            value="<?php echo htmlspecialchars($kostData['nama_pemilik'] ?? 'Bapak Budi Santoso'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="telepon">Telepon *</label>
                        <input type="text" id="telepon" name="telepon" required
                            value="<?php echo htmlspecialchars($kostData['telepon'] ?? '081234567890'); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required
                            value="<?php echo htmlspecialchars($kostData['email'] ?? 'budi.santoso@example.com'); ?>">
                    </div>

                    <div class="form-group">
                        <label for="jam_respon">Jam Respon *</label>
                        <input type="text" id="jam_respon" name="jam_respon" required
                            value="<?php echo htmlspecialchars($kostData['jam_respon'] ?? '08.00 - 21.00 WIB'); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="promo_berlaku_hingga">Promo Berlaku Hingga *</label>
                    <input type="date" id="promo_berlaku_hingga" name="promo_berlaku_hingga" required
                        value="<?php echo $kostData['promo_berlaku_hingga'] ?? '2023-10-30'; ?>">
                </div>

                <!-- Section Upload Gambar -->
                <div class="form-group">
                    <h3 class="text-lg font-bold text-gray-800 mb-4" style="margin-bottom: 20px;">Gambar Kost</h3>

                    <!-- Gambar Utama -->
                    <div class="mb-6">
                        <label for="gambar_utama" class="block mb-2 font-medium text-gray-700">Gambar Utama</label>
                        <?php if ($isEdit && !empty($kostData['gambar_utama'])): ?>
                            <div class="image-preview">
                                <img src="../uploads/<?php echo htmlspecialchars($kostData['gambar_utama']); ?>"
                                    alt="Gambar Utama"
                                    onerror="this.src='http://static.photos/house/640x360/<?php echo rand(101, 110); ?>'">
                                <p class="text-sm text-gray-500 mt-1">Gambar saat ini</p>
                            </div>
                        <?php endif; ?>
                        <input type="file" id="gambar_utama" name="gambar_utama"
                            accept="image/*" class="w-full p-2 border border-gray-300 rounded">
                        <p style="margin-bottom: 30px;" class="text-sm text-gray-500 mt-1">Format: JPG, JPEG, PNG, GIF (Maks. 2MB)</p>
                    </div>

                    <!-- Galeri -->
                    <div class="mb-4">
                        <label for="galeri" class="block mb-2 font-medium text-gray-700">Galeri Foto</label>

                        <?php if ($isEdit && !empty($kostData['galeri'])): ?>
                            <div class="gallery-preview" id="galleryPreview">
                                <?php
                                $galeri = json_decode($kostData['galeri'], true);
                                foreach ($galeri as $index => $gambar):
                                ?>
                                    <div class="gallery-item" id="galleryItem<?php echo $index; ?>">
                                        <img src="../uploads/<?php echo htmlspecialchars($gambar); ?>"
                                            alt="Galeri <?php echo $index + 1; ?>"
                                            onerror="this.src='http://static.photos/house/640x360/<?php echo rand(101, 110); ?>'">
                                        <button type="button"
                                            onclick="hapusGambarGaleri(<?php echo $index; ?>)"
                                            class="remove-btn">
                                            ×
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <input type="file" id="galeri" name="galeri[]"
                            multiple accept="image/*" class="w-full p-2 border border-gray-300 rounded">
                        <p class="text-sm text-gray-500 mt-1">Pilih multiple file untuk galeri (Maks. 6 gambar)</p>
                    </div>
                </div>

                <button type="submit" class="btn-primary">
                    <?php echo $isEdit ? 'Update Data Kost' : 'Simpan Data Kost'; ?>
                </button>
            </form>
        </div>
    </div>

    <script>
        // Format input harga
        function formatRupiah(input) {
            let value = input.value.replace(/\D/g, '');
            if (value) {
                value = new Intl.NumberFormat('id-ID').format(value);
                input.value = 'Rp' + value;
            }
        }

        document.getElementById('harga_normal').addEventListener('blur', function() {
            formatRupiah(this);
        });

        document.getElementById('harga_promo').addEventListener('blur', function() {
            formatRupiah(this);
        });

        // Auto format on page load
        document.addEventListener('DOMContentLoaded', function() {
            formatRupiah(document.getElementById('harga_normal'));
            formatRupiah(document.getElementById('harga_promo'));
        });

        // Fungsi untuk hapus gambar galeri
        function hapusGambarGaleri(index) {
            if (confirm('Yakin ingin menghapus gambar ini?')) {
                // Tambahkan input hidden untuk menandai gambar yang dihapus
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'hapus_galeri[]';
                input.value = index;
                document.querySelector('form').appendChild(input);

                // Sembunyikan elemen gambar dari tampilan
                const galleryItem = document.getElementById('galleryItem' + index);
                if (galleryItem) {
                    galleryItem.style.display = 'none';
                }
            }
        }

        // Validasi form sebelum submit
        document.querySelector('form').addEventListener('submit', function(e) {
            const kamarTersedia = parseInt(document.getElementById('kamar_tersedia').value);
            const totalKamar = parseInt(document.getElementById('total_kamar').value);

            if (kamarTersedia > totalKamar) {
                e.preventDefault();
                alert('Kamar tersedia tidak boleh lebih dari total kamar!');
                return false;
            }
        });
    </script>
</body>

</html>