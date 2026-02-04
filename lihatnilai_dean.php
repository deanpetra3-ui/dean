<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    table.P,td,th {
    font-family: Arial, Helvetica, sans-serif;
    border-collapse: collapse;
    width: 85%;
    padding:8px;
    border:1px solid;

  }
</style>
<center>
<h1>Rapot</h1>
</center>
<body>
    <center>
    <div class="container">
    <?php
        include 'koneksi_dean.php';
        $nilaiA = $_GET['id_nilai_dean'];
        $data = mysqli_query($conn,"SELECT siswa_dean.nis_dean,siswa_dean.nama_dean, mapel_dean.nama_mapel_dean, mapel_dean.kkm_dean,
         nilai_dean.nilai_tugas_dean, nilai_dean.nilai_uts_dean, nilai_dean.nilai_uas_dean, nilai_dean.nilai_akhir_dean, nilai_dean.deskripsi_dean, 
         nilai_dean.semester_dean, nilai_dean.tahun_ajaran_dean FROM nilai_dean INNER JOIN siswa_dean ON nilai_dean.nis_dean = siswa_dean.nis_dean
          INNER JOIN mapel_dean ON mapel_dean.id_mapel_dean = nilai_dean.id_mapel_dean WHERE id_nilai_dean='$nilaiA';");
        while ($dn = mysqli_fetch_array($data)) {
    ?>
    <form action="" method="POST">
        <table class='P'>
            <tr>
                <h2></h2>
            </tr>
            <tr>
                <th>Nis:</th>
                <td><?php echo $dn['nis_dean']?></td>
            </tr>
            <tr>
                <th>Nama:</th>
                <td><?php echo $dn['nama_dean']?></td>
            </tr>
            <tr>
                <th>Semester:</th>
                <td><?php echo $dn['semester_dean']?></td>
            </tr>
            <tr>
                <th>Tahun Ajaran:</th>
                <td><?php echo $dn['tahun_ajaran_dean']?></td>
            </tr>
            <tr>
                <th>Nilai Tugas:</th>
                <td><?php echo $dn['nilai_tugas_dean']?></td>
            </tr>
            <tr>
                <th>Nilai UTS:</th>
                <td><?php echo $dn['nilai_uts_dean']?></td>
            </tr>
            <tr>
                <th>Nilai UAS:</th>
                <td><?php echo $dn['nilai_uas_dean']?></td>
            </tr>
            <tr>
                <th>Deskripsi:</th>
                <td><?php echo $dn['deskripsi_dean']?></td>
            </tr>
        </table>
        <a href="cetak_dean.php?nis=<?php echo $dn['nis_dean']; ?>" target="_blank">CETAK</a>
    </form>
    <?php
        }
    ?>
    </div>
    </center>
</body>
</html>