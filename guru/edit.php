<?php
include "../auth/cek_session.php"; 
include "../config/koneksi.php"; 
$id = mysqli_real_escape_string($conn, $_GET['id'] ?? ''); 
$data = mysqli_fetch_assoc(mysqli_query( 
    $conn, 
    "SELECT * FROM guru WHERE nip='$id'" 
)); 
if (!$data) { 
    echo "<script>alert('Data tidak ditemukan');location='index.php';</script>"; 
    exit; 
} 
$tgl_form = !empty($data['tgl_lahir']) ? date('Y-m-d', strtotime($data['tgl_lahir'])) : ''; 
?> 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Edit Guru</title> 
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css"> 
</head> 
<body> 
<?php include "../layout/header.php"; ?>
<div class="container mt-4"> 
    <h3>Edit Guru</h3> 
 
    <form method="post"> 
        <div class="mb-3"> 
            <label>NIP</label> 
            <input type="text" class="form-control" value="<?= htmlspecialchars($data['nip']) ?>" readonly> 
        </div> 
 
        <div class="mb-3"> 
            <label>Nama Guru</label> 
            <input type="text" name="nama_guru" 
                   value="<?= htmlspecialchars($data['nama_guru'] ?? '') ?>" class="form-control" maxlength="100"> 
        </div> 
 
        <div class="row"> 
            <div class="col-md-6 mb-3"> 
                <label>Tempat Lahir</label> 
                <input type="text" name="tempat_lahir" value="<?= htmlspecialchars($data['tempat_lahir'] ?? '') ?>" class="form-control" maxlength="50"> 
            </div> 
            <div class="col-md-6 mb-3"> 
                <label>Tanggal Lahir</label> 
                <input type="date" name="tgl_lahir" value="<?= htmlspecialchars($tgl_form) ?>" class="form-control"> 
            </div> 
        </div> 
 
        <div class="mb-3"> 
            <label>Jenis Kelamin</label> 
            <select name="jenkel" class="form-select"> 
                <option value="">— pilih —</option> 
                <option value="L" <?= ($data['jenkel'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option> 
                <option value="P" <?= ($data['jenkel'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option> 
            </select> 
        </div> 
 
        <div class="mb-3"> 
            <label>Alamat</label> 
            <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($data['alamat'] ?? '') ?></textarea> 
        </div> 
 
        <div class="row"> 
            <div class="col-md-6 mb-3"> 
                <label>No. HP</label> 
                <input type="text" name="no_hp" value="<?= htmlspecialchars($data['no_hp'] ?? '') ?>" class="form-control" maxlength="15"> 
            </div> 
            <div class="col-md-6 mb-3"> 
                <label>Pendidikan Terakhir</label> 
                <input type="text" name="pend_akhir" value="<?= htmlspecialchars($data['pend_akhir'] ?? '') ?>" class="form-control" maxlength="50"> 
            </div> 
        </div> 
 
        <button name="update" class="btn btn-success">Update</button> 
        <a href="index.php" class="btn btn-secondary">Kembali</a> 
    </form> 
 
<?php 
if (isset($_POST['update'])) { 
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
 
    $ok = mysqli_query($conn, "UPDATE guru SET 
        nama_guru='$nama_guru', 
        tempat_lahir='$tempat_lahir', 
        tgl_lahir=$tgl_lahir_sql, 
        jenkel=$jenkel_sql, 
        alamat='$alamat', 
        no_hp='$no_hp', 
        pend_akhir='$pend_akhir' 
        WHERE nip='$id' 
    "); 
    if ($ok) { 
        echo "<script>alert('Data berhasil diupdate');location='index.php';</script>"; 
    } else { 
        echo "<script>alert('Gagal update data.');</script>"; 
    } 
} 
?> 
</div> 
</body> 
</html> 
