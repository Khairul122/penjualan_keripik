<?php
	function keranjang(){
		include "koneksi.php";
		if(isset($_GET['add_cart'])){
			include "koneksi.php";
			$id_pembeli = $_SESSION['id_pembeli'];
			$id_keripik=$_GET['add_cart'];
			
			$q1 = "SELECT stok FROM keripik WHERE id_keripik = '$id_keripik'";
			$q2 = mysqli_query($koneksi, $q1);
			$q3 = mysqli_fetch_array($q2);
			$e = $q3['stok'];

			if ($e == 0 ){
				
			  	echo "<script type='text/javascript'>
		      	alert('Maaf Stok Produk Keripik Tidak Cukup !!!');
		      	</script>";
				}else {
				
					$cek1 = "SELECT status FROM transaksi WHERE id_pembeli = $id_pembeli";
					$cek2 = mysqli_query($koneksi, $cek1);
					$cek3 = mysqli_fetch_array($cek2);
					$status = $cek3['status'];

					if($status =='Proses'){
						echo "<script type='text/javascript'>
					    alert('Maaf Transaksi Sebelumnya Belum Lunas !!!');
					    </script>";
					    echo "<meta http-equiv='refresh' content='0; konfirmasi.php'>";
					} else {
					
					$cek = mysqli_query ($koneksi, "SELECT * FROM cart where id_pembeli='$id_pembeli' AND id_keripik='$id_keripik'");
					if (mysqli_num_rows($cek)>0){
						
				  		echo "<script type='text/javascript'>
			     		alert('Produk keripik Sudah Ada di Keranjang !!!');
			      		</script>";
			      		echo "<meta http-equiv='refresh' content='0; cart.php'>";
					} else {
						$query ="INSERT INTO cart (id_keripik, id_pembeli, qty) VALUES ('$id_keripik','$id_pembeli',1)";
					
						$query1 = mysqli_query($koneksi, $query);
					
						echo "<script type='text/javascript'>
				     	alert('Produk keripik Berhasil Dimasukkan ke Keranjang !!!');
				      	</script>";
				      	echo "<meta http-equiv='refresh' content='0; index.php'>";
			
					}
				}
			}
		}
	}

	function jumlah_belanja(){
	include "koneksi.php";
		if(isset($_GET['add_keranjang'])){
			$id_pembeli=$_SESSION['id_pembeli'];
			
			$items=mysqli_query($koneksi, "SELECT * FROM cart WHERE id_pembeli='$id_pembeli'");
			
			$query=mysqli_num_rows($items);
		}

			else {
				
			$id_pembeli=$_SESSION['id_pembeli'];
			
			$items=mysqli_query($koneksi, "SELECT * FROM cart WHERE id_pembeli='$id_pembeli'");
			
			$query=mysqli_num_rows($items);
		}

		echo $query;
	} 
?>