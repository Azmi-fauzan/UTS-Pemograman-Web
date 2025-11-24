<?php
require_once __DIR__ . '/../koneksi/connection.php';

$id = $_POST['id'];

try {
  
$sql = "DELETE FROM `data_produk_kipas_angin` WHERE `id` =?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);

echo"Data Berhasil Dihapus";

 }catch(PDOException $e) {
    echo "Tidak dapat Memuat Basis Data: " . $e->getMessage();
}

?>