<div class="col-9">
    <?php
    $hal = isset($_GET['hal']) ? $_GET['hal'] : 'home';

    if ($hal == 'home') {
        include 'halaman/home.php';
    } elseif ($hal == 'about') {
        include 'halaman/about.php';
    } elseif ($hal == 'contact') {
        include 'halaman/contact.php';
    } elseif ($hal == 'level_crud') { 
        include 'halaman/level_crud.php';
    } elseif ($hal == 'studies_crud') { 
        include 'halaman/studies_crud.php';
    } elseif ($hal == 'login') {
        include 'halaman/login_form.php';
    } else {
        // Tambahkan fallback biar kalau error ketahuan
        echo "<h3 class='text-info'>Halaman Belum Tersedia</h3>";
    }
    ?>
</div>