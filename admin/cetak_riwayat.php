<?php
error_reporting(E_ALL ^ (E_NOTICE | E_WARNING));
include "koneksi.php";
session_start();
if (!isset($_SESSION['id_admin'])) {
    echo "<script>window.location.assign('index.php')</script>";
}
$id_pembeli = $_POST['id_pembeli'];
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

    <?php if(empty($id_pembeli)): ?>
    <table>
        <h2 align='center' style="margin-top: 5px;">Laporan Riwayat Semua Pelanggan</h2>
    </table>

    <table width="100%" border="1" cellspacing="5pt" cellpadding="5pt" style='font-family:times new roman; border-collapse: collapse;'>
        <tr>
            <th width="5%">No</th>
            <th width="15%">Nama Pelanggan</th>
            <th width="15%">Email</th>
            <th width="15%">Telepon</th>
            <th width="20%">Alamat</th>
            <th width="10%">Total Transaksi</th>
            <th width="10%">Total Belanja</th>
            <th width="10%">Terakhir Belanja</th>
        </tr>
        <?php
        $no = 1;
        $grand_total = 0;
        $total_transaksi_semua = 0;
        
        $hasil = mysqli_query($koneksi, "SELECT p.*, 
                                            COUNT(t.id_transaksi) as jml_transaksi,
                                            COALESCE(SUM(t.total), 0) as total_belanja,
                                            MAX(t.tgl_pesan) as terakhir_belanja
                                         FROM pembeli p 
                                         LEFT JOIN transaksi t ON p.id_pembeli = t.id_pembeli AND t.status = 'Selesai'
                                         GROUP BY p.id_pembeli 
                                         ORDER BY p.fullname ASC");
        
        while ($data = mysqli_fetch_array($hasil)) {
            $total_belanja = $data['total_belanja'];
            $jml_transaksi = $data['jml_transaksi'];
            $terakhir_belanja = $data['terakhir_belanja'] ? format_indo($data['terakhir_belanja']) : 'Belum Pernah';
            
            $grand_total += $total_belanja;
            $total_transaksi_semua += $jml_transaksi;
        ?>
            <tr>
                <td align="center"><?php echo $no; ?></td>
                <td><?php echo $data['fullname']; ?></td>
                <td><?php echo $data['email']; ?></td>
                <td><?php echo $data['telp']; ?></td>
                <td><?php echo $data['alamat']; ?></td>
                <td align="center"><?php echo $jml_transaksi; ?></td>
                <td align="center">Rp. <?php echo number_format($total_belanja, 0, ",", "."); ?></td>
                <td align="center"><?php echo $terakhir_belanja; ?></td>
            </tr>
        <?php 
            $no++;
        }; ?>
        <tr style="background-color: #f0f0f0; font-weight: bold;">
            <td colspan="5" align="center"><b>TOTAL KESELURUHAN</b></td>
            <td align="center"><?php echo $total_transaksi_semua; ?></td>
            <td align="center">Rp. <?php echo number_format($grand_total, 0, ",", "."); ?></td>
            <td align="center">-</td>
        </tr>
    </table><br />
    
    <?php else: 
        $data_pembeli = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pembeli WHERE id_pembeli = '$id_pembeli'"));
    ?>
    
    <table>
        <h2 align='center' style="margin-top: 5px;">Laporan Riwayat Pelanggan</h2>
        <h3 align='center' style="margin-top: 5px;">Pelanggan: <?php echo $data_pembeli['fullname']; ?></h3>
    </table>

    <table width="100%" border="1" cellspacing="5pt" cellpadding="5pt" style='font-family:times new roman; border-collapse: collapse;'>
        <tr>
            <th width="5%">No</th>
            <th width="15%">Kode Pesanan</th>
            <th width="15%">Tanggal Pesan</th>
            <th width="20%">Produk</th>
            <th width="10%">Qty</th>
            <th width="10%">Harga Satuan</th>
            <th width="10%">Subtotal</th>
            <th width="10%">Ongkir</th>
            <th width="15%">Total</th>
            <th width="10%">Status</th>
        </tr>
        <?php
        $no = 1;
        $grand_total = 0;
        $total_qty = 0;
        
        $hasil = mysqli_query($koneksi, "SELECT t.*, o.kota, o.tarif, p.harga as harga_pesanan, p.qty as qty_pesanan, k.nama_keripik
                                       FROM transaksi t 
                                       JOIN ongkir o ON t.id_ongkir = o.id_ongkir
                                       JOIN pesanan p ON t.id_pesanan = p.id_pesanan
                                       JOIN keripik k ON p.id_keripik = k.id_keripik
                                       WHERE t.id_pembeli = '$id_pembeli'
                                       ORDER BY t.tgl_pesan DESC");
        
        while ($data = mysqli_fetch_array($hasil)) {
            $subtotal = $data['harga_pesanan'];
            $ongkir = $data['tarif'];
            $total = $data['total'];
            $qty = $data['qty_pesanan'];
            $harga_satuan = $subtotal / $qty;
            
            $grand_total += $total;
            $total_qty += $qty;
        ?>
            <tr>
                <td align="center"><?php echo $no; ?></td>
                <td align="center"><?php echo $data['id_pesanan']; ?></td>
                <td align="center"><?php echo format_indo($data['tgl_pesan']); ?></td>
                <td><?php echo $data['nama_keripik']; ?></td>
                <td align="center"><?php echo $qty; ?></td>
                <td align="center">Rp. <?php echo number_format($harga_satuan, 0, ",", "."); ?></td>
                <td align="center">Rp. <?php echo number_format($subtotal, 0, ",", "."); ?></td>
                <td align="center">Rp. <?php echo number_format($ongkir, 0, ",", "."); ?></td>
                <td align="center">Rp. <?php echo number_format($total, 0, ",", "."); ?></td>
                <td align="center"><?php echo $data['status']; ?></td>
            </tr>
        <?php 
            $no++;
        }; ?>
        <tr style="background-color: #f0f0f0; font-weight: bold;">
            <td colspan="4" align="center"><b>TOTAL KESELURUHAN</b></td>
            <td align="center"><?php echo $total_qty; ?></td>
            <td colspan="3" align="center">-</td>
            <td align="center">Rp. <?php echo number_format($grand_total, 0, ",", "."); ?></td>
            <td align="center">-</td>
        </tr>
    </table><br />
    
    <table width="100%" style='font-family:times new roman;'>
        <tr>
            <td width="50%">
                <strong>Ringkasan Pelanggan:</strong><br>
                Total Transaksi: <?php echo ($no-1); ?> kali<br>
                Total Pembelian: Rp. <?php echo number_format($grand_total, 0, ",", "."); ?><br>
                Total Item: <?php echo $total_qty; ?> pcs
            </td>
            <td width="50%"></td>
        </tr>
    </table><br />
    
    <?php endif; ?>
    
    <table align="right" style='font-size:10pt; text-align: left; width: 60%'>
        <td style='border: 0px solid black; padding: 20px; text-align: left; width: 60%'></td>
        <td align="center">Padang, <?php echo format_indo(date('Y-m-d')); ?><br />
            <br /><br /><br /><br />( <?php echo $pemilik; ?> )
        </td>
    </table>
</center>
</body>
</html>