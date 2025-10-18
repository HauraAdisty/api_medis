<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Header wajib untuk komunikasi
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'index.php'; 
$response = array(); 

if (!$con) {
    $response['isSuccess'] = false;
    $response['message'] = "Koneksi ke database gagal. Periksa file index.php";
    echo json_encode($response);
    exit(); 
}

// --- PERBAIKAN 1: Baca raw input JSON, BUKAN $_POST ---
$data = json_decode(file_get_contents("php://input"));
// ----------------------------------------------------

// Cek parameter dari objek $data, bukan $_POST
if (isset($data->name) && isset($data->role) && isset($data->phone) && isset($data->email) && isset($data->department)) {

    // Ambil data dari objek $data
    $name = $data->name;
    $role = $data->role;
    $phone = $data->phone;
    $email = $data->email;
    $department = $data->department;

    $sql = "INSERT INTO pegawai (name, role, phone, email, department) VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $con->prepare($sql);

    if ($stmt === false) {
        $response['isSuccess'] = false;
        $response['message'] = "Prepare statement gagal: " . $con->error;
    } else {
        // --- PERBAIKAN 2: bind_param harus punya 5 string ("sssss") dan 5 variabel ---
        $stmt->bind_param("sssss", $name, $role, $phone, $email, $department);
        // -------------------------------------------------------------------------

        if ($stmt->execute()) {
            $response['isSuccess'] = true;
            $response['message'] = "Data Berhasil Disimpan";
        } else {
            $response['isSuccess'] = false;
            $response['message'] = "Gagal Menyimpan Data: " . $stmt->error;
        }
        $stmt->close();
    }

} else {
    $response['isSuccess'] = false;
    $response['message'] = "Parameter JSON tidak lengkap. Pastikan semua field dikirim.";
}

$con->close();
echo json_encode($response);
?>
