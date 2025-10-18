<?php include 'koneksi.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents("php://input"), true) ?? $_POST;
$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');
if (empty($username) || empty($password)) {
    echo json_encode(["isSuccess" => false, "message" => "Username dan password harus diisi"]);
    exit;
}
try {
    $stmt = $pdo->prepare("SELECT * FROM user WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password'])) {
        echo json_encode(["isSuccess" => true, "message" => "Login berhasil", "data" => ["id" => $user['id'], "fullname" => $user['fullname'], "username" => $user['username']]]);
    } else {
        echo json_encode(["isSuccess" => false, "message" => "Username atau password salah"]);
    }
} catch (PDOException $e) {
    echo json_encode(["isSuccess" => false, "message" => "Kesalahan server: " . $e->getMessage()]);
}
