<?php
include 'koneksi.php';
session_start();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password']; 

    // Mencocokkan akun admin
    $query = mysqli_query($conn, "SELECT * FROM userr WHERE username='$username' AND password='$password' AND role='admin'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);
        
        $_SESSION['id_user'] = $data['id_user'];
        $_SESSION['nama']    = $data['nama_lengkap'];
        $_SESSION['role']    = $data['role'];

        header("location:admin.php");
        exit();
    } else {
        echo "<script>alert('Gagal! Username atau Password Admin Salah.'); window.location='index.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Login Admin</h2>
        <form method="POST">
            <div class="form-group">
                <input type="text" name="username" placeholder="Username Admin" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" placeholder="Password Admin" required>
            </div>
            
            <button type="submit" name="login" class="btn-primary">Masuk</button>
            
            <div style="margin-top: 15px;">
                <a href="login.php" style="color: #6c757d; font-size: 14px; text-decoration: none;">← Lanjut Sebagai Peminjam</a>
            </div>
        </form>
    </div>
</body>
</html>