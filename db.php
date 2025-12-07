<?php
header("Content-Type: application/json; charset=UTF-8");

$server = "localhost";
$user = "root";         
$password = "";         
$database = "praktikum_full stack"; 


$conn = mysqli_connect($server, $user, $password, $database); 


if (!$conn) { 
    
    http_response_code(500); 
    die(json_encode([
        "success" => false, 
        "message" => "Koneksi database gagal: " . mysqli_connect_error() 
    ]));
}

mysqli_set_charset($conn, "utf8");
?>