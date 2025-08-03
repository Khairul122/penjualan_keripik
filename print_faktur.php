<?php
include "koneksi.php";
session_start();
    if (!isset($_SESSION['id_pembeli'])) {
        echo"<script>window.location.assign('login.php')</script>";
    }
?>

<html>
<head>
<title>Pisang Salay Keripik Balado Dua Putri</title>

</head>
<body style='font-family:times new roman;' onload="javascript:window.print()">
<?php
	function format_indo($date){
    
      	$BulanIndo = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

      	$tahun = substr($date, 0, 4);               
      	$bulan = substr($date, 5, 2);
      	$tgl   = substr($date, 8, 2);

     	$result = $tgl . " " . $BulanIndo[(int)$bulan-1]. " ". $tahun;
      	return($result);
    }

	$dat = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pembeli, transaksi WHERE transaksi.id_pembeli = pembeli.id_pembeli ORDER BY transaksi.id_transaksi DESC"));
			$id_pesanan = $dat['id_pesanan'];

?>

<center><br/>
<table>
<h1 align ='center' style="margin-bottom: 0;margin-top: 0;">Pisang Salay Keripik Balado Dua Putri</h1>
<h5 align ='center' style="margin: 5px 0 5px;">Jl. Raya Padang-Painan Km21, Cindakir Kecamatan Bungus Teluk Kabung</h5>
<hr width="100%" height="20%" align='center'>
</table>

<table>
<h2 align ='center' style="margin-top: 5px;">Faktur Transaksi</h2>
</table>

<table style='width:50%; font-size:12pt; font-family:times new roman; border-collapse: collapse;' border = '0' align='left'>

	<tr><th width='40%' scope='row' align='left'>Nomor Pesanan</th> <td>: <?php  echo  $dat['id_pesanan']; ?></td></tr>
	<tr><th width='40%' scope='row' align='left'>Nama Lengkap</th> <td>: <?php echo $dat['fullname'];?></td></tr>
	<tr><th width='40%' scope='row' align='left'>Alamat</th> <td>: <?php echo $dat['alamat'];?></td></tr>
	<tr><th width='40%' scope='row' align='left'>NoHp</th> <td>: <?php echo $dat['telp'];?></td></tr>
	<tr><th width='40%' scope='row' align='left'>Email</th> <td>: <?php echo $dat['email'];?></td></tr>

</table>

<br/><br/><br/><br/><br/><br/><br/>
<table width="100%" border="1" cellspacing="5pt" cellpadding="5pt" style='font-family:times new roman; border-collapse: collapse;'>
	<tr>
		<th>NO</th>
		<th>Nama Keripik</th>
		<th align="center">Harga</th>
        <th align="center">Jumlah</th>
        <th align="center">Subtotal</th>              
	</tr>
	<?php
		$tot = 0;
		$no = 1;
		$hasil = mysqli_query($koneksi, "SELECT * FROM transaksi, keripik, pesanan, ongkir WHERE transaksi.id_pesanan=pesanan.id_pesanan AND pesanan.id_keripik=keripik.id_keripik AND transaksi.id_ongkir=ongkir.id_ongkir AND transaksi.id_pesanan=pesanan.id_pesanan AND transaksi.id_pesanan='$id_pesanan'");
		while($data=mysqli_fetch_array($hasil)){
			$ongkir = $data['tarif'];
			$harga = $data['harga'];
			$total = $data['total'];
			$qty = $data['qty'];
			$totharga = $harga * $qty;

			$harga1 = array($data['harga']);
			$values = array_sum($harga1);
		    $tot += $values * $qty;
			$totbayar = $tot + $ongkir;
	?>
	<tr>
		<td align="center"><?php echo $no; ?></td>
		<td align="center"><?php echo $data['nama_keripik']; ?></td>
		<td align="center">Rp. <?php echo number_format($harga,0,",",".");?></td>
		<td align="center"><?php echo $data['qty']; ?></td>
		<td align="center">Rp. <?php echo number_format($totharga,0,",",".");?></td>
	</tr>
	<?php 
	$no++;
	} 
	;?>
	<td style="padding-right:10px;" colspan="4" align="right"><b>Total :</b></td><td align="right" style="padding-right:0;">Rp. <?php echo number_format($tot,0,",",".");?></td>
	<tr><td style="padding-right:10px;" colspan="4" align="right"><b>Tarif Kirim :</b></td><td align="right" style="padding-right:0;">Rp. <?php echo number_format($ongkir,0,",",".");?></td></tr>
	<td style="padding-right:10px;" colspan="4" align="right"><b>Total Keseluruhan :</b></td><td align="right" style="padding-right:0;">Rp. <?php echo number_format($totbayar,0,",",".");?></td>
</table><br/>

<table width="100%" border="0" cellspacing="0" cellpadding="0">
	<td><ol>
    <li> Silahkan anda melakukan konfirmasi pembayaran ke Bank yang sudah kami tetapkan .</li>
	<li>Bank BRI dengan No rekening 234.</li>
    <li>Setelah melakukan transaksi pembayaran, silahkan lakukan konfirmasi pembayaran dimenu yang sudah kami sediakan.</li>
    <li>Barang akan kami kirim ke alamat setelah anda melakukan konfirmasi pembayaran</li>
    <li>Bukti pemesanan ini harap di simpan.</li>
    <li>Jika Pembayaran Tidak Dilakukan Selama 24 Jam Maka Akan kami Batalkan Pesanan Anda.</li>
    </ol></td>                          
	<tr><td></td></tr>                            
</table>

</body>
</html>