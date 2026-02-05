<?php
$conn = mysqli_connect("localhost", "root", "", "iot");

if (!$conn) {
    die("Koneksi database gagal");
}
