<?php
// Memulai session untuk mengambil data login
session_start();
include 'koneksi.php';

// Logika sederhana: Jika belum login, dialihkan ke login.php
// (Pastikan Anda sudah membuat login.php nantinya)
if (!isset($_SESSION['username'])) {
    // Untuk keperluan tes sementara, kita set manual jika belum ada session
    $_SESSION['username'] = "Zilfia Nury"; 
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Administrator</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.6; }
        .container { border: 1px solid #ccc; padding: 20px; min-height: 400px; position: relative; }
        .footer { 
            text-align: center; 
            margin-top: 50px; 
            font-size: 12px; 
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
        h2 { color: #333; }
        .welcome-msg { color: #555; font-size: 18px; }
        .username { color: blue; text-decoration: underline; font-weight: bold; }
    </style>
</head>
<body>

    <div class="container">
        <!-- Memanggil Menu -->
        <?php include 'menu.php'; ?>

        <h2>Halaman Dashboard</h2>
        
        <p class="welcome-msg">
            Selamat datang <span class="username"><?php echo $_SESSION['username']; ?></span> di dashboard app exam
        </p>

        <div class="footer">
            Copyright@zilfianury_231000457401029
        </div>
    </div>

</body>
</html>