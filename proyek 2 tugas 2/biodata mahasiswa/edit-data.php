<?php
include "koneksi-db.php";

// Cek jika form disubmit (metode POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Ambil data dari form
    $id = $_POST['id'];
    $nama = $_POST['nama_lengkap'];
    $nim = $_POST['nim'];
    $jk = $_POST['jenis_kelamin'];
    $tgl_lahir = $_POST['tanggal_lahir'];

    // Buat query untuk update
    $sql = "UPDATE mahasiswa SET nama_lengkap='$nama', nim='$nim', jenis_kelamin='$jk', tanggal_lahir='$tgl_lahir' WHERE id=$id";
    $query = mysqli_query($conn, $sql);

    // Cek apakah query berhasil, lalu redirect
    if ($query) {
        header('Location: list-biodata.php');
        exit;
    } else {
        die("Gagal menyimpan perubahan...");
    }
}

// ---- Bagian untuk menampilkan data awal di form (metode GET) ----

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header('Location: list-biodata.php');
}
$id = $_GET['id'];

// Ambil data mahasiswa dari database untuk ditampilkan di form
$query_ambil = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
$mhs = mysqli_fetch_assoc($query_ambil);

if (mysqli_num_rows($query_ambil) < 1) {
    die("Data tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Edit Biodata Mahasiswa</title>
</head>
<body>
    <h2>Form Edit Biodata Mahasiswa</h2>
    <form action="" method="POST">
        <input type="hidden" name="id" value="<?php echo $mhs['id']; ?>">
        
        <p>
            Nama Lengkap: <input type="text" name="nama_lengkap" value="<?php echo $mhs['nama_lengkap']; ?>" required>
        </p>
        <p>
            NIM: <input type="text" name="nim" value="<?php echo $mhs['nim']; ?>" required>
        </p>
        <p>
            <label>Jenis Kelamin:</label>
            <select name="jenis_kelamin" required>
                <option value="L" <?php echo ($mhs['jenis_kelamin'] == 'L') ? "selected" : "" ?>>Laki-laki</option>
                <option value="P" <?php echo ($mhs['jenis_kelamin'] == 'P') ? "selected" : "" ?>>Perempuan</option>
            </select>
        </p>
        <p>
            Tanggal Lahir: <input type="date" name="tanggal_lahir" value="<?php echo $mhs['tanggal_lahir']; ?>" required>
        </p>
        <p>
            <button type="submit">Simpan Perubahan</button>
        </p>
    </form>
</body>
</html>