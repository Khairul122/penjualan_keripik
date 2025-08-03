<?php
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
include "koneksi.php";
session_start();
if (!isset($_SESSION['id_admin'])) {
	echo "<script>window.location.assign('index.php')</script>";
}
$tahun = $_POST['tahun'];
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
<?php
function format_indo2($date)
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
		<h2 align='center' style="margin-top: 5px;">Laporan Transaksi Penjualan Pertahun</h2>
		<h2 align='center' style="margin-top: 5px;">Tahun : <?php echo $tahun; ?></h2>
	</table>

	<table width="100%" border="1" cellspacing="5pt" cellpadding="5pt" style='font-family:times new roman; border-collapse: collapse;'>
		<tr>
			<th>No</th>
			<th>Bulan</th>
			<th align="center">Pendapatan</th>
		</tr>
		<?php
		include "koneksi.php";

		$no = 1;
		$total = 0;
		$hasil = mysqli_query($koneksi, "SELECT MONTHNAME(transaksi.tgl_pesan) as bulan, sum(transaksi.total) as total FROM pembeli, transaksi, ongkir WHERE transaksi.id_pembeli = pembeli.id_pembeli AND transaksi.id_ongkir=ongkir.id_ongkir AND transaksi.status='Selesai' AND year(transaksi.tgl_pesan)='$tahun' GROUP BY month(transaksi.tgl_pesan)");
		while ($data = mysqli_fetch_array($hasil)) {

			$total = $data['total'];
			$total1 = array($data['total']);
			$values = array_sum($total1);
			$tot += $values;
		?>
			<tr>
				<td align="center"><?php echo $no; ?></td>
				<td align="center"><?php echo format_indo2($data['bulan']); ?></td>
				<td align="center">Rp. <?php echo number_format($total, 0, ",", "."); ?></td>
			</tr>
		<?php $no++;
		}; ?>
		<td style="padding-right:10px;" colspan="2" align="center"><b>Total Pendapatan :</b></td>
		<td align="center" style="padding-right:0;">Rp. <?php echo number_format($tot, 0, ",", "."); ?></td>
	</table><br />
	<table align="right" style='50px; font-size:10pt; text-align: left; width: 70%'>
		<td style='border:0px solid black; padding: 20px; text-align: left; width: 60%'></td>
		<td align="center">Padang, <?php echo format_indo(date('Y-m-d')); ?><br />
			<br /><br /><br /><br />( <?php echo $pemilik; ?> )
		</td>
	</table>


	</body>

	</html>