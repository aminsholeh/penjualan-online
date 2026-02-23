<?php
include '../koneksi.php';

if(!isset($_GET['kode_brg'])){
    header('Location: data-barang.php');
}
$kode = $_GET['kode_brg'];

$sql = "SELECT * FROM barang WHERE kode_brg = $kode";
$query = mysqli_query($db, $sql);
$brg = mysqli_fetch_assoc($query);

if( mysqli_num_rows($query)< 1){
    die("data tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
</head>
<body>
    <h1>Edit Barang</h1>
    <form action="proses-edit-barang.php" method="post">
        <fieldset>
        <br>
        Kode Barang: <input type="text" name="kode-brg" value="<?php echo $brg['kode_brg']?>"><br />
        <br>
        Nama Barang: <input type="text" name="nama-brg" value="<?php echo $brg['nama_brg']?>"><br />
        <br>
        Merk: <input type="text" name="merk-brg" value="<?php echo $brg['merk']?>"><br />
        <br>
        Harga Barang: <input type="number" name="harga-brg" value="<?php echo $brg['harga']?>"><br />
        <br>
        Jumlah Persediaan: <input type="number" name="jml-brg" value="<?php echo $brg['jumlah']?>"><br />
        <br>

        <button type="submit" name="submit">Simpan</button>
        
        </fieldset>
        
    </form>
</body>
</html>