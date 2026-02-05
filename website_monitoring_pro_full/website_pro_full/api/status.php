
<?php
include 'koneksi.php';
$r=$conn->query("SELECT last_seen FROM device_status WHERE id=1")->fetch_assoc();
echo json_encode(['online'=>(time()-strtotime($r['last_seen'])<10)]);
?>
