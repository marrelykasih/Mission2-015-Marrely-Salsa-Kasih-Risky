<?php include "koneksi-db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Biodata Mahasiswa</title>
</head>
<body>
    <h2>Detail Mahasiswa</h2>
    <?php
    $id = $_GET['id'];
    $query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
    $mhs = mysqli_fetch_assoc($query);
    ?>
    <p><b>Nama Lengkap:</b> <?php echo $mhs['nama_lengkap']; ?></p>
    <p><b>NIM:</b> <?php echo $mhs['nim']; ?></p>
    <p><b>Jenis Kelamin:</b> <?php echo ($mhs['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'); ?></p>
    <p><b>Tanggal Lahir:</b> <?php echo $mhs['tanggal_lahir']; ?></p>
    <a href="list-biodata.php">Kembali</a>
</body>
</html>