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
                                <h2 class="pageheader-title">Riwayat Belanjaan </h2>
                            </div>
                        </div>
                    </div>

                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                    <div class="ecommerce-widget">
                        <div class="row">
                            <!-- ============================================================== -->
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                                <div class="card">
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">No</th>
                                                        <th class="border-0">No Pesanan</th>
                                                        <th class="border-0">Harga</th>
                                                        <th class="border-0">Ongkir</th>
                                                        <th class="border-0">Total Biaya</th>
                                                        <th class="border-0">Status</th>
                                                        <th class="border-0" width="17%">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php 
                                                        $total=0;
                                                        $no = 1;
                                                        $id_pembeli = $_SESSION['id_pembeli'];

                                                        $qty1=mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id_pembeli=$id_pembeli ORDER BY id_transaksi DESC");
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
                                                    <?php if ($data['status']=='Belum Lunas'){?>
                                                    <?php } else {?>
                                                    <tr>
                                                        <td><?php echo $no ?></td>
                                                        <td><?php echo $id_pesanan ?></td>
                                                        <td>Rp. <?php echo number_format($tot,0,",",".");?></td>
                                                        <td>Rp. <?php echo number_format($tarif,0,",",".");?></td>
                                                        <td>Rp. <?php echo number_format($total,0,",",".");?></td>
                                                        <td><?php echo $data['status'] ?></td>
                                                        <td>
                                                            <a href="transaksi_detail.php?id=<?php echo $id_transaksi ?>" class="btn btn-rounded btn-success" title="Klik Disini Untuk Upload Bukti Pembayaran"> Detail</a>
                                                        </td>
                                                    </tr>
                                                    <?php $no++; } ?>
                                                    <?php 
                                                    }
                                                    } ?>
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