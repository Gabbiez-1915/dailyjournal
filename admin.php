<?php
session_start();

ob_start();

include "koneksi.php";

if (!isset($_SESSION["username"])) {
    header("location:login.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tugas Pemograman Berbasis Web | Admin</title>
    <link rel="icon" href="assets/img/logo.png">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        #content {
            flex: 1;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-sm bg-body-tertiary sticky-top bg-danger-subtle">
        <div class="container">
            <a class="navbar-brand" target="_blank" href=".">My Daily Journal</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=berita">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=tutorial">Tutorial</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="admin.php?page=gallery">Gallery</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-danger fw-bold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <?= $_SESSION['username'] ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="admin.php?page=profile">Profile</a></li>
                            <li><a class="dropdown-item" href="index.php">Halaman Utama</a></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <section id="content" class="p-5">
        <div class="container">
            <?php
            if (isset($_GET['page'])) {
                $page = $_GET['page'];
            } else {
                $page = "dashboard";
            }
            ?>

            <h4 class="lead display-6 pb-2 border-bottom border-danger-subtle"><strong><?= ucfirst($page) ?></strong></h4>

            <?php
            if (file_exists($page . ".php")) {
                include($page . ".php");
            } else {
                echo "<p class='text-danger'>Halaman tidak ditemukan!</p>";
            }
            ?>
        </div>
    </section>
    <footer id="footer" class="text-center p-3" style="background-color: #ddc3c3">
        <div>
            <a href="https://www.instagram.com/nathaniel.shalom"><i class="bi bi-instagram h3 p-3 text-dark"></i></a>
            <a href="https://x.com/Gabbiez19"><i class="bi bi-twitter-x h3 p-3 text-dark"></i></a>
            <a href="https://wa.me/+6285156326643"><i class="bi bi-whatsapp h3 p-3 text-dark"></i></a>
        </div>
        <div>Gabbiez &copy; 2025</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
ob_end_flush();
?>