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
                                <h2 class="pageheader-title">Data Admin </h2>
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
                                    <h5 class="card-header"><a href="admin_tambah.php" class="btn btn-rounded btn-primary">Tambah Data Admin</a></h5>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">No</th>
                                                        <th class="border-0">Username</th>
                                                        <th class="border-0">Password</th>
                                                        <th class="border-0">Nama Pengguna</th>
                                                        <th class="border-0" width="17%">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        include "koneksi.php";
                                                        $no=1;
                                                        $sql = mysqli_query($koneksi, "SELECT * FROM admin");
                                                        while($data = mysqli_fetch_array($sql)){
                                                    ;?>
                                                    <tr>
                                                        <td><?php echo $no++;?></td>
                                                        <td><?php echo $data['username'];?></td>
                                                        <td><?php echo $data['password'];?></td>
                                                        <td><?php echo $data['nama'];?></td>
                                                        <td>
                                                            <?php if ($data['id_admin']==$_SESSION['id_admin']){?>
                                                            <a href="admin_profil.php" class="btn btn-rounded btn-primary">Detail</a>
                                                            <?php } else {?>
                                                            <a href="admin_edit.php?id=<?php echo $data['id_admin'];?>" class="btn btn-rounded btn-success">Edit</a>
                                                            <a href="admin_hapus.php?id=<?php echo $data['id_admin'];?>" class="btn btn-rounded btn-danger">Hapus</a>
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