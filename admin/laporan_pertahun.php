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
                                <h2 class="pageheader-title">Data Laporan Pertahun </h2>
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
                                        <form method="POST" action="cetak_pertahun.php" enctype="multipart/form-data" target="_blank">
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Tahun</label>
                                                <select class="form-control" name="tahun">
                                                    <option value="">Pilih Tahun...</option>
                                                    <?php
                                                        $mulai= date('Y') - 5;
                                                        for($i = $mulai;$i<$mulai + 20;$i++){
                                                          $sel = $i == date('Y');
                                                          echo '<option value="'.$i.'"'.$sel.'>'.$i.'</option>';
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