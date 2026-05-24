<?php
include "../auth/cek_session.php"; 
include "../config/koneksi.php"; 
?> 
 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Tambah Guru</title> 
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css"> 
</head> 
<body> 
<?php include "../layout/header.php"; ?>
<div class="container mt-4"> 
    <h3>Tambah Guru</h3> 
 
    <form method="post"> 
        <div class="mb-3"> 
            <label>NIP</label> 
            <input type="text" name="nip" class="form-control" required maxlength="20"> 
        </div> 
 
        <div class="mb-3"> 
            <label>Nama Guru</label> 
            <input type="text" name="nama_guru" class="form-control" maxlength="100"> 
        </div> 
 
        <div class="row"> 
            <div class="col-md-6 mb-3"> 
                <label>Tempat Lahir</label> 
                <input type="text" name="tempat_lahir" class="form-control" maxlength="50"> 
            </div> 
            <div class="col-md-6 mb-3"> 
                <label>Tanggal Lahir</label> 
                <input type="date" name="tgl_lahir" class="form-control"> 
            </div> 
        </div> 
 
        <div class="mb-3"> 
            <label>Jenis Kelamin</label> 
            <select name="jenkel" class="form-select"> 
                <option value="">— pilih —</option> 
                <option value="L">Laki-laki</option> 
                <option value="P">Perempuan</option> 
            </select> 
        </div> 
 
        <div class="mb-3"> 
            <label>Alamat</label> 
            <textarea name="alamat" class="form-control" rows="3"></textarea> 
        </div> 
 
        <div class="row"> 
            <div class="col-md-6 mb-3"> 
                <label>No. HP</label> 
                <input type="text" name="no_hp" class="form-control" maxlength="15"> 
            </div> 
            <div class="col-md-6 mb-3"> 
                <label>Pendidikan Terakhir</label> 
                <input type="text" name="pend_akhir" class="form-control" maxlength="50"> 
            </div> 
        </div> 
 
        <button name="simpan" class="btn btn-success">Simpan</button> 
        <a href="index.php" class="btn btn-secondary">Kembali</a> 
    </form> 
 
<?php 
if (isset($_POST['simpan'])) { 
    $nip = mysqli_real_escape_string($conn, $_POST['nip']); 
    $nama_guru = mysqli_real_escape_string($conn, $_POST['nama_guru'] ?? ''); 
    $tempat_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir'] ?? ''); 
    $tgl_raw = trim($_POST['tgl_lahir'] ?? ''); 
    $tgl_lahir_sql = $tgl_raw !== '' ? "'" . mysqli_real_escape_string($conn, $tgl_raw) . "'" : 'NULL'; 
    $jenkel_raw = $_POST['jenkel'] ?? ''; 
    $jenkel_sql = ($jenkel_raw === 'L' || $jenkel_raw === 'P') 
        ? "'" . mysqli_real_escape_string($conn, $jenkel_raw) . "'" 
        : 'NULL'; 
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat'] ?? ''); 
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp'] ?? ''); 
    $pend_akhir = mysqli_real_escape_string($conn, $_POST['pend_akhir'] ?? ''); 
 
    $ok = mysqli_query($conn, "INSERT INTO guru (nip, nama_guru, tempat_lahir, tgl_lahir, jenkel, alamat, no_hp, pend_akhir) VALUES ( 
        '$nip', 
        '$nama_guru', 
        '$tempat_lahir', 
        $tgl_lahir_sql, 
        $jenkel_sql, 
        '$alamat', 
        '$no_hp', 
        '$pend_akhir' 
    )"); 
    if ($ok) { 
        echo "<script>alert('Data berhasil disimpan');location='index.php';</script>"; 
    } else { 
        echo "<script>alert('Gagal simpan. Pastikan NIP belum terdaftar.');</script>"; 
    } 
} 
?> 
</div> 
</body> 
</html> 
