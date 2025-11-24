<?php 

$database_hostname = "localhost";
$database_username = "root";
$database_password = "";
$database_name = "project2_uts";
$database_port = "3306";

try {
    $conn = new PDO("
    mysql:host=$database_hostname;
    port=$database_port;
    dbname=$database_name", 
    $database_username, 
    $database_password);
    // set the PDO error mode to exception
    
    // echo "Connected successfully"; 
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}















?>