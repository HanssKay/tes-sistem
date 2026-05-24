<?php 
include "../auth/cek_session.php"; 
if($_SESSION['level'] != 'admin'){
    header("location:../dashboard/guru.php");
    exit;
}
?> 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Dashboard Admin</title> 
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css"> 
</head> 
<body> 
<?php include "../layout/header.php"; ?>
<div class="container mt-4"> 
    <h2>Selamat Datang, <?= $_SESSION['username'] ?>! (Admin)</h2>
    <p>Silakan gunakan navigasi di atas untuk mengelola data akademik.</p>
</div>
</body> 
</html>
