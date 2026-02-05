<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}

/* SET TIMEZONE INDONESIA (WIB) */
date_default_timezone_set('Asia/Jakarta');

/* CONTOH DATA MONITORING (SIMULASI REAL-TIME)
   Nantinya bisa diganti dari database / API ESP */
$data = [
    [
        'waktu' => date('Y-m-d H:i:s', strtotime('-2 hours')),
        'suhu' => 28,
        'kelembaban' => 80,
        'penyiraman' => 'ON',
        'pemupukan' => 'OFF'
    ],
    [
        'waktu' => date('Y-m-d H:i:s', strtotime('-1 hours')),
        'suhu' => 27,
        'kelembaban' => 85,
        'penyiraman' => 'OFF',
        'pemupukan' => 'OFF'
    ],
    [
        'waktu' => date('Y-m-d H:i:s'),
        'suhu' => 26,
        'kelembaban' => 88,
        'penyiraman' => 'OFF',
        'pemupukan' => 'OFF'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Monitoring Tanaman</title>

<style>
    body {
        font-family: "Times New Roman", serif;
        margin: 40px;
        color: #000;
    }

    h1 {
        text-align: center;
        text-transform: uppercase;
    }

    hr {
        margin: 20px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        font-size: 12pt;
    }

    table, th, td {
        border: 1px solid #000;
    }

    th, td {
        padding: 8px;
        text-align: center;
    }

    th {
        background: #f0f0f0;
    }

    .info {
        margin-top: 20px;
        font-size: 12pt;
        line-height: 1.6;
    }

    a {
        color: #000;
        text-decoration: underline;
    }

    /* TOMBOL NAVIGASI */
    .nav-btn {
        display: inline-block;
        margin-bottom: 15px;
        padding: 6px 12px;
        border: 1px solid #000;
        border-radius: 5px;
        text-decoration: none;
        font-size: 12pt;
    }

    .nav-btn:hover {
        background: #f0f0f0;
    }

    @media print {
        button,
        .nav-btn {
            display: none;
        }
    }
</style>
</head>

<body>

<!-- TOMBOL KEMBALI KE DASHBOARD -->
<a href="dashboard.php" class="nav-btn">
⮜ Kembali ke Dashboard
</a>

<h1>LAPORAN PROGRES MONITORING TANAMAN RUMAH ORANGE</h1>
<p style="text-align:center;">
Sistem Monitoring Suhu Tanah, Penyiraman dan Pemupukan Otomatis
</p>

<hr>

<div class="info">
<b>Tanggal Cetak :</b> <?= date('d-m-Y H:i:s') ?> WIB<br>
<b>Lokasi :</b> Rumah Orange<br>
<b>Google Maps :</b>
<a href="https://maps.app.goo.gl/tCSBR4y9PzRNEFne8" target="_blank">
Rumah Orange
</a>
</div>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Waktu (WIB)</th>
            <th>Suhu (°C)</th>
            <th>Kelembaban (%)</th>
            <th>Status Penyiraman</th>
            <th>Status Pemupukan</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; foreach ($data as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= date('d-m-Y H:i:s', strtotime($row['waktu'])) ?></td>
            <td><?= $row['suhu'] ?></td>
            <td><?= $row['kelembaban'] ?></td>
            <td><?= $row['penyiraman'] ?></td>
            <td><?= $row['pemupukan'] ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<br><br>

<p>
<b>Kesimpulan:</b><br>
Berdasarkan data monitoring real-time, sistem mampu memantau kondisi suhu dan
kelembaban tanah secara berkala serta mengendalikan proses penyiraman dan
pemupukan secara otomatis sesuai kebutuhan tanaman.
</p>

<button onclick="window.print()">Cetak PDF</button>

</body>
</html>
