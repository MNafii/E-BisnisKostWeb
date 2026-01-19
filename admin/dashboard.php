<?php
include_once '../config/config.php';
include_once '../model/AdminModel.php';
include_once '../model/KostModel.php';

$database = new Database();
$db = $database->getConnection();
$adminModel = new AdminModel($db);
$kostModel = new KostModel($db);

// Check login
if(!$adminModel->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

// Handle logout
if(isset($_GET['logout'])) {
    $adminModel->logout();
}

// Get all kost data
$kostData = $kostModel->getAllKost();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Kost Management</title>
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: rgba(255,255,255,0.3);
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }

        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
        }

        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 30px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #f8f9fa;
            font-weight: bold;
            color: #333;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .btn-edit {
            /* margin: 10px; */
            background: #3498db;
            color: white;
            padding: 2px 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            margin-right: 5px;
        }

        .btn-delete {
            /* margin: 10px; */
            background: #e74c3c;
            color: white;
            padding: 2px 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
        }

        .btn-view {
            /* margin: 10px; */
            background: #27ae60;
            color: white;
            padding: 2px 5px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            font-size: 12px;
            margin-right: 5px;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #666;
        }

        .empty-state h3 {
            margin-bottom: 10px;
            color: #333;
        }

        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .action-bar {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }

            table {
                font-size: 14px;
            }

            th, td {
                padding: 10px 5px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content">
            <h1>Dashboard Admin - Kost Management</h1>
            <div class="user-info">
                <span>Halo, <?php echo $_SESSION['admin_nama']; ?></span>
                <a href="?logout=true" class="logout-btn">Logout</a>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="action-bar">
            <h2>Data Kost</h2>
            <a href="edit_kost.php" class="btn-primary">+ Tambah Data Kost</a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo count($kostData); ?></div>
                <div class="stat-label">Total Kost Terdaftar</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    <?php 
                    $totalKamar = 0;
                    $kamarTersedia = 0;
                    foreach($kostData as $kost) {
                        $totalKamar += $kost['total_kamar'];
                        $kamarTersedia += $kost['kamar_tersedia'];
                    }
                    echo $kamarTersedia . '/' . $totalKamar;
                    ?>
                </div>
                <div class="stat-label">Kamar Tersedia/Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">
                    Rp<?php echo number_format($kostData[0]['harga_promo'] ?? 0, 0, ',', '.'); ?>
                </div>
                <div class="stat-label">Harga Promo Terendah</div>
            </div>
        </div>

        <div class="table-container">
            <?php if(count($kostData) > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nama Kost</th>
                            <th>Lokasi</th>
                            <th>Tipe</th>
                            <th>Harga Promo</th>
                            <th>Kamar Tersedia</th>
                            <th>Pemilik</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($kostData as $kost): ?>
                        <tr>
                            <td><?php echo $kost['nama_kost']; ?></td>
                            <td><?php echo substr($kost['alamat'], 0, 30) . '...'; ?></td>
                            <td><?php echo $kost['tipe_kost']; ?></td>
                            <td>Rp<?php echo number_format($kost['harga_promo'], 0, ',', '.'); ?></td>
                            <td><?php echo $kost['kamar_tersedia'] . '/' . $kost['total_kamar']; ?></td>
                            <td><?php echo $kost['nama_pemilik']; ?></td>
                            <td>
                                <a href="../index.php" target="_blank" class="btn-view">Lihat</a>
                                <a href="edit_kost.php?id=<?php echo $kost['id']; ?>" class="btn-edit">Edit</a>
                                <a href="delete_kost.php?id=<?php echo $kost['id']; ?>" class="btn-delete" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <h3>Belum ada data kost</h3>
                    <p>Silakan tambah data kost pertama Anda</p>
                    <a href="edit_kost.php" class="btn-primary" style="margin-top: 15px; display: inline-block;">Tambah Data Kost</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>