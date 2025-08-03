<?php include 'header.php';?>
<?php
    include "koneksi.php";
    $data=mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM ongkir WHERE id_ongkir='$_GET[id]'"));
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
                                            <div class="form-group" hidden="hidden">
                                                <label for="inputText3" class="col-form-label">Id Ongkir</label>
                                                <input id="inputText3" type="text" name="id_ongkir" value="<?php echo $data['id_ongkir'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Kota / Kabupaten</label>
                                                <input id="inputText3" type="text" name="kota" value="<?php echo $data['kota'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Tarif</label>
                                                <input id="inputText3" type="text" name="tarif" value="<?php echo $data['tarif'];?>" class="form-control">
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
    mysqli_query($koneksi, "UPDATE ongkir SET kota='$_POST[kota]', tarif='$_POST[tarif]' WHERE id_ongkir='$_POST[id_ongkir]'");

    echo"<script>alert('Data Berhasil Diedit!!!');window.location.href='ongkir.php.'</script>";
}
?>