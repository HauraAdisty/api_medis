<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

header('Content-Type: application/json');

// Header ini cukup untuk koneksi, biarkan file utama (login/register) yang mengatur header lengkap
header("Content-Type: application/json; charset=UTF-8");


$host = "db";        // Pastikan ini benar. Biasanya 'localhost' jika tidak menggunakan Docker.
$db   = "uts_microservices_haura";
$user = "userku";
$pass = "passku";

$con = new mysqli($host, $user, $pass, $db);

// --- PERBAIKAN UTAMA DI SINI ---
// Cek jika koneksi gagal
if ($con->connect_error) {
    
    // 1. Buat respon error dalam format JSON
    $error_response = [
        'isSuccess' => false,
        'message' => 'Koneksi ke database gagal: ' . $con->connect_error
    ];
    
    // 2. Cetak respon JSON tersebut
    echo json_encode($error_response);
    
    // 3. Hentikan skrip agar tidak ada kode lain yang berjalan
    exit();
}

// Jika koneksi berhasil, skrip akan lanjut ke file yang memanggilnya (add_pegawai.php, etc.)
?>
