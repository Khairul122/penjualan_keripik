<?php
	session_start();
	include "koneksi.php";

	$sql=mysqli_query($koneksi, "SELECT * FROM pembeli WHERE username = '$_POST[username]' and password='$_POST[password]'");

	$data=mysqli_fetch_array($sql);
	

	if($data['id_pembeli']!=''){
		
		$_SESSION['username'] = $data['username'];
		$_SESSION['password'] = $data['password'];
		$_SESSION['id_pembeli']=$data['id_pembeli'];
		$_SESSION['fullname']=$data['fullname'];
		
	?>
		<script type="text/javascript">
			var answer = confirm ("Anda berhasil Login, Selamat Datang <?php echo "$_SESSION[fullname]"; ?> pilih OK untuk lanjut")
			if (answer)
			window.location="<?php echo"index.php";?>"
		</script>
	<?php
	}else{
	?>
		<script type="text/javascript">
		<!--
		var answer = confirm ("Anda Gagal Login, Silahkan Login Kembali!")
		if (answer)
		window.location="<?php echo"login.php";?>"
		// -->
		</script>
	<?php
	}
	?>
-

