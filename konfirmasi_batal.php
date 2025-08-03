<?php
error_reporting(0);
include "koneksi.php";
if(isset($_POST['submit'])){
    mysqli_query($koneksi, "UPDATE transaksi SET status='Batal' WHERE id_transaksi='$_GET[id]'");

    echo"<script>alert('Data Berhasil Diedit!!!');window.location.href='riwayat.php.'</script>";
}
?>