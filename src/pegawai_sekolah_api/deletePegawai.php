<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Ambil data dari JSON atau POST
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
$id = isset($data['id']) ? (int)$data['id'] : 0;

if ($id > 0) {
    try {
        $stmt = $pdo->prepare("DELETE FROM employees WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Data berhasil dihapus"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal hapus data"]);
        }
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Terjadi kesalahan: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID tidak ditemukan atau tidak valid"]);
}
