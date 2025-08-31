<?php
include "koneksi-db.php";

// Cek apakah tombol kirim sudah ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $nama = $_POST['nama_lengkap'];
    $nim = $_POST['nim'];
    $jk = $_POST['jenis_kelamin'];
    $tgl_lahir = $_POST['tanggal_lahir'];

    // Buat query untuk insert data
    $sql = "INSERT INTO mahasiswa (nama_lengkap, nim, jenis_kelamin, tanggal_lahir) VALUE ('$nama', '$nim', '$jk', '$tgl_lahir')";
    $query = mysqli_query($conn, $sql);

    // Cek apakah query berhasil, lalu redirect ke halaman list
    if ($query) {
        header('Location: list-biodata.php');
        exit; // Pastikan untuk keluar setelah redirect
    } else {
        echo "Gagal menambahkan data.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Tambah Biodata Mahasiswa</title>
</head>
<body>
    <h2>Form Tambah Biodata Mahasiswa</h2>
    <form action="" method="POST">
        <p>
            Nama Lengkap: <input type="text" name="nama_lengkap" required>
        </p>
        <p>
            NIM: <input type="text" name="nim" required>
        </p>
        <p>
            <label>Jenis Kelamin:</label>
            <select name="jenis_kelamin" required>
                <option value="">--Pilih Jenis Kelamin--</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
        </p>
        <p>
            Tanggal Lahir: <input type="date" name="tanggal_lahir" required>
        </p>
        <p>
            <button type="submit">Kirim</button>
        </p>
    </form>
</body>
</html>
