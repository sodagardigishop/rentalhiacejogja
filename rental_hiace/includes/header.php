<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rental Hiace - Sewa Mobil Premium</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <!-- Header & Navigation -->
    <header class="header">
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">

                    <img src="assets/images/logohiace.png" alt="Hiace Rental Logo" class="logo-image">
                    <span>Hiace<span class="logo-highlight">Rental</span></span>
                </a>

                <ul class="nav-menu">
                    <li><a href="index.php"><i class="fas fa-home"></i> Beranda</a></li>
                    <li><a href="mobil.php"><i class="fas fa-car"></i> Mobil</a></li>
                    <li><a href="galeri.php"><i class="fas fa-images"></i> Galeri</a></li>
                    <li><a href="tentang.php"><i class="fas fa-info-circle"></i> Tentang Kami</a></li>
                    <li><a href="kontak.php"><i class="fas fa-address-book"></i> Kontak</a></li>
                    <?php if (isset($_SESSION['admin'])): ?>
                        <li><a href="admin/" class="admin-btn"><i class="fas fa-user-shield"></i> Admin</a></li>
                    <?php endif; ?>
                </ul>

                <div class="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </nav>
        </div>
    </header>