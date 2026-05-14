<?php
include 'koneksi.php';

if(isset($_POST['daftar'])) {
    $nama = $_POST['nama_lengkap'];
    $user = $_POST['username'];
    $pass = $_POST['password'];
    $role = $_POST['role']; 
   
    if (empty($nama) || empty($user) || empty($pass) || empty($role)) {
        echo "<script>
                alert('Semua kolom wajib diisi!');
                window.history.back();
              </script>";
        exit();
    }

    $query = mysqli_query($conn, "INSERT INTO users (nama_lengkap, username, password, role) VALUES ('$nama', '$user', '$pass', '$role')");

    if($query) {
        echo "<script>
                alert('Pendaftaran Berhasil! Silakan Login.');
                window.location.href = 'index.php?hal=login';
              </script>";
    } else {
        echo "<script>
                alert('Daftar Gagal: " . mysqli_error($conn) . "');
                window.location.href = 'index.php?hal=daftar';
              </script>";
    }
}
?>