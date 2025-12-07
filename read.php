<?php
include "db.php";
header("Content-Type: application/json");

$sql = "SELECT * FROM mahasiswa ORDER BY id DESC";
$result = $conn->query($sql);

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $data
]);
?>