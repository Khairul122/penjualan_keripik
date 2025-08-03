<?php include 'header.php';?>
<?php
  function format_indo($date){
    
      $BulanIndo = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

      $tahun = substr($date, 0, 4);               
      $bulan = substr($date, 5, 2);
      $tgl   = substr($date, 8, 2);

      $result = $tgl . " " . $BulanIndo[(int)$bulan-1]. " ". $tahun;
      return($result);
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
                                <h2 class="pageheader-title">Data Transaksi </h2>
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
                                    <h5 class="card-header">Daftar Transaksi Pembeli</h5>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">Bukti</th>
                                                        <th class="border-0">No Pesanan</th>
                                                        <th class="border-0">Nama Pembeli</th>
                                                        <th class="border-0">Tanggal Pesan</th>
                                                        <th class="border-0">Total Pembayaran</th>
                                                        <th class="border-0">Status</th>
                                                        <th class="border-0" width="17%">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        include "koneksi.php";
                                                        $sql = mysqli_query($koneksi, "SELECT * FROM pembeli, transaksi WHERE transaksi.id_pembeli = pembeli.id_pembeli");
                                                                                        
                                                        while($data = mysqli_fetch_array($sql)){

                                                    ;?>
                                                    <tr>
                                                        <td><img src="bukti/<?php echo $data['bukti']; ?>" alt="image" width="80px" height="80px"></td>
                                                        <td><?php echo $data['id_pesanan'];?></td>
                                                        <td><?php echo $data['fullname'];?></td>
                                                        <td><?php echo format_indo($data['tgl_pesan']);?></td>
                                                        <td>Rp. <?php echo number_format($data['total'],0,",",".");?></td>
                                                        <td><?php echo $data['status'];?></td>
                                                        <td>
                                                            <?php if ($data['status']=='Belum Lunas'){?>
                                                            <a href="transaksi_edit.php?id=<?php echo $data['id_transaksi'];?>" class="btn btn-rounded btn-warning">Edit</a>
                                                            <a href="transaksi_detail.php?id=<?php echo $data['id_transaksi'];?>" class="btn btn-rounded btn-success">Detail</a>
                                                            <?php } else if ($data['status']=='Pending'){?>
                                                            <a href="transaksi_edit.php?id=<?php echo $data['id_transaksi'];?>" class="btn btn-rounded btn-warning">Edit</a>
                                                            <a href="transaksi_detail.php?id=<?php echo $data['id_transaksi'];?>" class="btn btn-rounded btn-success">Detail</a>
                                                            <?php } else if ($data['status']=='Proses Packing'){?>
                                                            <a href="transaksi_edit.php?id=<?php echo $data['id_transaksi'];?>" class="btn btn-rounded btn-warning">Edit</a>
                                                            <a href="transaksi_detail.php?id=<?php echo $data['id_transaksi'];?>" class="btn btn-rounded btn-success">Detail</a>
                                                            <?php } else if ($data['status']=='Selesai'){?>
                                                            <a href="transaksi_detail.php?id=<?php echo $data['id_transaksi'];?>" class="btn btn-rounded btn-success">Detail</a>
                                                            <?php } else if ($data['status']=='Batal'){?>
                                                            <a href="transaksi_detail.php?id=<?php echo $data['id_transaksi'];?>" class="btn btn-rounded btn-danger">Detail</a>
                                                            <?php } ?>
                                                        </td>
                                                    </tr>
                                                    <?php } ;?>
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