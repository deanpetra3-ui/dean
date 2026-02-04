<?php 
include 'koneksi_dean.php';
 
$id_nilai = $_GET['id_nilai_dean'];
 
mysqli_query($conn,"delete from nilai_dean where id_nilai_dean='$id_nilai'");
 
header("location:nilai_dean.php");
 
?>