<?php
$host = 'localhost';
$user = 'root'; 
$pass = '';
$dbname = 'dbkrs';
$port ='3307'; //tambahkan var port jika port pernah diubah dan sesuaikan portnya
$conn = new mysqli($host, $user, $pass, $dbname, $port);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>