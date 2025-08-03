<?php include 'header.php';?>
<?php

    $k = mysqli_query($koneksi, "SELECT * FROM keripik WHERE id_keripik='$_GET[id]'");
    $data = mysqli_fetch_array($k);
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
                                <h2 class="pageheader-title">Detail <?php echo $data['nama_keripik'];?> </h2>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                            <div class="row">
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 pr-xl-0 pr-lg-0 pr-md-0  m-b-30">
                                    <div class="product-slider">
                                        <div id="productslider-1" class="product-carousel carousel slide" data-ride="carousel">
                                            <div class="carousel-inner">
                                                <div class="carousel-item active">
                                                    <img class="d-block" src="admin/produk/<?php echo $data['gambar'];?> " alt="First slide">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-6 col-lg-6 col-md-6 col-sm-12 col-12 pl-xl-0 pl-lg-0 pl-md-0 border-left m-b-30">
                                    <div class="product-details">
                                        <div class="border-bottom pb-3 mb-3">
                                            <h2 class="mb-3"><?php echo $data['nama_keripik'];?> </h2>
                                            <h3 class="mb-0 text-primary">Rp. <?php echo number_format($data['harga'],2,',','.');?></h3>
                                        </div>
                                        <div class="product-size border-bottom">
                                            <h4>Jumlah Beli</h4>
                                            <div class="btn-group" role="group" aria-label="First group">
                                                <div class="quantity">
                                                    <form method="post" >
                                                    <input type="number" min="1" max="<?php echo $data['stok'];?>" name="qty" step="1" value="1">

                                                </div>
                                            </div>
                                        </div>
                                        <div class="product-description">
                                            <h4 class="mb-1">Komposisi :</h4>
                                            <?php echo $data['komposisi'];?>
                                            <?php if(ISSET($_SESSION['id_pembeli'])) { ?>
                                            <button class="btn btn-primary btn-block btn-lg" name="submit" value="submit">Add to Cart</button>

                                            <?php } else { ?>
                                            <a href="login.php" class="btn btn-primary btn-block btn-lg" name="submit" value="submit">Add to Cart</a>
                                            <?php } ?>
                                        </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 m-b-60">
                                    <div class="simple-card">
                                        <ul class="nav nav-tabs" id="myTab5" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active border-left-0" id="product-tab-1" data-toggle="tab" href="#tab-1" role="tab" aria-controls="product-tab-1" aria-selected="true">Deskripsi</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent5">
                                            <div class="tab-pane fade show active" id="tab-1" role="tabpanel" aria-labelledby="product-tab-1">
                                                <?php echo $data['deskripsi'];?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                </div>

<?php include 'footer.php';?>

<?php
    include "koneksi.php";
        if(isset($_POST['submit'])){
            include('koneksi.php');
            $id_pembeli = $_SESSION['id_pembeli'];
            $id_keripik=$_GET['id'];
            $qty=$_POST['qty'];
            
            $q1 = "SELECT stok FROM keripik WHERE id_keripik = '$id_keripik'";
            $q2 = mysqli_query($koneksi, $q1);
            $q3 = mysqli_fetch_array($q2);
            $e = $q3['stok'];

            if ($e == 0 OR $e < $qty){
                
                echo "<script type='text/javascript'>
                alert('Maaf Stok Produk keripik Tidak Cukup !!!');
                </script>";

                }else {
                
                    $cek1 = "SELECT status FROM cart_detail WHERE id_pembeli = $id_pembeli";
                    $cek2 = mysqli_query($koneksi, $cek1);
                    $cek3 = mysqli_fetch_array($cek2);
                    $status = $cek3['status'];

                    if($status =='Proses'){
                        echo "<script type='text/javascript'>
                        alert('Maaf Transaksi Sebelumnya Belum Lunas !!!');
                        </script>";
                        echo "<meta http-equiv='refresh' content='0; konfirmasi.php'>";
                    } else {
                    
                    $cek = mysqli_query ($koneksi, "SELECT * FROM cart where id_pembeli='$id_pembeli' AND id_keripik='$id_keripik'");
                    if (mysqli_num_rows($cek)>0){
                        
                        echo "<script type='text/javascript'>
                        alert('Produk Keripik Sudah Ada di Keranjang !!!');
                        </script>";
                        echo "<meta http-equiv='refresh' content='0; index.php'>";
                    } else {
                        $query ="INSERT INTO cart (id_keripik, id_pembeli, qty) VALUES ('$id_keripik','$id_pembeli',$qty)";
                    
                        $query1 = mysqli_query($koneksi, $query);
                    
                        echo "<script type='text/javascript'>
                        alert('Produk Keripik Berhasil Dimasukkan ke Keranjang !!!');
                        </script>";
                        echo "<meta http-equiv='refresh' content='0; cart.php'>";
            
                    }
                }
            }
        }
?>