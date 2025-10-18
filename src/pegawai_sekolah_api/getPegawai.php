<?php

header("Access-Controll-Allow-Origin: header");
header("Access-Controll-Allow-Origin: *");

include_once 'koneksi.php';

$sql = "SELECT * FROM employees";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($stmt->rowCount() > 0) {
    $response['isSuccess'] = true;
    $response['message'] = 'Data Berhasil Diambil';
    $response['data'] = $data;
} else {
    $response['isSuccess'] = false;
    $response['message'] = 'Data Tidak Ditemukan';
}

echo json_encode($response);