<?php 
include "../config/koneksi.php"; 
include "../auth/cek_session.php"; 
?> 
 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Tambah Siswa</title> 
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css"> 
</head> 
<body> 
<?php include "../layout/header.php"; ?>
<div class="container mt-4"> 
    <h3>Tambah Siswa</h3>
     <form method="post"> 
        <div class="mb-3"> 
            <label>NIS</label> 
            <input type="text" name="nis" class="form-control" required> 
        </div> 
        <div class="mb-3"> 
            <label>Nama Siswa</label> 
            <input type="text" name="nama_siswa" class="form-control" required> 
        </div> 
        <div class="mb-3"> 
            <label>Tempat Lahir</label> 
            <input type="text" name="tempat_lahir" class="form-control" required> 
        </div> 
        <div class="mb-3"> 
            <label>Tanggal Lahir</label> 
            <input type="date" name="tgl_lahir" class="form-control" required> 
        </div> 
        <!-- <div class="mb-3"> 
            <label>Jenis Kelamin</label><br>
            <input type="radio" name="jenkel" value="L" required> Laki-laki
            <input type="radio" name="jenkel" value="P"> Perempuan
        </div>  -->
        <div class="mb-3"> 
            <label>Alamat</label> 
            <input type="text" name="alamat" class="form-control" required> 
        </div> 
        <div class="mb-3"> 
            <label>No Telepon</label> 
            <input type="text" name="no_telepon" class="form-control" required> 
        </div> 
        <div class="mb-3"> 
            <label>Kompetensi</label> 
            <select name="kd_kompetensi" class="form-control" required> 
                <option value="">-- Pilih Kompetensi --</option>
                <?php 
                $q = mysqli_query($conn, "SELECT * FROM kompetensi"); 
                while ($k = mysqli_fetch_assoc($q)) { 
                    echo "<option value='$k[kd_kompetensi]'>$k[nama_kompetensi]</option>"; 
                } 
                ?> 
            </select> 
        </div> 
 
        <button name="simpan" class="btn btn-success">Simpan</button> 
        <a href="index.php" class="btn btn-secondary">Kembali</a> 
    </form> 
 
<?php 
if (isset($_POST['simpan'])) { 
    $q = mysqli_query($conn, "INSERT INTO siswa VALUES ( 
        '$_POST[nis]', 
        '$_POST[nama_siswa]', 
        '$_POST[tempat_lahir]', 
        '$_POST[tgl_lahir]', 
        '$_POST[alamat]', 
        '$_POST[no_telepon]',
        '$_POST[kd_kompetensi]' 
    )"); 
    if($q) {
        echo "<script>alert('Data berhasil disimpan');location='index.php';</script>"; 
    } else {
        echo "<script>alert('Gagal menyimpan data! Pastikan kolom tabel sesuai.');</script>";
    }
} 
?> 
</div> 
</body> 
</html>
