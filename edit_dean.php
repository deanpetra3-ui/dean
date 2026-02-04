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
                <td> <input readonly type="text" name="id_nilaidean" value="<?php echo $dn['id_nilai_dean']?>" required></td>
            </tr>
            <tr>
                <td>Nis:</td>
                <td>
                    <select  name="nisdean" required>
                        <option value="">-- Pilih Siswa --</option>
                        <?php 
                        mysqli_data_seek($datasiswa, 0);
                        while($ds = mysqli_fetch_array($datasiswa)) { 
                            $selected = ($ds['nis_dean'] == $dn['nis_dean']) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $ds['nis_dean']; ?>" <?php echo $selected; ?>>
                                <?php echo $ds['nama_dean']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>ID Mapel:</td>
                <td>
                    <select name="mapeldean" required>
                        <option value="">-- Pilih Guru --</option>
                        <?php 
                        mysqli_data_seek($datamapel, 0);
                        while($dm = mysqli_fetch_array($datamapel)) { 
                            $selected = ($dm['id_mapel_dean'] == $dn['id_mapel_dean']) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $dm['id_mapel_dean']; ?>" <?php echo $selected; ?>>
                                <?php echo $dm['nama_mapel_dean']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Nilai Tugas:</td>
                <td><input type="number" name="tugasdean" placeholder="Masukan Nilai Tugas" value="<?php echo $dn['nilai_tugas_dean']?>" required></td>
            </tr>
            <tr>
                <td>Nilai UTS:</td>
                <td><input type="number" name="utsdean" placeholder="Masukkan Nilai UTS" value="<?php echo $dn['nilai_uts_dean']?>" required></td>
            </tr>
            <tr>
                <td>Nilai UAS:</td>
                <td><input type="number" name="uasdean" placeholder="Masukkan Nilai UAS" value="<?php echo $dn['nilai_uas_dean']?>" required></td>
            </tr>
            <tr>
                <td>Semester:</td>
                <td><select name="semesterdean1">
                    <option value="1">1</option>
                    <option value="2">2</option>
                </select></td>
            </tr>
            <tr>
                <td>Tahun Ajaran:</td>
                <td><select name="tahundean">
                    <option value="2024/2025">2024/2025</option>
                    <option value="2025/2026">2025/2026</option>
                    <option value="2026/2027">2026/2027</option>
                </select></td>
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
            $semesterdean = $_POST['semesterdean1'];
            $tadean = $_POST['tahundean'];
            if ($nadean>=85) {
            $deskdean="Sangat Baik";

        } else if ($nadean >75) {
            $deskdean="Baik";
        } else {
            $deskdean="Buruk";
        }   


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