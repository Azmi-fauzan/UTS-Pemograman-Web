<?php

error_reporting(E_ALL);
ini_set("display_errors", 1);
echo "FILE BERJALAN<br>";

require_once __DIR__ . '/../koneksi/connection.php';


try {
  
$sql = "SELECT * FROM `data_produk_kipas_angin`";
$stmt = $conn->prepare($sql);
$stmt->execute();


$data = array();
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    array_push($data, $row);
}

echo json_encode($data);
  
  
} catch(PDOException $e) {
    echo "Tidak dapat Memuat Basis Data: " . $e->getMessage();
}






?>