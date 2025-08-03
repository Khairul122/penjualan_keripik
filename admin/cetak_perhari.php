<?php
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
include "koneksi.php";
session_start();
if (!isset($_SESSION['id_admin'])) {
	echo "<script>window.location.assign('index.php')</script>";
}
$tanggal = $_POST['tanggal'];
$pemilik = $_POST['pemilik'];
echo "<body onLoad='javascript:window:print()' _blank>";
?>
<?php
function format_indo($date)
{

	$BulanIndo = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

	$tahun = substr($date, 0, 4);
	$bulan = substr($date, 5, 2);
	$tgl   = substr($date, 8, 2);

	$result = $tgl . " " . $BulanIndo[(int)$bulan - 1] . " " . $tahun;
	return ($result);
}

?>

<center><br />
	<table>
		<h1 align='center' style="margin-bottom: 0;margin-top: 0;">Pisang Salay Keripik Balado Dua Putri</h1>
		<h5 align='center' style="margin: 5px 0 5px;">Jl. Raya Padang-Painan Km21, Cindakir Kecamatan Bungus Teluk Kabung</h5>
		<hr width="100%" height="20%" align='center'>
	</table>

	<table>
		<h2 align='center' style="margin-top: 5px;">Laporan Transaksi Penjualan Perhari</h2>
		<h2 align='center' style="margin-top: 5px;">Tanggal : <?php echo format_indo($tanggal); ?></h2>
	</table>

	<table width="100%" border="1" cellspacing="5pt" cellpadding="5pt" style='font-family:times new roman; border-collapse: collapse;'>
		<tr>
			<th width="5%">No</th>
			<th width="10%">No Transaksi</th>
			<th width="10%">Nama Pemesan</th>
			<th width="10%"align="center">Alamat</th>
			<th width="10%"align="center">Biaya</th>
			<th width="10%"align="center">Ongkir</th>
			<th width="10%"align="center">Pendapatan</th>
		</tr>
		<?php
		include "koneksi.php";

		$no = 1;
		$total = 0;
		$hasil = mysqli_query($koneksi, "SELECT * FROM pembeli, transaksi, ongkir WHERE transaksi.id_pembeli = pembeli.id_pembeli AND transaksi.id_ongkir=ongkir.id_ongkir AND transaksi.status='Selesai' AND transaksi.tgl_pesan='$tanggal'");
		while ($data = mysqli_fetch_array($hasil)) {

			$total = $data['total'];
			$ongkir = $data['tarif'];
			$biaya = $total - $ongkir;;

			$total1 = array($data['total']);
			$values = array_sum($total1);
			$tot += $values;
		?>
			<tr>
				<td align="center"><?php echo $no; ?></td>
				<td align="center"><?php echo $data['id_pesanan']; ?></td>
				<td align="center"><?php echo $data['fullname']; ?></td>
				<td align="center"><?php echo $data['alamat']; ?></td>
				<td align="center">Rp. <?php echo number_format($biaya, 0, ",", "."); ?></td>
				<td align="center">Rp. <?php echo number_format($ongkir, 0, ",", "."); ?></td>
				<td align="center">Rp. <?php echo number_format($total, 0, ",", "."); ?></td>
			</tr>
		<?php $no++;
		}; ?>
		<td style="padding-right:10px;" colspan="6" align="center"><b>Total Pendapatan :</b></td>
		<td align="center" style="padding-right:0;">Rp. <?php echo number_format($tot, 0, ",", "."); ?></td>
	</table><br />
	<table align="right" style='font-size:10pt; text-align: left; width: 60%'>
		<td style='border: 0px solid black; padding: 20px; text-align: left; width: 60%'></td>
		<td align="center">Padang, <?php echo format_indo(date('Y-m-d')); ?><br />
			<br /><br /><br /><br />( <?php echo $pemilik; ?> )
		</td>
	</table>


	</body>

	</html>