<?php
include "../auth/cek_session.php"; 
include "../config/koneksi.php"; 
$id = mysqli_real_escape_string($conn, $_GET['id'] ?? ''); 
mysqli_query($conn, "DELETE FROM guru WHERE nip='$id'"); 
header("location:index.php"); 
?> 
