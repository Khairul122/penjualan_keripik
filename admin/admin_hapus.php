<?php
include "koneksi.php";
mysqli_query($koneksi, "DELETE FROM admin where id_admin='$_GET[id]'");

echo "<script type='text/javascript'>
      alert('Data Berhasil Dihapus!!!');
      </script>";
      echo "<meta http-equiv='refresh' content='0; admin.php'>";
?>