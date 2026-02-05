
<?php
include 'koneksi.php';
$s=$_POST['suhu']??null;
$k=$_POST['kelembaban']??null;
if($s&&$k){
 $conn->query("INSERT INTO sensor_data(suhu,kelembaban) VALUES('$s','$k')");
 $conn->query("UPDATE device_status SET last_seen=NOW() WHERE id=1");
 echo "OK";
}
?>
