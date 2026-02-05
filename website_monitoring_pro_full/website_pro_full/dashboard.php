<?php
session_start();
if (!isset($_SESSION['login'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Smart Garden Dashboard</title>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/*RESET & GLOBAL*/
* {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    margin: 0;
    background: linear-gradient(135deg, #E8F5E9, #C8E6C9);
    min-height: 100vh;
}

/*HEADER*/
header {
    position: relative;
    background: linear-gradient(to right, #2E7D32, #66BB6A);
    color: white;
    padding: 20px 15px;
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    letter-spacing: 1px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

/* TOMBOL LOGOUT */
.logout-btn {
    position: absolute;
    top: 18px;
    right: 20px;
    background: #E53935;
    color: white;
    padding: 8px 18px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
}

.logout-btn:hover {
    background: #C62828;
}

/*LAYOUT UTAMA*/
.container {
    max-width: 1100px;
    margin: 30px auto;
    padding: 0 15px;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 25px;
}

/*CARD*/
.card {
    background: white;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    position: relative;
    overflow: hidden;
}

.card::before {
    content: "🌿";
    position: absolute;
    top: -10px;
    right: 15px;
    font-size: 45px;
    opacity: 0.2;
}

.title {
    font-size: 18px;
    font-weight: bold;
    color: #2E7D32;
    margin-bottom: 15px;
    border-bottom: 2px solid #C8E6C9;
    padding-bottom: 8px;
}

p {
    margin: 8px 0;
    font-size: 15px;
    color: #333;
}

strong {
    color: #1B5E20;
}

/*FORM & BUTTON*/
select {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-top: 10px;
}

.btn {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    border: none;
    border-radius: 10px;
    background: #4CAF50;
    color: white;
    font-size: 15px;
    cursor: pointer;
    transition: 0.3s;
    text-decoration: none;
    display: inline-block;
    text-align: center;
}

.btn:hover {
    background: #388E3C;
}

.btn.danger {
    background: #E53935;
}

.btn.danger:hover {
    background: #C62828;
}

hr {
    border: none;
    border-top: 1px dashed #ccc;
    margin: 15px 0;
}

/*MEDIA & CHART*/
img {
    max-width: 100%;
    height: auto;
}

canvas {
    margin-top: 10px;
}

/*RESPONSIVE*/
@media (max-width: 768px) {
    header {
        font-size: 16px;
        padding-top: 55px;
    }

    .logout-btn {
        top: 10px;
        right: 10px;
        font-size: 12px;
        padding: 6px 14px;
    }

    .card {
        padding: 20px;
    }
}

@media (max-width: 480px) {
    body {
        font-size: 14px;
    }

    .title {
        font-size: 16px;
    }
}
</style>
</head>

<body>

<header>
🌱 WEBSITE MONITORING SUHU TANAH PENYIRAMAN DAN PEMUPUKAN OTOMATIS DI RUMAH ORANGE 🌱
<a href="logout.php" class="logout-btn" onclick="return confirm('Yakin ingin keluar?')">
⮞ Keluar
</a>
</header>

<div class="container">

    <!-- STATUS ALAT -->
    <div class="card">
        <div class="title">Status Alat</div>
        <p>Status Koneksi:
            <strong id="deviceStatus">Tidak Terhubung</strong>
        </p>
    </div>

    <!-- PROFIL TANAMAN -->
    <div class="card">
        <div class="title">Profil Tanaman</div>

        <label><strong>Pilih Jenis Tanaman</strong></label>
        <select id="tanaman">
            <option value="">-- Pilih Tanaman --</option>
            <option value="hanjuang">Hanjuang (Andong)</option>
            <option value="zinnia">Bunga Zinnia</option>
            <option value="aglaonema">Aglaonema Merah</option>
            <option value="lidah_mertua">Lidah Mertua</option>
        </select>

        <img id="gambarTanaman"
             style="display:none;
                    width:100%;
                    height:200px;
                    object-fit:cover;
                    border-radius:12px;
                    margin-top:15px;">

        <div id="keteranganTanaman" style="margin-top:15px; line-height:1.6;"></div>
    </div>

    <!-- CUACA -->
    <div class="card">
        <div class="title">Prakiraan Cuaca (BMKG)</div>
        <p><strong>Kondisi:</strong> <span id="cuaca">-</span></p>
        <p><strong>Suhu:</strong> <span id="suhuCuaca">-</span> °C</p>
        <p><strong>Kelembaban:</strong> <span id="kelembabanCuaca">-</span> %</p>
        <p><strong>Kecepatan Angin:</strong> <span id="angin">-</span> km/jam</p>
        <p><strong>Waktu Prakiraan:</strong> <span id="waktuCuaca">-</span></p>
    </div>

    <!-- KONTROL RELAY -->
    <div class="card">
        <div class="title">Kontrol Relay</div>
        <button class="btn" onclick="relayControl('relay1',1)">💧 Penyiraman ON</button>
        <button class="btn danger" onclick="relayControl('relay1',0)">💧 Penyiraman OFF</button>
        <hr>
        <button class="btn" onclick="relayControl('relay2',1)">🌱 Pemupukan ON</button>
        <button class="btn danger" onclick="relayControl('relay2',0)">🌱 Pemupukan OFF</button>
    </div>

    <!-- MONITORING -->
    <div class="card">
        <div class="title">Monitoring Realtime</div>
        <canvas id="chartSensor" height="120"></canvas>
    </div>

    <!-- RIWAYAT -->
    <div class="card">
        <div class="title">Riwayat Penyiraman & Pemupukan</div>
        <ul id="logList"></ul>
        <a href="laporan.php" target="_blank" class="btn">🖨️ Cetak Laporan PDF</a>
    </div>

</div>

<script src="script.js" defer></script>
<script src="charts.js" defer></script>

</body>
</html>
