<?php
include 'koneksi.php';
session_start();

// Karena user tidak login, kita buatkan id_user otomatis (misal: 1) agar proses pinjam tetap tercatat
$_SESSION['id_user'] = 1; 
$_SESSION['role'] = 'user';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Katalog Buku Perpustakaan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body style="display: block; padding: 40px 20px;">

<div class="container">
    <div style="margin-bottom: 20px;">
        <a href="logout.php" style="color: #dc3545; font-weight: bold; text-decoration: none;">← Keluar / Logout User</a>
    </div>

    <h2>📚 Katalog Buku Perpustakaan</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul Buku</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $query = mysqli_query($conn, "SELECT * FROM buku");
            while($b = mysqli_fetch_assoc($query)) {
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= $b['judul']; ?></strong></td>
                <td><?= $b['penulis']; ?></td>
                <td><?= $b['kategori']; ?></td>
                <td><?= $b['stok']; ?></td>
                <td>
                    <?php if($b['stok'] > 0) { ?>
                        <a href="pinjam_aksi.php?id_buku=<?= $b['id_buku']; ?>" style="background: #28a745; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold;">Pinjam Buku</a>
                    <?php } else { ?>
                        <span style="color: red; font-weight: bold;">Habis</span>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>