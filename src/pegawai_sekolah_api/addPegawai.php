<?php

include 'koneksi.php';
header('Content-Type: application/json');

// Ambil data dari JSON atau POST
$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

$name     = $data['name'] ?? '';
$position = $data['position'] ?? '';
$phone    = $data['phone'] ?? '';
$email    = $data['email'] ?? '';
$address  = $data['address'] ?? '';

if (!empty($name)) {
    try {
        $stmt = $pdo->prepare("INSERT INTO employees (name, position, phone, email, address)
                               VALUES (:name, :position, :phone, :email, :address)");
        $stmt->execute([
            ':name'     => $name,
            ':position' => $position,
            ':phone'    => $phone,
            ':email'    => $email,
            ':address'  => $address
        ]);
        echo json_encode(["status" => "success", "message" => "Pegawai berhasil ditambahkan"]);
    } catch (PDOException $e) {
        echo json_encode(["status" => "error", "message" => "Gagal menambah data: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Nama wajib diisi"]);
}
