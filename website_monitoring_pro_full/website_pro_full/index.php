<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Monitoring Tanaman</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg">

<header>
    WEBSITE MONITORING SUHU TANAH, PENYIRAMAN DAN PEMUPUKAN OTOMATIS
</header>

<div class="container">

    <!-- STATUS ALAT -->
    <div class="card">
        <div class="title">Status Alat</div>
        <p>Status Koneksi: <strong id="deviceStatus">Tidak Terhubung</strong></p>
    </div>

    <!-- PROFIL TANAMAN -->
    <div class="card">
        <div class="title">Profil Tanaman</div>

        <label>Pilih Jenis Tanaman</label>
        <select id="tanaman" onchange="pilihTanaman()" class="select">
            <option value="">-- Pilih Tanaman --</option>
            <option value="hanjuang">Hanjuang</option>
            <option value="zinnia">Bunga Zinnia</option>
            <option value="aglonema merah">aglonema merah</option>
            <option value="lidah mertua">lidah mertua</option>
        </select>

        <img id="gambarTanaman"
             style="display:none;
                    width:100%;
                    height:200px;
                    object-fit:cover;
                    border-radius:12px;
                    margin-top:15px;">

        <div id="infoTanaman" style="margin-top:12px;"></div>
    </div>

    <!-- MONITORING -->
    <div class="card">
        <div class="title">Monitoring Realtime</div>
        <canvas id="chartSensor" height="120"></canvas>
    </div>

    <!-- RIWAYAT -->
    <div class="card">
        <div class="title">Riwayat Aktivitas</div>
        <ul id="logList"></ul>
        <button onclick="window.print()" class="btn">Cetak PDF</button>
    </div>

</div>

<script src="script.js"></script>
<script src="charts.js"></script>
</body>
</html>
