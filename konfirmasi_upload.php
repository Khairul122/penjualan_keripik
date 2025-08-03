<?php include 'header.php';?>
<?php
error_reporting(E_ALL^ (E_NOTICE|E_WARNING));
include "koneksi.php";
session_start();
    if (!isset($_SESSION['id_pembeli'])) {
        echo"<script>window.location.assign('login.php')</script>";
    }
?>
<?php
    $hasil = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pembeli, transaksi WHERE transaksi.id_pembeli=pembeli.id_pembeli and transaksi.id_transaksi='$_GET[id]'"));

        $id_pesanan = $hasil['id_pesanan'];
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
                                <h2 class="pageheader-title">Upload Bukti Pembayaran</h2>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">Pemesanan</h5>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tr>
                                                <td class="cart_total_amount">Kode Pesanan</td>
                                                <td class="cart_total_amount">: <?php  echo $id_pesanan; ?></td>
                                            </tr>
                                            <tr>
                                                <td class="cart_total_amount">Nama</td>
                                                <td class="cart_total_amount">: <?php echo $hasil['fullname'];?></td>
                                            </tr>
                                            <tr>
                                                <td class="cart_total_amount">Alamat</td>
                                                <td class="cart_total_amount">: <?php echo $hasil['alamat'];?></td>
                                            </tr>
                                            <tr>
                                                <td class="cart_total_amount">NoHp</td>
                                                <td class="cart_total_amount">: <?php echo $hasil['telp'];?></td>
                                            </tr>
                                            <tr>
                                                <td class="cart_total_amount">Email</td>
                                                <td class="cart_total_amount">: <?php echo $hasil['email'];?></td>
                                            </tr>
                                            <tr>
                                                <td class="cart_total_amount">Total Bayar</td>
                                                <td class="cart_total_amount">: Rp. <?php echo number_format($hasil['total'],0,",","."); ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ============================================================== -->
                        <!-- login form -->
                        <!-- ============================================================== -->
                        <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">Upload Bukti Pembayaran</h5>
                                <div class="card-body">
                                    <form method="post" action="" enctype="multipart/form-data">
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-3 col-form-label text-right">No Pesanan</label>
                                            <div class="col-9 col-lg-9">
                                                <input type="text" required="" name="" value="<?php  echo $id_pesanan; ?>" class="form-control">
                                                <input type="text" required="" name="id_transaksi" value="<?php  echo $hasil['id_transaksi']; ?>" class="form-control" hidden>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-3 col-form-label text-right">Upload Bukti</label>
                                            <div class="col-9 col-lg-9">
                                                <input type="file" name="gambar" required="required">
                                            </div>
                                        </div>

                                        <div class="row pt-2 pt-sm-5">
                                            <div class="col-sm-6 pb-2 pb-sm-4 pb-lg-0 pr-0">
                                                
                                            </div>
                                            <div class="col-sm-6 pl-0">
                                                <p class="text-right">
                                                    <button type="submit" name="submit" class="btn btn-space btn-primary">Upload</button>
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
                                    <h5 class="card-header">Detail Pesanan</h5>
                                    <div class="card-body p-0">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="bg-light">
                                                    <tr class="border-0">
                                                        <th class="border-0">&nbsp;</th>
                                                        <th class="border-0">Nama Produk Keripik</th>
                                                        <th class="border-0">Jumlah Pesan</th>
                                                        <th class="border-0">Harga</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                        $tot = 0;
                                                        $has = mysqli_query($koneksi, "SELECT * FROM transaksi, keripik, pesanan, ongkir WHERE transaksi.id_pesanan=pesanan.id_pesanan AND pesanan.id_keripik=keripik.id_keripik AND transaksi.id_ongkir=ongkir.id_ongkir AND transaksi.id_pesanan=pesanan.id_pesanan AND transaksi.id_pesanan='$id_pesanan'");
                                                        while($data=mysqli_fetch_array($has)){
                                                            $ongkir = $data['tarif'];
                                                            $harga = $data['harga'];
                                                            $total = $data['total'];
                                                            $qty = $data['qty'];
                                                            $gambar = $data['gambar'];
                                                            $totharga = $harga * $qty;

                                                            $harga1 = array($data['harga']);
                                                            $values = array_sum($harga1);
                                                            $tot += $values * $qty;
                                                            $totbayar = $tot + $ongkir;
                                                    ?>
                                                    <tr>
                                                        <td><img src="admin/produk/<?php echo $gambar;?>" width="80px" height="80px" alt=""></td>
                                                        <td>
                                                            <?php echo $data['nama_keripik']; ?>
                                                        </td>
                                                        <td><?php echo $qty ?></td>
                                                        <td>Rp. <?php echo number_format($totharga,0,",","."); ?></td>
                                                    </tr>
                                                    <?php } ;?>
                                                    <tr>
                                                        <td colspan="3" align="right">Ongkos Kirim :</td>
                                                        <td colspan="4">Rp. <?php echo number_format($ongkir,0,",","."); ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td colspan="3" align="right">Total :</td>
                                                        <td>Rp. <?php echo number_format($total,0,",","."); ?></td>
                                                    </tr>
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

<?php include 'footer.php';?>

<?php
include "koneksi.php";

if(isset($_POST['submit'])){

  $id_transaksi   = $_POST['id_transaksi'];
  $gambar = $_FILES['gambar']['name'];

  if($gambar != "") {
    $ekstensi_diperbolehkan = array('png','jpg','jpeg'); 
    $x = explode('.', $gambar);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['gambar']['tmp_name'];   
    $nama_gambar_baru = 'Bukti-Transfer_'.time().'.'.strtolower($x[1]);
    if(in_array($ekstensi, $ekstensi_diperbolehkan) === true){
                move_uploaded_file($file_tmp, 'admin/bukti/'.$nama_gambar_baru);

                   $query  = "UPDATE transaksi SET status='Pending', bukti='$nama_gambar_baru'";
                    $query .= "WHERE id_transaksi = '$id_transaksi'";
                    $result = mysqli_query($koneksi, $query);
                    
                    if(!$result){
                        echo "<script>alert('Bukti Gagal Diupload !!!');window.location='konfirmasi.php';</script>";
                    } else {
                      echo "<script>alert('Bukti Berhasil Diupload !!!');window.location='riwayat.php';</script>";
                    }
              } else {     
                  echo "<script>alert('Ekstensi gambar yang boleh hanya jpg, jpeg atau png.');window.location='konfirmasi.php';</script>";
              }
    } else {
      
      $query  = "UPDATE transaksi SET status='Pending'";
      $query .= "WHERE id_transaksi = '$id_transaksi'";
      $result = mysqli_query($koneksi, $query);
      
      if(!$result){
            die ("Query gagal dijalankan: ".mysqli_errno($koneksi).
                             " - ".mysqli_error($koneksi));
      } else {
          echo "<script>alert('Data Berhasil Diupload!!!');window.location='riwayat.php';</script>";
      }
    }
}
?>