<?php
include "koneksi.php";

$q = mysqli_query(
    $conn,
    "SELECT relay, state 
     FROM relay_command 
     WHERE source='web'
     ORDER BY id DESC 
     LIMIT 1"
);

header("Content-Type: application/json");
echo json_encode(mysqli_fetch_assoc($q));
