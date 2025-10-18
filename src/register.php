<?php
// File: register.php

include 'index.php'; 

// Memeriksa apakah metode request adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Mengambil data dari body request
    $username = $_POST['nama_lengkap'];
    $email = $_POST['email'];
    $nama_lengkap = $_POST['username'];
    $password = $_POST['password'];
    

    // Validasi input dasar
    if (empty($username) || empty($email) || empty($password) || empty($nama_lengkap)) {
        $response = [
            'isSuccess' => false,
            'message' => 'Semua field wajib diisi!',
            'data' => null
        ];
    } else {
        // Mengamankan password dengan hashing
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Menyiapkan query untuk memasukkan data
        $sql = "INSERT INTO users (username, email, password, nama_lengkap) VALUES (?, ?, ?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ssss", $username, $email, $hashed_password, $nama_lengkap);

        // Menjalankan query dan memberikan response
        if ($stmt->execute()) {  
            $registered_data = [
                'username' => $username,
                'email' => $email,
                'nama_lengkap' => $nama_lengkap,
                'password' => $password
            ];

            // 2. Masukkan array tersebut ke dalam kunci 'data' pada response
            $response = [
                'isSuccess' => true,
                'message' => 'Registrasi berhasil!',
                'data' => $registered_data
            ];
            
            // =================== PERUBAHAN SELESAI DI SINI ===================
        } else {
            // Cek jika ada duplikasi username/email
            if ($con->errno == 1062) {
                $response = [
                    'isSuccess' => false,
                    'message' => 'Username atau Email sudah terdaftar!',
                    'data' => null
                ];
            } else {
                $response = [
                    'isSuccess' => false,
                    'message' => 'Registrasi gagal: ' . $stmt->error,
                    'data' => null
                ];
            }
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