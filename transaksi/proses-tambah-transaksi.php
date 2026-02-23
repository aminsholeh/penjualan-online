<?php
include "../koneksi.php";

if(isset($_POST['submit'])) {
    $kodetrx = $_POST['kode-trx'];
    $kodebrg = $_POST['kode-brg'];
    $nama = $_POST['nama-brg'];
    $harga = $_POST['harga-brg'];
    $jml = $_POST['jml-brg'];
    $total = $_POST['tot-hrg'];
    $tgl = $_POST['tanggal'];

    $sql = "INSERT INTO transaksi (kode_transaksi, kode_brg, nama_brg,
        harga, jumlah, total_bayar, tanggal) 
        VALUE ('$kodetrx', '$kodebrg', '$nama', 
        '$harga', '$jml', '$total', '$tgl')";

    $query = mysqli_query($db, $sql);

    if ($query) {
    echo "<script>alert('Data Berhasil di Simpan');</script>";
    header("Location: data-transaksi.php");
    } else {
    echo "<script>alert('Data Gagal di Simpan');</script>";
    header("Location: tambah-transaksi.php");
    }
}
?>