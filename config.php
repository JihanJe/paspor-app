<?php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'paspor_db';

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

session_start();

// Fungsi untuk generate nomor daftar
function generateNoDaftar() {
    return 'PSP-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
}

// Fungsi untuk generate nomor antrian
function generateNoAntrian() {
    return 'ANT-' . date('Ymd') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
}

// Fungsi untuk mendapatkan hari dalam bahasa Indonesia
function getHariIndonesia($date) {
    $hari = array(
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu'
    );
    return $hari[date('l', strtotime($date))];
}
?>