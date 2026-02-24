<?php 
include '../koneksi/koneksi.php';
$kd_cs      = $_POST['kode_cs'];
$nama       = $_POST['nama'];
$prov       = $_POST['prov'];
$kota       = $_POST['kota'];
$alamat     = $_POST['almt'];
$kopos      = $_POST['kopos'];
$kode_produk = $_POST['kode_produk'];
$nama_produk = $_POST['nama_produk'];
$harga      = $_POST['harga'];
$qty        = $_POST['qty'];
$tanggal    = date('yy-m-d');
$status     = "Pesanan Baru";

// Generate invoice
$kode = mysqli_query($conn, "SELECT invoice from produksi order by invoice desc");
$data = mysqli_fetch_assoc($kode);
$num = substr($data['invoice'], 3, 4);
$add = (int) $num + 1;
if(strlen($add) == 1){
    $format = "INV000".$add;
}else if(strlen($add) == 2){
    $format = "INV00".$add;
}else if(strlen($add) == 3){
    $format = "INV0".$add;
}else{
    $format = "INV".$add;
}

// Insert langsung ke produksi tanpa menyentuh keranjang
$order = mysqli_query($conn, "INSERT INTO produksi VALUES('','$format','$kd_cs','$kode_produk','$nama_produk','$qty','$harga','$status','$tanggal','$prov','$kota','$alamat','$kopos','0','0','0','0')");

if($order){
    header("location:../selesai.php");
}
?>