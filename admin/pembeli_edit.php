<?php include 'header.php';?>
<?php
    include "koneksi.php";
    $data=mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pembeli WHERE id_pembeli='$_GET[id]'"));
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
                                <h2 class="pageheader-title">Edit Data Pembeli </h2>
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
                                            <div class="form-group" hidden="hidden">
                                                <label class="col-form-label">Id Pembeli</label>
                                                <input type="text" name="id_pembeli" value="<?php echo $data['id_pembeli'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Username</label>
                                                <input type="text" name="username" value="<?php echo $data['username'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Password</label>
                                                <input type="password" name="password" value="<?php echo $data['password'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Nama Pembeli</label>
                                                <input type="text" name="fullname" value="<?php echo $data['fullname'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Email</label>
                                                <input type="email" name="email" value="<?php echo $data['email'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Jenis Kelamin</label>
                                                <select class="form-control" name="jk">
                                                    <?php if ($data['jk']=='Laki-laki'){?>
                                                    <option value="Laki-laki" selected="selected">Laki-laki</option>
                                                    <option value="Perempuan">Perempuan</option>
                                                    <?php } else {?>
                                                    <option value="Laki-laki">Laki-laki</option>
                                                    <option value="Perempuan" selected="selected">Perempuan</option>
                                                    <?php } ;?>
                                                </select>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Telp</label>
                                                <input type="text" name="telp" value="<?php echo $data['telp'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label class="col-form-label">Alamat</label>
                                                <textarea class="form-control" rows="4" name="alamat"><?php echo $data['alamat'];?></textarea>
                                            </div>
                                            
                                            <button type="submit" name="submit" class="btn btn-rounded btn-primary">Edit</button>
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
    mysqli_query($koneksi, "UPDATE pembeli SET username='$_POST[username]', password='$_POST[password]', fullname='$_POST[fullname]', email='$_POST[email]', jk='$_POST[jk]', telp='$_POST[telp]', alamat='$_POST[alamat]' WHERE id_pembeli='$_POST[id_pembeli]'");

    echo"<script>alert('Data Berhasil Diedit!!!');window.location.href='pembeli.php'</script>";
}
?>