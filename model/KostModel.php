<?php
class KostModel
{
    private $conn;
    private $table_name = "kost_data";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Method yang sudah ada sebelumnya...
    public function getKostData($id = 1)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return null;
    }

    // Tambahkan method ini di KostModel.php
    public function getKostForCard($limit = null)
    {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        if ($limit) {
            $query .= " LIMIT " . $limit;
        }
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // TAMBAHKAN METHOD BARU INI
    public function getKostById($id)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return null;
    }

    public function formatRupiah($angka)
    {
        return "Rp" . number_format($angka, 0, ',', '.');
    }

    public function hitungDiskon($normal, $promo)
    {
        $diskon = (($normal - $promo) / $normal) * 100;
        return round($diskon);
    }

    // CRUD Methods
    public function createKost($data)
    {
        $query = "INSERT INTO " . $this->table_name . " 
                (nama_kost, alamat, tipe_kost, harga_normal, harga_promo, kamar_tersedia, total_kamar, durasi_sewa, kapasitas, deskripsi, fasilitas_kamar, fasilitas_bersama, peraturan_kost, nama_pemilik, telepon, email, jam_respon, promo_berlaku_hingga, gambar_utama, galeri) 
                VALUES (:nama_kost, :alamat, :tipe_kost, :harga_normal, :harga_promo, :kamar_tersedia, :total_kamar, :durasi_sewa, :kapasitas, :deskripsi, :fasilitas_kamar, :fasilitas_bersama, :peraturan_kost, :nama_pemilik, :telepon, :email, :jam_respon, :promo_berlaku_hingga, :gambar_utama, :galeri)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute($data);
    }

    // Update method updateKost untuk handle gambar
    public function updateKost($id, $data)
    {
        $query = "UPDATE " . $this->table_name . " 
                SET nama_kost = :nama_kost, alamat = :alamat, tipe_kost = :tipe_kost, 
                    harga_normal = :harga_normal, harga_promo = :harga_promo, 
                    kamar_tersedia = :kamar_tersedia, total_kamar = :total_kamar, 
                    durasi_sewa = :durasi_sewa, kapasitas = :kapasitas, 
                    deskripsi = :deskripsi, fasilitas_kamar = :fasilitas_kamar, 
                    fasilitas_bersama = :fasilitas_bersama, peraturan_kost = :peraturan_kost, 
                    nama_pemilik = :nama_pemilik, telepon = :telepon, email = :email, 
                    jam_respon = :jam_respon, promo_berlaku_hingga = :promo_berlaku_hingga,
                    gambar_utama = :gambar_utama, galeri = :galeri,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $data['id'] = $id;

        return $stmt->execute($data);
    }

    // Method untuk upload gambar
    public function uploadGambar($file, $prefix = 'kost')
    {
        $target_dir = "../uploads/";

        // Buat folder uploads jika belum ada
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
        $file_name = $prefix . '-' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $file_name;

        // Validasi file
        $check = getimagesize($file["tmp_name"]);
        if ($check === false) {
            throw new Exception("File bukan gambar.");
        }

        // Check file size (max 2MB)
        if ($file["size"] > 2000000) {
            throw new Exception("Ukuran file terlalu besar. Maksimal 2MB.");
        }

        // Allow certain file formats
        $allowed_extensions = ["jpg", "jpeg", "png", "gif"];
        if (!in_array($file_extension, $allowed_extensions)) {
            throw new Exception("Hanya format JPG, JPEG, PNG & GIF yang diizinkan.");
        }

        if (move_uploaded_file($file["tmp_name"], $target_file)) {
            return $file_name;
        } else {
            throw new Exception("Terjadi kesalahan saat upload gambar.");
        }
    }

    // Method untuk hapus gambar
    public function hapusGambar($file_name)
    {
        $file_path = "../uploads/" . $file_name;
        if (file_exists($file_path) && $file_name != 'default.jpg') {
            unlink($file_path);
        }
    }

    // Method untuk generate galeri default
    public function generateGaleriDefault()
    {
        $galeri = [];
        for ($i = 0; $i < 6; $i++) {
            $galeri[] = 'kost-' . rand(101, 110) . '.jpg';
        }
        return json_encode($galeri);
    }

    public function deleteKost($id)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    public function getAllKost()
    {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

     // Method untuk search kost
    public function searchKost($keyword = '', $tipe_kost = '', $harga_min = 0, $harga_max = 10000000)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE 1=1";
        $params = [];

        // Search by keyword (nama kost, alamat, fasilitas)
        if (!empty($keyword)) {
            $query .= " AND (nama_kost LIKE ? OR alamat LIKE ? OR fasilitas_kamar LIKE ? OR fasilitas_bersama LIKE ?)";
            $search_term = "%" . $keyword . "%";
            $params[] = $search_term;
            $params[] = $search_term;
            $params[] = $search_term;
            $params[] = $search_term;
        }

        // Filter by tipe kost
        if (!empty($tipe_kost)) {
            $query .= " AND tipe_kost LIKE ?";
            $params[] = "%" . $tipe_kost . "%";
        }

        // Filter by harga
        $query .= " AND harga_promo BETWEEN ? AND ?";
        $params[] = $harga_min;
        $params[] = $harga_max;

        $query .= " ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Method untuk get semua tipe kost (untuk filter)
    public function getAllTipeKost()
    {
        $query = "SELECT DISTINCT tipe_kost FROM " . $this->table_name . " ORDER BY tipe_kost";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
