<?php
include "../auth/cek_session.php"; 
include "../config/koneksi.php"; 
?> 
 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Data Guru</title> 
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css"> 
</head> 
<body> 
<?php include "../layout/header.php"; ?>
<div class="container mt-4"> 
    <h3>Data Guru</h3> 
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Guru</a> 
    
 
    <div class="table-responsive"> 
    <table class="table table-bordered table-striped table-sm"> 
        <thead class="table-dark"> 
            <tr> 
                <th>No</th> 
                <th>NIP</th> 
                <th>Nama Guru</th> 
                <th>Tempat / Tgl Lahir</th> 
                <th>JK</th> 
                <th>Alamat</th> 
                <th>No. HP</th> 
                <th>Pend. Akhir</th> 
                <th>Aksi</th> 
            </tr> 
        </thead> 
        <tbody> 
        <?php 
        $no = 1; 
        $query = mysqli_query($conn, "SELECT * FROM guru ORDER BY nama_guru"); 
        while ($row = mysqli_fetch_assoc($query)) { 
            $jk = $row['jenkel'] === 'P' ? 'Perempuan' : ($row['jenkel'] === 'L' ? 'Laki-laki' : '-'); 
            $tgl = $row['tgl_lahir'] ? date('d/m/Y', strtotime($row['tgl_lahir'])) : ''; 
            $ttl = trim(($row['tempat_lahir'] ?? '') . ($tgl ? ', ' . $tgl : '')); 
        ?> 
            <tr> 
                <td><?= $no++ ?></td> 
                <td><?= htmlspecialchars($row['nip'] ?? '') ?></td> 
                <td><?= htmlspecialchars($row['nama_guru'] ?? '') ?></td> 
                <td><?= htmlspecialchars($ttl ?: '-') ?></td> 
                <td><?= $jk ?></td> 
                <td><?= htmlspecialchars($row['alamat'] ?? '') ?></td> 
                <td><?= htmlspecialchars($row['no_hp'] ?? '') ?></td> 
                <td><?= htmlspecialchars($row['pend_akhir'] ?? '') ?></td> 
                <td> 
                    <a href="edit.php?id=<?= urlencode($row['nip']) ?>" class="btn btn-warning btn-sm">Edit</a> 
                    <a href="hapus.php?id=<?= urlencode($row['nip']) ?>" 
                       onclick="return confirm('Hapus data?')" class="btn btn-danger btn-sm">Hapus</a> 
                </td> 
            </tr> 
        <?php } ?> 
        </tbody> 
    </table> 
    </div> 
</div> 
</body> 
</html> 
