<?php
session_start();
include '../koneksi/koneksi.php';

if(isset($_POST['id_order'])){
    $id_order = $_POST['id_order'];
    mysqli_query($conn, "UPDATE produksi SET is_read = 1 WHERE id_order = '$id_order'");
}
?>
