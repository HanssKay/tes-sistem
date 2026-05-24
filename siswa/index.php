<?php
include "../auth/cek_session.php"; 
include "../config/koneksi.php";
?> 
 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Data Siswa</title> 
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css"> 
</head> 
<body> 
<?php include "../layout/header.php"; ?>
<div class="container mt-4"> 
    <h3>Data Siswa</h3> 
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Siswa</a> 
    
 
    <div class="table-responsive"> 
    <table class="table table-bordered table-striped table-sm"> 
         <thead class="table-dark"> 
            <tr> 
                <th>No</th> 
                <th>NISN</th> 
                <th>Nama Siswa</th> 
                <th>Tempat Lahir</th> 
                <th>Tanggal Lahir</th> 
                <!-- <th>Jenis Kelamin</th>  -->
                <th>Alamat</th> 
                <th>No HP</th> 
                <th>Kompetensi</th>  
                <th>Aksi</th> 
            </tr> 
        </thead> 
        <tbody> 
        <?php 
        $no = 1; 
        $query = mysqli_query($conn, "
            SELECT s.*, k.nama_kompetensi 
            FROM siswa s 
            LEFT JOIN kompetensi k ON s.kd_kompetensi = k.kd_kompetensi
        "); 
        if($query) {
            while ($row = mysqli_fetch_assoc($query)) { 
            ?> 
                <tr> 
                    <td><?= $no++ ?></td> 
                    <td><?= $row['nis'] ?></td> 
                    <td><?= $row['nama_siswa'] ?></td> 
                    <td><?= $row['tempat_lahir'] ?></td> 
                    <td><?= $row['tgl_lahir'] ?></td> 
                    <!-- <td><?= $row['jenkel'] ?></td>  -->
                    <td><?= $row['alamat'] ?></td> 
                    <td><?= $row['no_telepon'] ?></td> 
                    <td><?= isset($row['nama_kompetensi']) ? $row['nama_kompetensi'] : $row['kd_kompetensi'] ?></td> 
                    <td> 
                        <a href="edit.php?id=<?= $row['nis'] ?>" class="btn btn-warning btn-sm">Edit</a> 
                        <a href="hapus.php?id=<?= $row['nis'] ?>" 
                           onclick="return confirm('Hapus data?')" 
                           class="btn btn-danger btn-sm">Hapus</a> 
                    </td> 
                </tr> 
            <?php } 
        } else {
            echo "<tr><td colspan='10' class='text-center'>Data belum ada atau struktur tabel berbeda. (Error: " . mysqli_error($conn) . ")</td></tr>";
        }
        ?> 
        </tbody> 
    </table> 
    </div>
</div> 
</body> 
</html>
