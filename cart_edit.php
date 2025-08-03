<?php include 'header.php';?>
<?php
    include "koneksi.php";
    $data=mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM cart, keripik WHERE cart.id_keripik=keripik.id_keripik AND cart.id_keripik='$_GET[id]'"));

        $qty = $data['qty'];
        $nama=$data['nama_keripik'];
        $gambar=$data['gambar'];

        $harga = $data['harga'];
        $total = $harga * $qty;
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
                                <h2 class="pageheader-title">Keranjang Belanja</h2>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <!-- ============================================================== -->
                        <!-- striped table -->
                        <!-- ============================================================== -->
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Keripik</th>
                                                <th scope="col">Harga</th>
                                                <th scope="col">Jumlah</th>
                                                <th scope="col">Subtotal</th>
                                                <th scope="col" width="18%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><img src="admin/produk/<?php echo $gambar; ?>" alt="image" width="80px" height="80px"></td>
                                                <td><?php echo $nama; ?></td>
                                                <td>Rp. <?php echo number_format($harga,2,',','.'); ?></td>
                                                <form method="POST">
                                                <td>
                                                    <input type="text" value="<?php  echo  $data['id_keripik']; ?>" name="id_keripik" hidden>
                                                    <input type="text" value="<?php  echo  $data['id_cart']; ?>" name="id_cart" hidden>
                                                    <input type="text" value="<?php  echo  $data['id_cart']; ?>" name="id_cart" hidden>

                                                    <input type="number" min="1" max="<?php echo $data['stok'];?>" name="qty" step="1" value="<?php echo $qty; ?>">
                                                </td>
                                                <td>Rp. <?php echo number_format($total,2,',','.'); ?></td>
                                                <td>
                                                    <button class="btn btn-rounded btn-success" name="ubah" value="ubah">Edit</button>
                                                </td>
                                                </form>
                                            </tr>
                                        </tbody>
                                    </table>
                                        <div class="row" style="padding-top: 25px;">
                                            <div class="col-sm-6 pb-2 pb-sm-4 pb-lg-0 pr-0">
                                                    <a href="cart.php" class="btn btn-space btn-light">Kembali</a>
                                            </div>
                                        </div>
                                </div>
                            </div>
                        </div>
                        <!-- ============================================================== -->
                        <!-- end striped table -->
                        <!-- ============================================================== -->
                    </div>
                </div>
            </div>
<?php include 'footer.php';?>
<?php
    error_reporting(0);

    if(isset($_POST['ubah'])){
    include "koneksi.php";
        $id =$_POST['id_cart'];
        $id_cart =$_POST['id_cart'];
        $id_keripik =$_POST['id_keripik'];
        $qty = $_POST['qty'];

        $q1 = "SELECT stok FROM keripik WHERE id_keripik = '$id_keripik'";
        $q2 = mysqli_query($koneksi, $q1);
        $q3 = mysqli_fetch_array($q2);
        $e = $q3['stok'];

        if ($e == 0 OR $e < $qty){
                                    
            echo "<script type='text/javascript'>
                alert('Maaf Stok Barang Tidak Cukup!!!');
                </script>";

        }else{     
            $update = "UPDATE cart SET qty='$qty' WHERE id_cart='$id_cart'";
            $query = mysqli_query($koneksi, $update);
            if($query){ 
                echo"<script type='text/javascript'>
                    alert('Data Berhasil Diedit!!!');
                    </script>";
                echo "<meta http-equiv='refresh' content='0; cart.php'>";
            }
        }                                    
    }
?>