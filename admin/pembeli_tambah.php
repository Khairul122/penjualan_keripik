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
                                <h2 class="pageheader-title">Tambah Data Pembeli </h2>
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
                                                <label class="col-form-label">Username</label>
                                                <input type="text" name="username" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Password</label>
                                                <input type="password" name="password" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Nama Pembeli</label>
                                                <input type="text" name="fullname" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Email</label>
                                                <input type="email" name="email" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Jenis Kelamin</label>
                                                <select class="form-control" name="jk">
                                                    <option value="Laki-laki">Laki-laki</option>
                                                    <option value="Perempuan">Perempuan</option>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Telp</label>
                                                <input type="text" name="telp" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Alamat</label>
                                                <textarea class="form-control" rows="4" name="alamat"></textarea>
                                            </div>
                                            
                                            <button type="submit" name="submit" class="btn btn-rounded btn-primary">Simpan</button>
                                            <a href="pembeli.php" class="btn btn-rounded btn-danger">Kembali</a>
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
    mysqli_query($koneksi, "INSERT INTO pembeli VALUES (
        '',
        '$_POST[username]',
        '$_POST[password]',
        '$_POST[fullname]',
        '$_POST[email]',
        '$_POST[jk]',
        '$_POST[telp]',
        '$_POST[alamat]')");
    echo"<script>alert('Data Berhasil Disimpan!!!');window.location.href='pembeli.php'</script>";
}
?>