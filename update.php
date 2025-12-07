<?php
include "db.php";
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"));

$id   = $data->id ?? null;
$nama = $data->nama ?? null;
$nim  = $data->nim ?? null;

if (!$id || !$nama || !$nim) {
    echo json_encode(["success" => false, "message" => "ID, Nama, dan NIM diperlukan"]);
    exit;
}

$sql = "UPDATE mahasiswa SET nama='$nama', nim='$nim' WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Data berhasil diperbarui"]);
} else {
    echo json_encode(["success" => false, "message" => $conn->error]);
}
?>