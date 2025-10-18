<?php
error_reporting(0);
ini_set('display_errors', 0);

// Header wajib untuk komunikasi
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// File: login.php
include 'index.php'; // Ini harus berisi koneksi database $con

$response = array(); // Inisialisasi $response

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $response = [
            'isSuccess' => false,
            'message' => 'Email dan password wajib diisi!',
            'data' => null
        ];
    } else {
        $sql = "SELECT id, username, nama_lengkap, password FROM users WHERE email = ? LIMIT 1";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // --- PERBAIKAN UTAMA DI SINI ---
            // Gunakan password_verify() untuk membandingkan password dengan hash dari database.
            if (password_verify($password, $user['password'])) {
                
                // Sukses, hapus password dari data sebelum dikirim
                unset($user['password']); 
                
                // Konversi ID ke integer agar aman
                $user['id'] = (int)$user['id'];

                $response = [
                    'isSuccess' => true,
                    'message' => 'Login berhasil!',
                    'data' => $user
                ];
            } else {
                // Jika password_verify gagal
                $response = [
                    'isSuccess' => false,
                    'message' => 'Password salah!',
                    'data' => null
                ];
            }
        } else {
            $response = [
                'isSuccess' => false,
                'message' => 'Email tidak ditemukan!',
                'data' => null
            ];
        }
        $stmt->close();
    }
} else {
    $response = [
        'isSuccess' => false,
        'message' => 'Metode request tidak valid!',
        'data' => null
    ];
}

$con->close();
echo json_encode($response);
?>
