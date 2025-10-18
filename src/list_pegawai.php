<?php
// File: list_pegawai.php

include 'index.php';

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $sql = "SELECT id, name, role, phone, email FROM pegawai ORDER BY name ASC";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        $pegawai_list = [];
        while ($row = $result->fetch_assoc()) {
            $pegawai_list[] = $row;
        }
        $response = [
            'isSuccess' => true,
            'message' => 'Data pegawai berhasil diambil',
            'data' => $pegawai_list
        ];
    } else {
        $response = [
            'isSuccess' => true,
            'message' => 'Tidak ada data pegawai',
            'data' => []
        ];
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