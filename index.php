<?php
// Tentukan nilai default untuk $page jika tidak ada parameter 'x'
$page = "home.php"; // Default ke home.php jika tidak ada parameter 'x'

// Periksa parameter 'x' dari URL dan set nilai $page sesuai
if (isset($_GET['x'])) {
    switch ($_GET['x']) {
        case 'home':
            $page = "home.php";
            break;
        case 'order':
            $page = "order.php";
            break;
        case 'product':
            $page = "product.php";
            break;
        case 'customer':
            $page = "customer.php";
            break;
        case 'report':
            $page = "report.php";
            break;
        case 'login':
            // Jika 'login', langsung include login.php dan exit
            include "login.php";
            exit(); // Penting: Hentikan eksekusi setelah login.php di-include
        default:
            // Jika parameter 'x' ada tapi nilainya tidak dikenal, tetap ke home
            $page = "home.php";
            break;
    }
}

// Kemudian include main.php.
// Variabel $page sekarang sudah pasti memiliki nilai.
include "main.php";
