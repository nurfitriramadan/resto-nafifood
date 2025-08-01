<?php
session_start();
if (!empty($_SESSION['username_nafifood'])) {
    header('location:login');
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NafiFood - Aplikasi Pemasanan Makanan Catering</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body style="height: 3000px;">
    <?php include "header.php"; ?>
    <div class="container-lg">
        <div class="row">
            <?php include "sidebar.php"; ?>
            <?php
            // Pastikan file yang di-include ada dan aman
            // Selalu tambahkan validasi untuk path agar tidak ada traversal directory
            $allowed_pages = ['home.php', 'order.php', 'product.php', 'customer.php', 'report.php'];

            if (in_array($page, $allowed_pages) && file_exists($page)) {
                include $page; // $page sudah didefinisikan dari index.php
            } else {
                // Opsional: Handle jika $page tidak valid atau file tidak ditemukan
                include "home.php"; // Kembali ke home jika ada masalah
            }
            ?>
        </div>

        <div class="fixed-bottom text-center mb-2">
            Copyright 2025 NafiFood
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>

</html>