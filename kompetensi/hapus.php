<?php
include "../auth/cek_session.php"; 
include "../config/koneksi.php"; 
mysqli_query($conn, "DELETE FROM kompetensi WHERE kd_kompetensi='$_GET[id]'"); 
header("location:index.php"); 
?> 