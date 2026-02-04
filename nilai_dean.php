<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
  table {
    font-family: Arial, Helvetica, sans-serif;
    border-collapse: collapse;
    width: 100%;
  }

  td,
  th {
    border: 1px solid #ddd;
    padding: 8px;
  }

  tr:hover {
    background-color: rgb(236, 236, 236);
  }

  th {
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: left;
    background-color: #ddd;
    color: black;
  }

  h2 {
    text-align: center;
  }

  .button {
    background-color: rgb(113, 43, 241);
    border: none;
    color: white;
    padding: 3px 15px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;
  }

  .button:hover {
    background-color: rgb(0, 247, 255);
  }

  .button1 {
    background-color: rgb(247, 88, 60);
    border: none;
    color: white;
    padding: 15px 32px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;
  }

  .button1:hover {
    background-color: rgb(247, 49, 0);
  }

  .button2 {
    background-color: rgb(247, 48, 41);
    border: none;
    color: white;
    padding: 3px 15px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;
  }

  .button2:hover {
    background-color: rgb(245, 0, 0);
  }
  .button3 {
    background-color: rgb(147, 41, 247);
    border: none;
    color: white;
    padding: 3px 15px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 4px 2px;
    cursor: pointer;
  }

  .button3:hover {
    background-color: rgb(132, 0, 255);
  }
</style>
<center>
  <br>
<h1>Data Nilai Siswa</h1>
</center>
<a href="tambah_dean.php" class="button1">+ Tambah Data </a>
<center>
<body>
    	<table border="1">
		<tr>
            <th>Id Nilai</th>
            <th>NIS</th>
            <th>Id Mapel</th>
            <th>Nilai<br> Tugas</th>
            <th>Nilai<br> Uts</th>
            <th>Nilai<br> Uas</th>
            <th>Nilai<br> Akhir</th>
            <th>Deskripsi</th>
            <th>Semester</th>
            <th>Tahun Ajaran</th>
            <th>OPSI</th>


		</tr>
    <form method="GET">
    <input type="text" name="keyword" placeholder="Cari nama">
    <select name="kategori">
        <option value="">Semester</option>
        <option value="Semester">Ganjil</option>
        <option value="Semester">Genap</option>
    </select>
       <a href="nilai_dean.php" class="button2"> filter </a> 
</form>

		<?php 

$keyword  = filter_input(INPUT_GET, 'keyword', FILTER_SANITIZE_SPECIAL_CHARS);
$kategori = filter_input(INPUT_GET, 'kategori', FILTER_SANITIZE_SPECIAL_CHARS);

// Contoh data
$data = [
    ['nama' => 'semester', 'kategori' => 'Ganjil'],
    ['nama' => 'semester', 'kategori' => 'Genap'],
    
];

// Proses filter
$hasil = array_filter($data, function ($item) use ($keyword, $kategori) {
    if ($keyword && stripos($item['nama'], $keyword) === false) {
        return false;
    }
    if ($kategori && $item['kategori'] !== $kategori) {
        return false;
    }
    return true;
});

// Tampilkan hasil
foreach ($hasil as $row) {
    echo $row['nama'] . ' - ' . $row['kategori'] . '<br>';
}











		include 'koneksi_dean.php';
		$data = mysqli_query($conn,"SELECT nilai_dean.id_nilai_dean, siswa_dean.nama_dean, mapel_dean.nama_mapel_dean,
     mapel_dean.kkm_dean, nilai_dean.nilai_tugas_dean, nilai_dean.nilai_uts_dean, nilai_dean.nilai_uas_dean,
      nilai_dean.nilai_akhir_dean, nilai_dean.deskripsi_dean, nilai_dean.semester_dean, nilai_dean.tahun_ajaran_dean
       FROM nilai_dean INNER JOIN siswa_dean ON nilai_dean.nis_dean = siswa_dean.nis_dean INNER JOIN mapel_dean ON 
       mapel_dean.id_mapel_dean = nilai_dean.id_mapel_dean ;");
		while($d = mysqli_fetch_array($data)){
			?>
			<tr>
                <td><?php echo $d['id_nilai_dean']; ?></td>
                <td><?php echo $d['nama_dean']; ?></td>
                <td><?php echo $d['nama_mapel_dean']; ?></td>
                <td><?php echo $d['nilai_tugas_dean']; ?></td>
                <td><?php echo $d['nilai_uts_dean']; ?></td>
                <td><?php echo $d['nilai_uas_dean']; ?></td>
                <td><?php echo $d['nilai_akhir_dean']; ?></td>
                <td><?php echo $d['deskripsi_dean']; ?></td>
                <td><?php echo $d['semester_dean']; ?></td>
                <td><?php echo $d['tahun_ajaran_dean']; ?></td>
                <td>
                  <a href="edit_dean.php?id_nilai_dean=<?php echo $d['id_nilai_dean']; ?>" class="button">EDIT</a>
		<a href="hapus_dean.php?id_nilai_dean=<?=$d['id_nilai_dean']; ?>" class="button2" onclick="return confirm('Apa Anda Yakin Akan Menghapus Data Ini?')">Hapus</a>
          <a href="lihatnilai_dean.php?id_nilai_dean=<?php echo $d['id_nilai_dean']; ?>" class="button3">Lihat</a>
        </td>
			</tr>
            
			<?php 
            
		}
		?>
       
        <a href="cetak_semua_dean.php" class="button2"> Cetak Semua </a> 
	</table>
    </center>
</body>
</html>