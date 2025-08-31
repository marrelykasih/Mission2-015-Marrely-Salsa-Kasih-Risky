<?php
$host = "localhost"; 
$user = "root";
$pass = "";
$db = "mahasiswa"; // nama dtabes samain kayak yg di phpmyadmin

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn){
    die("koneksi gagal :" . mysqli_connect_error());
}
?>
