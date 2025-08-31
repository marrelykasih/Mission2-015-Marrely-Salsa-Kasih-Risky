<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form biodata mahasiswa</title>
</head>
<body>
    <h2>form biodata mahasiswa<h2>
        <form action="biodata.php" method="POST">
            nama_lengkap= <input type="txt"name="nama_lengkap">
            nim= <input type="txt"name="nim">
            <label for="jenis_kelamin">Jenis Kelamin:</label><br>
            <select id="jenis_kelamin" name="jenis_kelamin" required>
                <option value="">--Pilih Jenis Kelamin--</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select><br><br>
            tanggal_lahir= <input type="date"name="tanggal_lahir">
                <button type="submit">kirim</button>
</form>
<hr>

<?php
// cek bisa disubmit ga 
if ($_SERVER  ["REQUEST_METHOD"]  == "POST"){ //kita ngebandingin isi array sama kayak POST, kita ngirim form dengan metode POST
    echo "<h3> data mahasiswa : </h3>";
    echo "nama_lengkap : " . $_POST['nama_lengkap'] . "<br>"; // POST artinya apakah ini dikirim dari form?
    echo "nim : " . $_POST['nim'] . "<br>";//$_POST['nama'] maksudnya jadi ini dapet dari form nama, ada (.) biar nanti hasilnya turun kebawah 
    echo "jenis_kelamin : " . $_POST['jenis_kelamin'] . "<br>";
    echo "tanggal_lahir : " . $_POST['tanggal_lahir'] . "<br>";

    // jadi nanti sistem ngecek apakah ada pengiriman melalui metode post jika ada nanti dicek sesuai apa engga

    
}
?>

    
</body>
</html>