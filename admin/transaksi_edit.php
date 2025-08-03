<?php include 'header.php';?>
<?php
    include "koneksi.php";
    $data=mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pembeli, transaksi WHERE transaksi.id_pembeli = pembeli.id_pembeli AND transaksi.id_transaksi='$_GET[id]'"));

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
                                <h2 class="pageheader-title">Edit Transaksi</h2>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">Bukti Pembayaran</h5>
                                    <div class="card-body">
                                    <p><img src="bukti/<?php echo $data['bukti'];?>" width="170px"></p>  
                                </div>
                            </div>
                        </div>
                        <!-- ============================================================== -->
                        <!-- Daftar form -->
                        <!-- ============================================================== -->
                        <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">Silahkan Daftar</h5>
                                <div class="card-body">
                                    <form method="post">
                                        <div class="form-group row" hidden="hidden">
                                            <label class="col-3 col-lg-2 col-form-label text-right">ID Transaksi</label>
                                            <div class="col-9 col-lg-10">
                                                <input type="text" required="" name="id_transaksi" value="<?php echo $data['id_transaksi'] ;?>" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-2 col-form-label text-right">Nama Pembeli</label>
                                            <div class="col-9 col-lg-10">
                                                <input type="text" name="fullname" value="<?php echo $data['fullname'] ;?>" class="form-control" disabled="disabled">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-2 col-form-label text-right">Alamat</label>
                                            <div class="col-9 col-lg-10">
                                                <input type="text" required="" name="alamat" value="<?php echo $data['alamat'] ;?>" class="form-control" disabled="disabled">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-2 col-form-label text-right">Total Bayar</label>
                                            <div class="col-9 col-lg-10">
                                                <input type="text" required="" name="total" value="Rp. <?php echo number_format($data['total'],0,",",".");?>" class="form-control" disabled="disabled">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-2 col-form-label text-right">Status</label>
                                            <div class="col-9 col-lg-10">
                                                <select class="form-control" name="status">
                                                    <?php if ($data['status']=='Belum Lunas'){?>
                                                      <option value="Belum Dibayar" selected>Belum Dibayar</option>
                                                      <option value="Pending">Pending</option>
                                                      <option value="Proses Packing">Proses Packing</option>
                                                      <option value="Dikirim">Dikirim</option>
                                                      <option value="Selesai">Selesai</option>
                                                      <option value="Batal">Batal</option>

                                                    <?php } else if ($data['status']=='Pending'){?>
                                                      <option value="Belum Dibayar">Belum Dibayar</option>
                                                      <option value="Pending" selected>Pending</option>
                                                      <option value="Proses Packing">Proses Packing</option>
                                                      <option value="Dikirim">Dikirim</option>
                                                      <option value="Selesai">Selesai</option>
                                                      <option value="Batal">Batal</option>

                                                    <?php } else if ($data['status']=='Proses Packing'){?>
                                                      <option value="Belum Dibayar">Belum Dibayar</option>
                                                      <option value="Pending">Pending</option>
                                                      <option value="Proses Packing" selected>Proses Packing</option>
                                                      <option value="Dikirim">Dikirim</option>
                                                      <option value="Selesai">Selesai</option>
                                                      <option value="Batal">Batal</option>
                                                    <?php } else if ($data['status']=='Dikirim'){?>
                                                      <option value="Belum Dibayar">Belum Dibayar</option>
                                                      <option value="Pending">Pending</option>
                                                      <option value="Proses Packing">Proses Packing</option>
                                                      <option value="Dikirim" selected>Dikirim</option>
                                                      <option value="Selesai">Selesai</option>
                                                      <option value="Batal">Batal</option>
                                                    <?php } ?>
                                                </select>       
                                            </div>
                                        </div>
                                        
                                        <div class="row pt-2 pt-sm-5">
                                            <div class="col-sm-6 pb-2 pb-sm-4 pb-lg-0 pr-0">
                                                
                                            </div>
                                            <div class="col-sm-6 pl-0">
                                                <p class="text-right">
                                                    <button type="submit" name="submit" class="btn btn-space btn-primary">Submit</button>
                                                </p>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <!-- ============================================================== -->
                        <!-- end horizontal form -->
                        <!-- ============================================================== -->
                    </div>      
                </div>

<?php include 'footer.php';?>

<?php
error_reporting(0);
if(isset($_POST['submit'])){
mysqli_query($koneksi, "UPDATE transaksi SET status='$_POST[status]' where id_transaksi='$_POST[id_transaksi]'");

echo "<script type='text/javascript'>
      alert('Data Berhasil Diedit!!!');
      </script>";
      echo "<meta http-equiv='refresh' content='0; transaksi.php'>";
}
?>