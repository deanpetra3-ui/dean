<?php
$serverdean = "localhost";
$userdean = "root";
$passworddean = "";
$databasedean = "db_rapor" ;

$conn = new mysqli ($serverdean, $userdean, $passworddean, $databasedean);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>