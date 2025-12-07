<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"));

$nama = $data->nama ?? null;
$nim  = $data->nim ?? null;

if (!$nama || !$nim) {
    http_response_code(400); 
    echo json_encode(["success" => false, "message" => "Nama & NIM wajib diisi"]);
    exit;
}

$nama_bersih = mysqli_real_escape_string($conn, $nama);
$nim_bersih = mysqli_real_escape_string($conn, $nim);

$sql = "INSERT INTO mahasiswa (nama, nim) VALUES ('$nama_bersih', '$nim_bersih')";

if (mysqli_query($conn, $sql)) { 
    http_response_code(201); 
    echo json_encode(["success" => true, "message" => "Berhasil menambah data"]);
} else {
    http_response_code(500); 
    echo json_encode(["success" => false, "message" => "Gagal menjalankan query: " . mysqli_error($conn)]);
}
?>