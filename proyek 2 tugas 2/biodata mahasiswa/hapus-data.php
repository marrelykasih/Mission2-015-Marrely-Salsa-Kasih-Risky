<?php
include("koneksi-db.php");

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $sql = "DELETE FROM mahasiswa WHERE id=$id";
    $query = mysqli_query($conn, $sql);

    if($query){
        header('Location: list-biodata.php');
    } else {
        die("Gagal menghapus...");
    }
} else {
    die("Akses dilarang...");
}
?>
