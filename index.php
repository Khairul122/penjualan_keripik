<?php include 'header.php';?>
        <!-- ============================================================== -->
        <!-- wrapper  -->
        <!-- ============================================================== -->
        <div class="dashboard-wrapper">
            <div class="container-fluid dashboard-content">
                <div class="row">
                    <!-- ============================================================== -->
                    <!--  slides only  -->
                    <!-- ============================================================== -->
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                            <div class="card-body">
                                <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
                                    <div class="carousel-inner">
                                        <div class="carousel-item active">
                                            <img class="d-block w-100" src="assets/images/slide1.png" alt="First slide">
                                        </div>
                                        <div class="carousel-item">
                                            <img class="d-block w-100" src="assets/images/slide2.png" alt="Second slide">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!--  end slides only  -->
                    <!-- ============================================================== -->
                </div>
                 <div class="row">
                 	<?php
                        include("koneksi.php");
                        $sql = mysqli_query($koneksi, "SELECT * FROM keripik ORDER BY id_keripik");
                            
                        while($data = mysqli_fetch_array($sql)){           
                    ?>
                                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12 col-12 col-lg-6 col-md-6 col-sm-12 col-12">
                                    <div class="product-thumbnail">
                                        <div class="product-img-head">
                                            <div class="product-img">
                                                <img src="admin/produk/<?php echo $data['gambar'];?>" alt="" class="img-fluid"></div>
                                            <div class="ribbons"></div>
                                        </div>
                                        <div class="product-content">
                                            <div class="product-content-head">
                                                <h3 class="product-title"><?php echo $data['nama_keripik']; ;?></h3>
                                                <div class="product-price">Rp. <?php echo number_format($data['harga'],2,',','.');?></div>
                                            </div>
                                            <div class="product-btn">
                                                <?php if(ISSET($_SESSION['id_pembeli'])) { ?>
                                                <a href="cart_aksi.php?add_cart=<?php echo $data['id_keripik'];?>" class="btn btn-primary">Add to Cart</a>
                                                <?php } else { ?>
                                                <a href="login.php" class="btn btn-primary">Add to Cart</a>
                                                <?php } ?>
                                                <a href="detail.php?id=<?php echo $data['id_keripik'];?>" class="btn btn-outline-light">Details</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php  } ?>
                            </div>
            </div>
<?php include 'footer.php';?>