<?php
include "koneksi.php";

$result = mysqli_query($conn, "SELECT * FROM jadwal ORDER BY waktu ASC");

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

header("Content-Type: application/json");
echo json_encode($data);
