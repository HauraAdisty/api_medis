<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$host = "db";
$db   = "uts_microservices_haura";
$user = "userku"; // ganti sesuai user database kamu
$pass = "passku"; // ganti sesuai password database kamu

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die(json_encode(["isSuccess" => false, "message" => "Koneksi gagal: " . $conn->connect_error]));
}

// Ambil data dari POST
$id = $_POST['id'];

// Siapkan query DELETE
$query = $conn->prepare("DELETE FROM pegawai WHERE id = ?");
$query->bind_param("i", $id);

// Eksekusi dan respon
if ($query->execute()) {
    echo json_encode(["isSuccess" => true, "message" => "Data pegawai berhasil dihapus"]);
} else {
    echo json_encode(["isSuccess" => false, "message" => "Gagal menghapus data pegawai: " . $conn->error]);
}

$query->close();
$conn->close();
?>
