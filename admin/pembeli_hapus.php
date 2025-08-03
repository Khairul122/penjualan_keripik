<?php
include "koneksi.php";
mysqli_query($koneksi, "DELETE FROM pembeli where id_pembeli='$_GET[id]'");

echo "<script type='text/javascript'>
      alert('Data Berhasil Dihapus!!!');
      </script>";
      echo "<meta http-equiv='refresh' content='0; pembeli.php'>";
?>