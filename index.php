<?php
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    $hal = isset($_GET['hal']) ? $_GET['hal'] : 'landing';
    if ($hal == 'login') {
        include 'halaman/login_form.php';
    } elseif ($hal == 'daftar') {
        include 'halaman/daftar_form.php';
    } else {
        include 'landing.php';
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Ryuzan Archives</title>
    <link rel="stylesheet" href="https://bootswatch.com/5/vapor/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .master-container {
            padding: 0 40px; 
            margin-top: 10px;
        }
        .main-content-area {
            min-height: 75vh;
            background: rgba(5, 1, 18, 0.3);
            border-radius: 15px;
            padding: 20px;
            border: 1px solid rgba(50, 251, 226, 0.1);
        }
    </style>
</head>
<body>
    <div class="master-container">
        <!-- HEADER (12 Grid) -->
        <div class="row">
            <div class="col-12 mb-2">
                <?php include 'header.php'; ?>
            </div>
        </div>

        <!-- MENU (12 Grid) -->
        <div class="row">
            <div class="col-12 mb-4">
                <?php include 'menu.php'; ?>
            </div>
        </div>

        <div class="row g-4"> 
            <!-- SIDEBAR (3 Grid) -->
            <div class="col-md-3">
                <?php include 'sidebar.php'; ?>
            </div>

            <!-- MAIN (9 Grid) -->
            <div class="col-md-9">
                <div class="main-content-area shadow-lg">
                    <?php include 'main.php'; ?>
                </div>
            </div>
        </div>

        <!-- FOOTER (12 Grid) -->
        <div class="row mt-4">
            <div class="col-12">
                <?php include 'footer.php'; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>