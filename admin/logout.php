<?php
	include('koneksi.php');
	session_start();
	session_destroy();
	echo "<script type='text/javascript'>
      alert('Anda Berhasil Logout');
      </script>";
	echo "<META HTTP-EQUIV='Refresh' Content='1; URL=login.php'>";
?>