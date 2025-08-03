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
                                <h2 class="pageheader-title">Tambah Data Ongkir </h2>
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
                                        <form method="POST" enctype="multipart/form-data">
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Kota / Kabupaten</label>
                                                <input id="inputText3" type="text" name="kota" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Tarif</label>
                                                <input id="inputText3" type="text" name="tarif" class="form-control">
                                            </div>
                                            
                                            <button type="submit" name="submit" class="btn btn-rounded btn-primary">Simpan</button>
                                            <a href="ongkir.php" class="btn btn-rounded btn-danger">Kembali</a>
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

<?php
error_reporting(0);
include "koneksi.php";
if(isset($_POST['submit'])){
    mysqli_query($koneksi, "INSERT INTO ongkir VALUES (
        '',
        '$_POST[kota]',
        '$_POST[tarif]')");
    echo"<script>alert('Data Berhasil Disimpan!!!');window.location.href='ongkir.php.'</script>";
}
?>