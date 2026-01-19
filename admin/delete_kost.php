<?php
// delete_kost.php
require_once '../config/config.php';
require_once '../model/KostModel.php';

// Cek jika parameter id ada
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Inisialisasi koneksi database dan model
    $database = new Database();
    $db = $database->getConnection();
    $kostModel = new KostModel($db);
    
    // Hapus data kost
    if ($kostModel->deleteKost($id)) {
        // Redirect ke halaman utama dengan pesan sukses
        header("Location: dashboard.php ?message=Data berhasil dihapus");
        exit();
    } else {
        // Redirect dengan pesan error
        header("Location: dashboard.php ?error=Gagal menghapus data");
        exit();
    }
} else {
    // Jika tidak ada id, redirect ke halaman utama
    header("Location: dashboard.php?error=ID tidak valid");
    exit();
}
?>