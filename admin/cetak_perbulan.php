<?php
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
include "koneksi.php";
session_start();
if (!isset($_SESSION['id_admin'])) {
	echo "<script>window.location.assign('index.php')</script>";
}
$bulan = $_POST['bulan'];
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
<?php if ($bulan == "01") {
	$bulan1 = "Januari";
} ?>
<?php if ($bulan == "02") {
	$bulan1 = "Februari";
} ?>
<?php if ($bulan == "03") {
	$bulan1 = "Maret";
} ?>
<?php if ($bulan == "04") {
	$bulan1 = "April";
} ?>
<?php if ($bulan == "05") {
	$bulan1 = "Mei";
} ?>
<?php if ($bulan == "06") {
	$bulan1 = "Juni";
} ?>
<?php if ($bulan == "07") {
	$bulan1 = "Juli";
} ?>
<?php if ($bulan == "08") {
	$bulan1 = "Agustus";
} ?>
<?php if ($bulan == "09") {
	$bulan1 = "September";
} ?>
<?php if ($bulan == "10") {
	$bulan1 = "Oktober";
} ?>
<?php if ($bulan == "11") {
	$bulan1 = "November";
} ?>
<?php if ($bulan == "12") {
	$bulan1 = "Desember";
} ?>

<center><br />
	<table>
		<h1 align='center' style="margin-bottom: 0;margin-top: 0;">Pisang Salay Keripik Balado Dua Putri</h1>
		<h5 align='center' style="margin: 5px 0 5px;">Jl. Raya Padang-Painan Km21, Cindakir Kecamatan Bungus Teluk Kabung</h5>
		<hr width="100%" height="20%" align='center'>
	</table>

	<table>
		<h2 align='center' style="margin-top: 5px;">Laporan Transaksi Penjualan Perbulan</h2>
		<h2 align='center' style="margin-top: 5px;">Bulan : <?php echo $bulan1; ?> <?php echo $tahun; ?></h2>
	</table>

	<table width="100%" border="1" cellspacing="5pt" cellpadding="5pt" style='font-family:times new roman; border-collapse: collapse;'>
		<tr>
			<th width="5%">No</th>
			<th width="15%">Tanggal Transaksi</th>
			<th width="15%"align="center">Barang</th>
			<th width="15%"align="center">Jumlah</th>
			<th width="15%"align="center">Total</th>
		</tr>
		<?php
		include "koneksi.php";

		$no = 1;
		$total = 0;
		$hasil = mysqli_query($koneksi, "SELECT * FROM keripik, transaksi, pesanan WHERE pesanan.id_keripik = keripik.id_keripik AND transaksi.id_pesanan=pesanan.id_pesanan AND transaksi.status='Selesai' AND month(transaksi.tgl_pesan)='$bulan' AND year(transaksi.tgl_pesan)='$tahun'");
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
				<td align="center"><?php echo format_indo($data['tgl_pesan']); ?></td>
				<td align="center"><?php echo $data['nama_keripik']; ?></td>
				<td align="center"><?php echo number_format($data['qty'], 0, ",", "."); ?></td>
				<td align="center">Rp. <?php echo number_format($total, 0, ",", "."); ?></td>
			</tr>
		<?php $no++;
		}; ?>
		<td style="padding-right:10px;" colspan="4" align="center"><b>Total Pendapatan :</b></td>
		<td align="center" style="padding-right:0;">Rp. <?php echo number_format($tot, 0, ",", "."); ?></td>
	</table><br />
	<table align="right" style='font-size:10pt; text-align: left; width: 70%'>
		<td style='border:0px solid black; padding: 20px; text-align: left; width: 60%'></td>
		<td align="center">Padang, <?php echo format_indo(date('Y-m-d')); ?><br />
			<br /><br /><br /><br />( <?php echo $pemilik; ?> )
		</td>
	</table>


	</body>

	</html>