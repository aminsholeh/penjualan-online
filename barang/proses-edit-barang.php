<?php
include "../koneksi.php";

if(isset($_POST['submit'])) {
    $kode = $_POST['kode-brg'];
    $nama = $_POST['nama-brg'];
    $merk = $_POST['merk-brg'];
    $harga = $_POST['harga-brg'];
    $jml = $_POST['jml-brg'];


$sql = "UPDATE barang SET nama_brg='$nama', 
        merk='$merk', harga='$harga', jumlah='$jml' 
        WHERE kode_brg='$kode'";

$query = mysqli_query($db, $sql);

if ($query) {
    echo "<script>alert('Data Berhasil di Simpan');</script>";
    header("Location: data-barang.php");
} else {
   echo "<script>alert('Data Gagal di Simpan');</script>";
    header("Location: from-edit-barang.php");
}
}
?>