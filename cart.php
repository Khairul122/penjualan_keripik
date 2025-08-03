<?php include 'header.php'; ?>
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
                        <h2 class="pageheader-title">Keranjang Belanja</h2>
                    </div>
                </div>
            </div>
            <!-- ============================================================== -->
            <!-- end pageheader  -->
            <!-- ============================================================== -->
            <div class="row">
                <!-- ============================================================== -->
                <!-- striped table -->
                <!-- ============================================================== -->
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="card">
                        <div class="card-body">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Keripik</th>
                                        <th scope="col">Harga</th>
                                        <th scope="col">Jumlah</th>
                                        <th scope="col">Subtotal</th>
                                        <th scope="col" width="18%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    include "koneksi.php";
                                    error_reporting(0);
                                    $total = 0;
                                    $id_pembeli = $_SESSION['id_pembeli'];

                                    $qty1 = mysqli_query($koneksi, "SELECT * FROM cart WHERE id_pembeli='$id_pembeli'");
                                    while ($data = mysqli_fetch_array($qty1)) {

                                        $id_cart = $data['id_cart'];
                                        $id_keripik = $data['id_keripik'];
                                        $qty = $data['qty'];

                                        $sul = mysqli_query($koneksi, "SELECT * FROM keripik WHERE id_keripik = '$id_keripik'");
                                        while ($keripik = mysqli_fetch_array($sul)) {

                                            $hrg = array($keripik['harga']);
                                            $nama = $keripik['nama_keripik'];
                                            $gambar = $keripik['gambar'];

                                            $harga = $keripik['harga'];
                                            $total = $harga * $qty;
                                            $values = array_sum($hrg);
                                            $totbayar += $values * $qty;

                                    ?>
                                            <tr>
                                                <td><img src="admin/produk/<?php echo $gambar; ?>" alt="image" width="80px" height="80px"></td>
                                                <td><?php echo $nama; ?></td>
                                                <td>Rp. <?php echo number_format($harga, 2, ',', '.'); ?></td>
                                                <td><?php echo $qty; ?></td>
                                                <td>Rp. <?php echo number_format($total, 2, ',', '.'); ?></td>
                                                <td>
                                                    <a href="cart_edit.php?id=<?php echo $data['id_keripik']; ?>" class="btn btn-rounded btn-success">Edit</a>
                                                    <a href="keripik_hapus.php?id=<?php echo $data['id_keripik']; ?>" class="btn btn-rounded btn-danger">Hapus</a>
                                                </td>
                                            </tr>
                                    <?php }
                                    } ?>
                                    <tr>
                                        <td colspan="4" align="right">Total Belanja :</td>
                                        <td>Rp. <?php echo number_format($totbayar, 2, ',', '.'); ?></td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="row" style="padding-top: 25px;">
                                <div class="col-sm-6 pb-2 pb-sm-4 pb-lg-0 pr-0">
                                    <a href="index.php" class="btn btn-space btn-light">Kembali Belanja</a>
                                </div>
                                <div class="col-sm-6 pl-0">
                                    <p class="text-right">
                                        <a href="checkout.php" type="submit" class="btn btn-space btn-primary">Checkout</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ============================================================== -->
                <!-- end striped table -->
                <!-- ============================================================== -->
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>