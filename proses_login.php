<?php
include 'koneksi.php';

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']); 
    $pass = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$user' AND password='$pass'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        
        $_SESSION['user'] = [
            'id'           => $data['id'],
            'username'     => $data['username'],
            'nama_lengkap' => $data['nama'], 
            'role'         => $data['role'] 
        ];

        header("location:index.php?hal=home");
        exit(); 
    } else {
        echo "<script>alert('Login Gagal! Username atau Password salah.'); window.location='index.php?hal=login';</script>";
    }
}
?>