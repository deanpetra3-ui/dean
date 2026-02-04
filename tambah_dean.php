<?php
include 'koneksi_dean.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Nilai</title>
    <link rel="stylesheet" href="22.css">
</head>
<body>
    <center>
    <div class="container">
    <form action="" method="POST">
        <table>
            <tr>
                <h2>Tambah Data Nilai</h2>
            </tr>
            <tr>
                <th>Nis:</th>
                <td><select class="input" name="nisdean">
                    <option value="">-- Pilih Siswa --</option>
                    <?php 
                        $datasiswa = mysqli_query($conn, "SELECT * FROM siswa_dean");
                        while($s = mysqli_fetch_array($datasiswa)) {
                            echo "<option value='".$s['nis_dean']."'>".$s['nama_dean']."</option>";
                        }
                        ?>
                </select>
                </td>
            </tr>
            <tr>
                <th>ID Mapel:</th>
                <td><select name="id_mapeldean">
                    <option value="">-- Pilih Mapel --</option>
                    <?php
                    $datamapel = mysqli_query($conn, "SELECT * FROM mapel_dean");
                    while($m = mysqli_fetch_array($datamapel)){
                        echo "<option value='".$m['id_mapel_dean']."'>".$m['nama_mapel_dean']."</option>";
                    }
                    ?>
                </select></td>
            </tr>
            <tr>
                <th>Nilai Tugas:</th>
                <td><input type="number" name="tugasdean" placeholder="Masukan Nilai Harian" required></td>
            </tr>
            <tr>
                <th>Nilai UTS:</th>
                <td><input type="number" name="utsdean" placeholder="Masukkan Nilai UTS" required></td>
            </tr>
            <tr>
                <th>Nilai UAS:</th>
                <td><input type="number" name="uasdean" placeholder="Masukkan Nilai UAS" required></td>
            </tr>
            <tr>
                <th>Semester:</th>
                <td><select name="semesterdean">
                    <option value="1">1</option>
                    <option value="2">2</option>
                </select></td>
            </tr>
            <tr>
                <th>Tahun Ajaran:</th>
                <td><select name="tadean">
                    <option value="2024/2025">2024/2025</option>
                    <option value="2025/2026">2025/2026</option>
                    <option value="2026/2027">2026/2027</option>
                </select></td>
            </tr>
        </table>
        <br><button type="submit" name="deansimpan" class="button">Simpan</button><br><br>
        <a href="nilai_dean.php" class="a">&larr; Kembali ke daftar nilai</a>
    </form>
    </div>
    </center>
    <?php
    $query = mysqli_query($conn, 
    "SELECT id_nilai_dean FROM nilai_dean
    ORDER BY id_nilai_dean DESC LIMIT 1");
    $data = mysqli_fetch_assoc($query);
    if ($data) {
        $no = (int) substr($data['id_nilai_dean'],2,3);
        $no++;
    } else {
        $no = 1;
    }
    $id_nilai = "NL" . str_pad($no,3,"0", STR_PAD_LEFT);
    //str_pad(string,panjang,karakter,arah)

    if (isset($_POST['deansimpan'])){
        //$id_nilai = $_POST['id_nilai'];
        $nisdean = $_POST['nisdean'];
        $id_mapeldean = $_POST['id_mapeldean'];
        $nilaitugasdean = $_POST['tugasdean'];
        $nilaiutsdean = $_POST['utsdean'];
        $nilaiuasdean = $_POST['uasdean'];
        $nadean = ($nilaitugasdean + $nilaiutsdean + $nilaiuasdean) / 3;
        $deskdean = ($_POST['deskdean']);
        $semesterdean = $_POST['semesterdean'];
        $tadean = $_POST['tadean'];
                if ($nadean>=85) {
            $deskdean="Sangat Baik";

        } else if ($nadean >75) {
            $deskdean="Baik";
        } else {
            $deskdean="Buruk";
        }   

        $cekdean = mysqli_query($conn, "SELECT * FROM nilai_dean WHERE id_nilai_dean='$id_nilai'");
        if (mysqli_num_rows($cekdean) > 0) {
            echo "<script>alert('Nilai Siswa tersebut sudah terdaftar, silakan isi dengan Siswa lain!');
            window.location='tambah_dean_raport.php';</script>";
        } else {
            $sql = "INSERT INTO nilai_dean (id_nilai_dean, nis_dean,id_mapel_dean, nilai_tugas_dean, nilai_uts_dean, nilai_uas_dean, nilai_akhir_dean, deskripsi_dean, semester_dean, tahun_ajaran_dean) VALUES ('$id_nilai', '$nisdean', '$id_mapeldean', '$nilaitugasdean', '$nilaiutsdean', '$nilaiuasdean', '$nadean', '$deskdean', '$semesterdean', '$tadean')";
            if (mysqli_query($conn,$sql)) {
                echo "<script>alert('Data Berhasil Disimpan!');
                window.location='nilai_dean.php';</script>";
            } else {
                echo "<script>alert('Data Gagal Disimpan!');
                window.location='tambah_dean.php';</script>";
            }
        }
    }
    ?>
</body>
</html>