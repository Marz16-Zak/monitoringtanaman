<?php
include "koneksi.php";

if (!isset($_POST['id'])) {
    http_response_code(400);
    exit;
}

$id = $_POST['id'];
mysqli_query($conn, "DELETE FROM jadwal WHERE id=$id");
