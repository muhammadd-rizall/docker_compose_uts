<?php
include 'koneksi.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;

$fullname = trim($data['fullname'] ?? '');
$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

if (!$fullname || !$username || !$password) {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
    exit;
}

try {
    // Cek username sudah ada atau belum
    $query = $pdo->prepare("SELECT COUNT(*) FROM user WHERE username = ?");
    $query->execute([$username]);

    if ($query->fetchColumn() > 0) {
        echo json_encode(["status" => "error", "message" => "Username sudah terdaftar"]);
        exit;
    }

    // Hash dan simpan password
    $hashed = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO user (fullname, username, password) VALUES (?, ?, ?)");
    $stmt->execute([$fullname, $username, $hashed]);

    echo json_encode(["status" => "success", "message" => "Registrasi berhasil"]);
} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Gagal registrasi: " . $e->getMessage()]);
}
?>
