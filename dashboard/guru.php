<?php 
include "../auth/cek_session.php"; 
?> 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Dashboard Guru</title> 
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css"> 
</head> 
<body> 
<?php include "../layout/header.php"; ?>
<div class="container mt-4"> 
    <h2>Selamat Datang, <?= $_SESSION['username'] ?>! (Guru)</h2>
    <p>Silakan gunakan navigasi di atas untuk menginput nilai siswa.</p>
</div>
</body> 
</html>
