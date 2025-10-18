<?php
include 'koneksi.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

// Ambil data dari body
$id = $data['id'] ?? '';
$nama = $data['name'] ?? '';
$position = $data['position'] ?? '';
$email = $data['email'] ?? '';
$telepon = $data['phone'] ?? '';
$alamat = $data['address'] ?? '';

// Validasi minimal
if ($id && $nama) {
    try {
        $stmt = $pdo->prepare("UPDATE employees 
                               SET name = ?, position = ?, email = ?, phone = ?, address = ? 
                               WHERE id = ?");
        $stmt->execute([$nama, $position, $email, $telepon, $alamat, $id]);

        if ($stmt->rowCount() > 0) {
            echo json_encode(["status" => "success", "message" => "Data pegawai berhasil diperbarui"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Tidak ada perubahan data atau ID tidak ditemukan"]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Gagal memperbarui data: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap (id dan nama wajib diisi)"]);
}
