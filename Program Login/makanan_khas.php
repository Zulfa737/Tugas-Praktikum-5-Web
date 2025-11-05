<?php
// (Poin 6) - Kode proteksi yang SAMA persis dengan dashboard.php
session_start();

// Cek apakah session 'username' ada [cite: 173]
if (!isset($_SESSION['username']) || empty($_SESSION['username'])) {
    // Jika tidak ada, paksa kembali ke login.php [cite: 175]
    echo "<script>alert('Anda harus login terlebih dahulu')</script>";
    echo "<meta http-equiv='refresh' content='0;url=login.php'>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Makanan Khas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <span>Makanan Khas</span>
        <span style="float: right;">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
    </header>

    <div class="container">
        <aside class="sidebar">
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="makanan_khas.php" class="active">Makanan Khas</a></li>
                    <li><a href="logout.php">Keluar</a></li>
                </ul>
            </nav>
        </aside>

        <main class="content-main">
            <h3>Halaman Makanan Khas</h3>
            <p>Ini adalah halaman "Makanan Khas" dari Modul 4.</p>
            <p>Halaman ini berhasil Anda akses karena Anda sudah login.</p>
        </main>
    </div>

    <footer class="footer">
        FOOTER
    </footer>
</body>
</html>