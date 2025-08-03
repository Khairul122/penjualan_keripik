<?php include 'header.php';?>
<?php
error_reporting(E_ALL^ (E_NOTICE|E_WARNING));
include "koneksi.php";
session_start();
    if (!isset($_SESSION['id_pembeli'])) {
        echo"<script>window.location.assign('login.php')</script>";
    }
?>
        <!-- ============================================================== -->
        <!-- wrapper  -->
        <!-- ============================================================== -->
        <div class="dashboard-wrapper">
            <div class="dashboard-ecommerce">
                <div class="container-fluid dashboard-content ">
                    <!-- ============================================================== -->
                    <!-- pageheader  -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="page-header">
                                <h2 class="pageheader-title">Konfirmasi Belanjaan </h2>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                    <div class="ecommerce-widget">
                        <div class="row">
                            <!-- ============================================================== -->
                      
                            <!-- ============================================================== -->

                                          <!-- recent orders  -->
                            <!-- ============================================================== -->
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">No Pesanan</th>
                                                        <th class="border-0">Total Pembelian</th>
                                                        <th class="border-0">Ongkos Kirim</th>
                                                        <th class="border-0">Total Biaya</th>
                                                        <th class="border-0">Status</th>
                                                        <th class="border-0" width="20%">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                        $total=0;
                                                        $id_pembeli = $_SESSION['id_pembeli'];

                                                        $qty1=mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_pembeli='$id_pembeli' AND status='Belum Lunas'");
                                                        while($data=mysqli_fetch_array($qty1)){

                                                            $id_transaksi = $data['id_transaksi'];
                                                            $id_pesanan = $data['id_pesanan'];
                                                            $id_ongkir = $data['id_ongkir'];
                                                            $total = $data['total'];

                                                        $ongkir=mysqli_query($koneksi, "SELECT * FROM ongkir WHERE id_ongkir = '$id_ongkir'");
                                                        while($data1=mysqli_fetch_array($ongkir)){

                                                            $tarif = $data1['tarif'];
                                                            $tot = $total - $tarif;
                                                            
                                                                            
                                                    ?>
                                                    <tr>
                                                        <td><?php echo $id_pesanan ;?></td>
                                                        <td>
                                                            Rp. <?php echo number_format($tot,0,",",".");?>
                                                        </td>
                                                        <td>Rp. <?php echo number_format($tarif,0,",",".");?></td>
                                                        <td>Rp. <?php echo number_format($total,0,",",".");?></td>
                                                        <td><?php echo $data['status'] ?></td>
                                                        <form method="POST">
                                                            <input type="text" value="<?php  echo  $id_transaksi; ?>" name="id_transaksi" hidden>
                                                        <td>
                                                            <button class="btn btn-rounded btn-danger" name="batal" title="Klik Disini Untuk Membatalkan Bookingan"> Batal</button>
                                                            </form>
                                                            <a href="konfirmasi_upload.php?id=<?php echo $id_transaksi ?>" class="btn btn-rounded btn-success" title="Klik Disini Untuk Upload Bukti Pembayaran"> Upload</a>
                                                        </td>
                                                    </tr>
                                                    <?php } } ;?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- ============================================================== -->
                            <!-- end recent orders  -->
                            <!-- ============================================================== -->
                        </div>
                    </div>
                </div>
            </div>

<?php include 'footer.php';?>
<?php
error_reporting(0);
include "koneksi.php";
if(isset($_POST['batal'])){
    mysqli_query($koneksi, "UPDATE booking SET status='Batal' WHERE id_booking='$_POST[id_booking]'");

    echo"<script>alert('Data Berhasil Dibatalkan!!!');window.location.href='riwayat.php'</script>";
}
?>