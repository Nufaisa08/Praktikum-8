<?php
include "db.php";
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"));
$id = $data->id ?? null;

if (!$id) {
    echo json_encode(["success" => false, "message" => "ID diperlukan"]);
    exit;
}

$sql = "DELETE FROM mahasiswa WHERE id=$id";

if ($conn->query($sql)) {
    echo json_encode(["success" => true, "message" => "Data berhasil dihapus"]);
} else {
    echo json_encode(["success" => false, "message" => $conn->error]);
}
?>
