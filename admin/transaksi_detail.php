<?php include 'header.php';?>
<?php
  function format_indo($date){
    
      $BulanIndo = array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

      $tahun = substr($date, 0, 4);               
      $bulan = substr($date, 5, 2);
      $tgl   = substr($date, 8, 2);

      $result = $tgl . " " . $BulanIndo[(int)$bulan-1]. " ". $tahun;
      return($result);
    }
?>
<?php
  $dat = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pembeli, transaksi WHERE transaksi.id_pembeli = pembeli.id_pembeli AND transaksi.id_transaksi='$_GET[id]'"));
      $id_pesanan = $dat['id_pesanan'];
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
                                <h2 class="pageheader-title">Data Detail Transaksi </h2>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="offset-xl-2 col-xl-8 col-lg-12 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <div class="card-header p-4">
                                   
                                    <div class="float-right"> <h3 class="mb-0">Invoice <?php echo $id_pesanan;?></h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-4">
                                        <div class="col-sm-6">
                                            <h5 class="mb-3">Pemesan:</h5>
                                            <h3 class="text-dark mb-1"><?php echo $dat['fullname'];?></h3>                                            
                                            <div><?php echo $dat['alamat'];?></div>
                                            <div>Email : <?php echo $dat['fullname'];?></div>
                                            <div>Phone : <?php echo $dat['telp'];?></div>
                                            <div>Status : <?php echo $dat['status'];?></div>
                                        </div>
                                    </div>
                                    <div class="table-responsive-sm">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th class="center">#</th>
                                                    <th>Produk</th>
                                                    <th class="right">Harga</th>
                                                    <th class="center">Jumlah Beli</th>
                                                    <th class="right">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                    $tot = 0;
                                                    $no = 1;
                                                    $hasil = mysqli_query($koneksi, "SELECT * FROM transaksi, keripik, pesanan, ongkir WHERE transaksi.id_pesanan=pesanan.id_pesanan AND pesanan.id_keripik=keripik.id_keripik AND transaksi.id_ongkir=ongkir.id_ongkir AND transaksi.id_pesanan=pesanan.id_pesanan AND transaksi.id_pesanan='$id_pesanan'");
                                                    while($data=mysqli_fetch_array($hasil)){
                                                      $ongkir = $data['tarif'];
                                                      $harga = $data['harga'];
                                                      $total = $data['total'];
                                                      $qty = $data['qty'];
                                                      $totharga = $harga * $qty;

                                                      $harga1 = array($data['harga']);
                                                      $values = array_sum($harga1);
                                                        $tot += $values * $qty;
                                                      $totbayar = $tot + $ongkir;
                                                ?>
                                                <tr>
                                                    <td class="center"><img src="produk/<?php echo $data['gambar'];?>" width="80px" height="80px" alt=""></td>
                                                    <td class="left strong"><?php echo $data['nama_keripik']; ?></td>
                                                    <td class="right">Rp. <?php echo number_format($harga,0,",",".");?></td>
                                                    <td class="center"><?php echo $data['qty']; ?></td>
                                                    <td class="right">Rp. <?php echo number_format($totharga,0,",",".");?></td>
                                                </tr>
                                                <?php
                                                    $no++;
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-4 col-sm-5">
                                        </div>
                                        <div class="col-lg-4 col-sm-5 ml-auto">
                                            <table class="table table-clear">
                                                <tbody>
                                                    <tr>
                                                        <td class="left">
                                                            <strong class="text-dark">Jumlah :</strong>
                                                        </td>
                                                        <td class="right">Rp. <?php echo number_format($tot,0,",",".");?></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="left">
                                                            <strong class="text-dark">Ongkir :</strong>
                                                        </td>
                                                        <td class="right">Rp. <?php echo number_format($ongkir,0,",",".");?></td>
                                                    </tr>
                                                    <tr>
                                                        <td class="left">
                                                            <strong class="text-dark">Total </strong>
                                                        </td>
                                                        <td class="right">
                                                            <strong class="text-dark">Rp. <?php echo number_format($totbayar,0,",",".");?></strong>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-white">
                                    <p class="mb-0">Jl. Raya Padang-Painan Km21, Cindakir Kecamatan Bungus Teluk Kabung</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<?php include 'footer.php';?>