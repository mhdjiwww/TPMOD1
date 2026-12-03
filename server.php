<?php
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';

    if ($nama === '') {
        http_response_code(400);
        echo "Input nama tidak boleh kosong!";
        exit;
    }

    $namaAman = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
    echo "Halo, " . $namaAman . "! Selamat datang di AJAX!";
} else {
    http_response_code(405);
    echo "Metode request tidak diizinkan.";
}
?>