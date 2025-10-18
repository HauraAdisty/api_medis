<?php
error_reporting(0);
ini_set('display_errors', 0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'index.php'; // Pastikan ini berisi koneksi $con

$response = array();

if (!$con) {
    $response['isSuccess'] = false;
    $response['message'] = "Koneksi ke database gagal.";
    echo json_encode($response);
    exit();
}

// Cek parameter sesuai model baru
if (isset($_POST['id']) && isset($_POST['name']) && isset($_POST['role']) && isset($_POST['phone']) && isset($_POST['email'])) {

    $id = $_POST['id'];
    $name = $_POST['name'];
    $role = $_POST['role'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    // PASTIKAN NAMA TABEL (misal: pegawai) DAN NAMA KOLOM (name, role, phone, email)
    // DI BAWAH INI SAMA PERSIS DENGAN DATABASE ANDA
    $sql = "UPDATE pegawai SET 
                name = ?, 
                role = ?, 
                phone = ?, 
                email = ? 
            WHERE id = ?";
    
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ssssi", $name, $role, $phone, $email, $id); // s = string, i = integer

    if ($stmt->execute()) {
        $response['isSuccess'] = true;
        $response['message'] = "Data Berhasil Diupdate";
    } else {
        $response['isSuccess'] = false;
        $response['message'] = "Gagal Mengupdate Data: " . $stmt->error;
    }
    $stmt->close();
} else {
    $response['isSuccess'] = false;
    $response['message'] = "Parameter tidak lengkap";
}

$con->close();
echo json_encode($response);
?>