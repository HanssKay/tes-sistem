<?php
$dirs = ['guru', 'kompetensi', 'matpel', 'nilai', 'siswa', 'dashboard'];
$count = 0;

foreach ($dirs as $dir) {
    $path_dir = __DIR__ . "/$dir";
    if (!is_dir($path_dir)) continue;

    $files = scandir($path_dir);
    foreach ($files as $file) {
        if (strpos($file, '.php') !== false) {
            $path = "$path_dir/$file";
            $content = file_get_contents($path);
            $changed = false;

            // 1. Masukkan navbar setelah <body> jika belum ada
            if (strpos($content, 'layout/header.php') === false && strpos($content, '<body') !== false) {
                $content = preg_replace('/(<body[^>]*>)/i', "$1\n<?php include \"../layout/header.php\"; ?>\n", $content, 1);
                $changed = true;
            }

            // 2. Bersihkan tombol "Menu" manual lama yang mengarah ke folder lain agar tidak berantakan
            // Match: <a href="../nama_folder/index.php" class="...">Menu ...</a>
            if (preg_match_all('/<a\s+href="\.\.\/(guru|kompetensi|matpel|nilai|siswa)\/index\.php"[^>]*>.*?<\/a>\s*/i', $content, $matches)) {
                $content = preg_replace('/<a\s+href="\.\.\/(guru|kompetensi|matpel|nilai|siswa)\/index\.php"[^>]*>.*?<\/a>\s*/i', '', $content);
                $changed = true;
            }
            
            // Hapus juga hr dan tombol logout manual di dashboard karena sudah ada di navbar
            if ($dir == 'dashboard') {
                $content = str_replace('<a href="../auth/logout.php" class="btn btn-danger">Logout</a>', '', $content);
                $content = str_replace('<hr>', '', $content);
            }

            if ($changed) {
                file_put_contents($path, $content);
                $count++;
            }
        }
    }
}

echo "<h3>Sukses!</h3>";
echo "<p>Berhasil memasang Navbar menu atas ke <b>$count</b> file secara otomatis.</p>";
echo "<p>Sekarang Anda bisa melakukan navigasi dengan mudah dari menu hitam di atas layar!</p>";
echo "<br><a href='index.php'>Masuk ke Aplikasi</a>";

// Auto delete
unlink(__FILE__);
?>
