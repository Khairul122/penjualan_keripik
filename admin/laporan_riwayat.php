<?php include 'header.php';?>
<div class="dashboard-wrapper">
    <div class="dashboard-ecommerce">
        <div class="container-fluid dashboard-content ">
            <div class="row">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                    <div class="page-header">
                        <h2 class="pageheader-title">Laporan Riwayat Pelanggan</h2>
                    </div>
                </div>
            </div>
            <div class="ecommerce-widget">
                <div class="row">
                    <div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 col-8">
                        <div class="card">
                            <div class="card-body">
                                <form method="POST" action="cetak_riwayat.php" enctype="multipart/form-data" target="_blank">
                                    <div class="form-group">
                                        <label for="inputText3" class="col-form-label">Pilih Pelanggan</label>
                                        <select class="form-control" name="id_pembeli">
                                            <option value="">Semua Pelanggan</option>
                                            <?php
                                                include "koneksi.php";
                                                $q = "SELECT * FROM pembeli ORDER BY fullname ASC";
                                                $result = mysqli_query($koneksi, $q);
                                                while($qq = mysqli_fetch_array($result)){
                                                    $id = $qq['id_pembeli'];
                                                    $nama = $qq['fullname'];
                                                    echo "<option value='$id'>$nama</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="inputText3" class="col-form-label">Pemilik</label>
                                        <input type="text" name="pemilik" class="form-control" required>
                                    </div>
                                    <button type="submit" name="submit" class="btn btn-rounded btn-primary">Cetak</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'footer.php';?>