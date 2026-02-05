<?php
include "koneksi.php";

$relay = $_POST['relay'] ?? '';
$state = $_POST['state'] ?? '';

if ($relay !== '') {

    // Website TIDAK boleh kontrol relay2
    if ($relay === 'relay2') {
        http_response_code(403);
        exit;
    }

    mysqli_query(
        $conn,
        "INSERT INTO relay_command (relay, state, source)
         VALUES ('$relay', '$state', 'web')"
    );
}
