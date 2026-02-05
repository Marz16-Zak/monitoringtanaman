<?php
header("Content-Type: application/json; charset=utf-8");

$url = "https://api.bmkg.go.id/publik/prakiraan-cuaca?adm4=31.71.01.1001";

$context = stream_context_create([
    "http" => [
        "method" => "GET",
        "timeout" => 15
    ],
    "ssl" => [
        "verify_peer" => false,
        "verify_peer_name" => false
    ]
]);

$response = @file_get_contents($url, false, $context);

if ($response === false) {
    echo json_encode([
        "error" => "Gagal mengambil data BMKG"
    ]);
    exit;
}

$data = json_decode($response, true);

if (!isset($data["data"][0]["cuaca"][0][0])) {
    echo json_encode([
        "error" => "Struktur data BMKG tidak valid"
    ]);
    exit;
}

$cuaca = $data["data"][0]["cuaca"][0][0];

echo json_encode([
    "kondisi"    => $cuaca["weather_desc"] ?? "-",
    "suhu"       => $cuaca["t"] ?? "-",
    "kelembaban" => $cuaca["hu"] ?? "-",
    "angin"      => $cuaca["ws"] ?? "-",
    "waktu"      => $cuaca["local_datetime"] ?? "-"
]);
