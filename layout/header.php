<?php
// Pastikan session sudah dimulai di file yang meng-include ini (via cek_session.php)
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="#">App Akademik</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <?php if(isset($_SESSION['level']) && $_SESSION['level'] == 'admin'): ?>
            <li class="nav-item"><a class="nav-link" href="../dashboard/admin.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="../guru/index.php">Guru</a></li>
            <li class="nav-item"><a class="nav-link" href="../kompetensi/index.php">Kompetensi</a></li>
            <li class="nav-item"><a class="nav-link" href="../matpel/index.php">Mata Pelajaran</a></li>
            <li class="nav-item"><a class="nav-link" href="../siswa/index.php">Siswa</a></li>
            <li class="nav-item"><a class="nav-link" href="../nilai/index.php">Data Nilai</a></li>
        <?php elseif(isset($_SESSION['level'])): ?>
            <li class="nav-item"><a class="nav-link" href="../dashboard/guru.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="../nilai/index.php">Input Nilai</a></li>
        <?php endif; ?>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item">
            <span class="nav-link text-white fw-bold">Halo, <?= isset($_SESSION['username']) ? $_SESSION['username'] : 'User' ?></span>
        </li>
        <li class="nav-item">
            <a class="nav-link btn btn-danger text-white btn-sm ms-lg-3 px-3 mt-1 mt-lg-0" href="../auth/logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
