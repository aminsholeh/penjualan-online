<?php
include "../koneksi.php";

if(isset($_POST['submit'])) {
    $kode = $_POST['kode-brg'];
    $nama = $_POST['nama-brg'];
    $merk = $_POST['merk-brg'];
    $harga = $_POST['harga-brg'];
    $jml = $_POST['jml-brg'];


$sql = "INSERT INTO barang (kode_brg, nama_brg,
        merk, harga, jumlah) 
        VALUE ('$kode', '$nama', '$merk',
        '$harga', '$jml')";

$query = mysqli_query($db, $sql);

if ($query) {
    echo "<script>alert('Data Berhasil di Simpan');</script>";
    header("Location: data-barang.php");
} else {
   echo "<script>alert('Data Gagal di Simpan');</script>";
    header("Location: tambah-barang.php");
}
}
?>