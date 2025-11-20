<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "db_bukutamu";

$koneksi = mysqli_connect($host, $username, $password, $database);

if (!$koneksi) {
    echo "database tidak terkoneksi: " . mysqli_connect_error();
}


// $query = mysqli_query($koneksi, "SELECT * FROM tamu");
// header('Content-Type : application/json');
// $result = [];
// foreach ($query as $row) {
//     $result[] = $row;
// }

// echo json_encode($result);
// echo json_encode($query->fetch_assoc()); -> kalau untuk satu data 
