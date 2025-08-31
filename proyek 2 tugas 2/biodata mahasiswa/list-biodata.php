<?php include "koneksi-db.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>List Biodata Mahasiswa</title>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
    <a href="tambah-data.php">[+] Tambah Mahasiswa Baru</a>
    <br><br>

    <table border="1" cellpadding="8">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jenis Kelamin</th>
            <th>Aksi</th>
        </tr>

        <?php
        $query = mysqli_query($conn, "SELECT * FROM mahasiswa");
        $no = 1;
        while($mhs = mysqli_fetch_array($query)){
            echo "<tr>";
            echo "<td>".$no++."</td>";
            echo "<td>".$mhs['nama_lengkap']."</td>";
            echo "<td>".$mhs['nim']."</td>";
            echo "<td>".($mhs['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan')."</td>";
            echo "<td>";
            echo "<a href='detail-biodata.php?id=".$mhs['id']."'>Detail</a> | ";
            echo "<a href='edit-data.php?id=".$mhs['id']."'>Edit</a> | ";
            echo "<a href='hapus-data.php?id=".$mhs['id']."' onclick=\"return confirm('Yakin?')\">Hapus</a>";
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </table>
</body>
</html>