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
                                <h2 class="pageheader-title">Data Laporan Perhari </h2>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                    <div class="ecommerce-widget">
                        <div class="row">
                            <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 col-8">
                                <div class="card">
                                    <div class="card-body">
                                        <form method="POST" action="cetak_perhari.php" enctype="multipart/form-data" target="_blank">
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Tanggal</label>
                                                <select class="form-control" name="tanggal">
                                                    <option value="">Pilih Tanggal...</option>
                                                    <?php
                                                        include "koneksi.php";
                                                        $q  = "SELECT DISTINCT tgl_pesan from transaksi";
                                                        $result = mysqli_query($koneksi, $q);
                                                        while($qq = mysqli_fetch_array($result)){
                                                          $id = $qq['tgl_pesan'];

                                                          echo "<option value='$id'>$id</option>";
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Pemilik</label>
                                                <input type="text" name="pemilik" class="form-control">
                                            </div>
                                            
                                            <button type="submit" name="submit" class="btn btn-rounded btn-primary">Cetak</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <!-- ============================================================== -->
                        <!-- end basic form  -->
                        <!-- ============================================================== -->
                        </div>
                    </div>
                </div>
            </div>

<?php include 'footer.php';?>