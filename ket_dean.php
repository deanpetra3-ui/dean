<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="22.css">
</head>
<body>
    <center>
    <div class="container">
    <?php
        include 'koneksi_dean.php';
        $nilai = $_GET['id_nilai_dean'];
        $datanilai = mysqli_query($conn, "SELECT * FROM nilai_dean WHERE id_nilai_dean='$nilai'");
        $datasiswa = mysqli_query($conn, "SELECT * FROM siswa_dean");
        $datamapel = mysqli_query($conn, "SELECT * FROM mapel_dean");
        while ($dn = mysqli_fetch_array($datanilai)) {
    ?>
    <form action="" method="POST">
        <table>
            <tr>
                <h2>Edit Data Nilai</h2>
            </tr>
            <tr>
                <td>ID Nilai:</td>
                <td> <input class="input" readonly type="text" name="id_nilaidean" value="<?php echo $dn['id_nilai_dean']?>" required></td>
            </tr>
            <tr>
                <td>NIS:</td>
                <td> <input class="input" readonly type="text" name="nisdean" value="<?php echo $dn['nis_dean']?>" required></td>
            </tr>
            <tr>
                <td>Mapel:</td>
                <td> <input class="input" readonly type="text" name="mapeldean" value="<?php echo $dn['id_mapel_dean']?>" required></td>
            </tr>
            <tr>
                <td>Nilai Tugas:</td>
                <td><input class="input" type="number" name="tugasdean" placeholder="Masukan Nilai Tugas" value="<?php echo $dn['nilai_tugas_dean']?>" required></td>
            </tr>
            <tr>
                <td>Nilai UTS:</td>
                <td><input class="input" type="number" name="utsdean" placeholder="Masukkan Nilai UTS" value="<?php echo $dn['nilai_uts_dean']?>" required></td>
            </tr>
            <tr>
                <td>Nilai UAS:</td>
                <td><input class="input" type="number" name="uasdean" placeholder="Masukkan Nilai UAS" value="<?php echo $dn['nilai_uas_dean']?>" required></td>
            </tr>
            <tr>
                <td>Deskripsi:</td>
                <td><input class="input" type="text" name="deskdean" placeholder="Masukkan Deskripsi" value="<?php echo $dn['deskripsi_dean']?>" required></td>
            </tr>
            <tr>
                <td>Semester:</td>
                <td><input class="input" type="text" name="semesterdean" placeholder="Masukkan Semester" value="<?php echo $dn['semester_dean']?>" required></td>
            </tr>
            <tr>
                <td>Tahun Ajaran:</td>
                <td><input class="input" type="date" name="tahundean" placeholder="Masukkan Tahun Ajaran" value="<?php echo $dn['tahun_ajaran_dean']?>" required></td>
            </tr>
        </table>
            <br><button type="submit" name="deanupdate" class="button">Update</button><br><br>
            <a href="nilai_dean.php" class="a">&larr; kembali ke daftar nilai</a>
        
    </form>
    <?php
        }
    ?>
    </div>
    </center>
    <?php 
        include 'koneksi_dean.php';
        if (isset($_POST['deanupdate'])) {
            $id_nilaidean = $_POST['id_nilaidean'];
            $nisdean = $_POST['nisdean'];
            $id_mapeldean = $_POST['mapeldean'];
            $tugasdean = $_POST['tugasdean'];
            $utsdean = $_POST['utsdean'];
            $uasdean = $_POST['uasdean'];
            $nadean = ($tugasdean + $utsdean + $uasdean) / 3;
            $deskdean = $_POST['deskdean'];
            $semesterdean = $_POST['semesterdean'];
            $tadean = $_POST['tahundean'];


            $updatedean = "UPDATE nilai_dean SET id_nilai_dean='$id_nilaidean', nis_dean='$nisdean', id_mapel_dean='$id_mapeldean', nilai_tugas_dean='$tugasdean', nilai_uts_dean='$utsdean', nilai_uas_dean='$uasdean', nilai_akhir_dean='$nadean', deskripsi_dean='$deskdean',semester_dean='$semesterdean',tahun_ajaran_dean='$tadean'
                WHERE id_nilai_dean='$id_nilaidean'";
            if (mysqli_query($conn, $updatedean)) {
                echo "<script>alert('Data Berhasil Diupdate!');
                    window.location='nilai_dean.php';</script>";
            }
            exit;
        }
    ?>
</body>
</html>