<?php
// Selalu mulai session [cite: 145]
session_start();

// (Poin 1) - Daftar akun pengguna yang valid
// Saya tambahkan 1 akun 'xxx'/'yyy' sesuai instruksi
$users = [
    "Admin" => "pass@admiN1",
    "Anita" => "pass@anitA2",
    "Sapta" => "pass@saptA3",
    "mahasiswa" => "ilkom123" // Ini contoh untuk xxx dan yyy
];

// Ambil data dari form [cite: 146]
$username = $_POST['username'];
$password = $_POST['password']; // Password tidak di-hash (sesuai tabel)

// Logika untuk Poin 5
if (array_key_exists($username, $users)) {
    // Username terdaftar, cek password
    if ($users[$username] == $password) {
        // --- LOGIN BERHASIL ---
        // Simpan username ke session [cite: 156]
        $_SESSION['username'] = $username;
        // Arahkan ke dashboard [cite: 158]
        header('Location: dashboard.php');
        exit();
    } else {
        // --- GAGAL: Password Salah ---
        // (Poin 5)
        header('Location: login.php?error=1');
        exit();
    }
} else {
    // --- GAGAL: Username Tidak Terdaftar ---
    // (Poin 5)
    header('Location: login.php?error=2');
    exit();
}
?>