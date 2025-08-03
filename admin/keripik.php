<?php include 'header.php';?>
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
                                <h2 class="pageheader-title">Data Keripik </h2>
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
                                    <h5 class="card-header"><a href="keripik_tambah.php" class="btn btn-rounded btn-primary">Tambah Data Keripik</a></h5>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">No</th>
                                                        <th class="border-0">Image</th>
                                                        <th class="border-0">Nama Produk</th>
                                                        <th class="border-0">Harga</th>
                                                        <th class="border-0">Stok</th>
                                                        <th class="border-0" width="17%">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        include "koneksi.php";
                                                        $no=1;
                                                        $sql = mysqli_query($koneksi, "SELECT * FROM keripik");
                                                        while($data = mysqli_fetch_array($sql)){
                                                    ;?>
                                                    <tr>
                                                        <td><?php echo $no++;?></td>
                                                        <td>
                                                            <div class="m-r-10"><img src="produk/<?php echo $data['gambar'];?>" alt="user" class="rounded" width="45"></div>
                                                        </td>
                                                        <td><?php echo $data['nama_keripik'];?></td>
                                                        <td>Rp. <?php echo number_format($data['harga'],2,',','.');?></td>
                                                        <td><?php echo $data['stok'];?></td>
                                                        <td>
                                                            <a href="keripik_edit.php?id=<?php echo $data['id_keripik'];?>" class="btn btn-rounded btn-success">Edit</a>
                                                            <a href="keripik_hapus.php?id=<?php echo $data['id_keripik'];?>" class="btn btn-rounded btn-danger">Hapus</a>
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