<?php
include 'koneksi.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("location:login_admin.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - Perpustakaan</title>
    <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body style="display: block; padding: 40px 20px;">

<div class="container">
    <div style="margin-bottom: 20px;">
        <a href="logout.php" style="color: #dc3545; font-weight: bold; text-decoration: none;">← Keluar / Logout Admin</a>
    </div>

    <h2 style="color: #007bff; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px;">🛠 Panel Kendali Admin</h2>
    <table>
        <thead>
            <tr>
                <th>Peminjam</th>
                <th>Judul Buku</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT pinjam.*, buku.judul, userr.nama_lengkap 
                      FROM pinjam 
                      JOIN buku ON pinjam.id_buku = buku.id_buku 
                      JOIN userr ON pinjam.id_user = userr.id_user 
                      WHERE pinjam.status != 'kembali'";
            $result = mysqli_query($conn, $query);

            while($p = mysqli_fetch_assoc($result)) {
            ?>
            <tr>
                <td><?= $p['nama_lengkap']; ?></td>
                <td><?= $p['judul']; ?></td>
                <td>
                    <span style="font-weight: bold; text-transform: uppercase; font-size: 13px;">
                        <?= $p['status']; ?>
                    </span>
                </td>
                <td>
                    <?php if($p['status'] == 'menunggu') { ?>
                        <a href="admin_aksi.php?aksi=setuju&id=<?= $p['id_pinjam']; ?>&id_buku=<?= $p['id_buku']; ?>" style="background: #007bff; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold;">Setujui</a>
                    <?php } else { ?>
                        <a href="admin_aksi.php?aksi=kembali&id=<?= $p['id_pinjam']; ?>&id_buku=<?= $p['id_buku']; ?>" style="background: #dc3545; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 13px; font-weight: bold;">Kembalikan</a>
                    <?php } ?>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>