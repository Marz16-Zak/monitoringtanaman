
<?php
include 'koneksi.php';
$r=$conn->query("SELECT suhu,kelembaban FROM sensor_data ORDER BY id DESC LIMIT 1")->fetch_assoc();
echo json_encode($r);
?>
