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
    $query = "SELECT max(id_pesanan) as idMaks FROM pesanan";
    $hasil = mysqli_query($koneksi, $query);
    $data1  = mysqli_fetch_array($hasil);
    $nim = $data1['idMaks'];

    $noUrut = (int) substr($nim, 6, 4);
    $noUrut++;

    $char = "DP0";
                                    
    $IDbaru = $char . sprintf("%04s", $noUrut);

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
                                <h2 class="pageheader-title">Checkout</h2>
                            </div>
                        </div>
                    </div>
                    <!-- ============================================================== -->
                    <!-- end pageheader  -->
                    <!-- ============================================================== -->
                    <div class="row">
                        <div class="col-xl-2 col-lg-2 col-md-2 col-sm-2 col-2">
                            
                        </div>
                        <!-- ============================================================== -->
                        <!-- login form -->
                        <!-- ============================================================== -->
                        <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <div class="card-body">
                                    <form method="post" action="">
                                        <?php
                                            $id_pembeli = $_SESSION['id_pembeli'];
                                            $pembeli = mysqli_query($koneksi, "SELECT * FROM pembeli WHERE id_pembeli='$id_pembeli'");
                                                $data = mysqli_fetch_array($pembeli);
                                        ?>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-3 col-form-label text-right">No Pesanan</label>
                                            <div class="col-9 col-lg-9">
                                                <input type="text" required="" name="id_pesanan" value="<?php echo $IDbaru;?>" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-3 col-form-label text-right">Nama</label>
                                            <div class="col-9 col-lg-9">
                                                <input type="text" required="" value="<?php echo $data['fullname'];?>" name="fullname" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-3 col-form-label text-right">Email</label>
                                            <div class="col-9 col-lg-9">
                                                <input type="email" required="" value="<?php echo $data['email'];?>" name="email" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-3 col-form-label text-right">No Telp</label>
                                            <div class="col-9 col-lg-9">
                                                <input type="text" required="" value="<?php echo $data['telp'];?>" name="telp" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-3 col-form-label text-right">Alamat</label>
                                            <div class="col-9 col-lg-9">
                                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="4" name="alamat"><?php echo $data['alamat'];?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-3 col-form-label text-right">Kota / Kabupaten</label>
                                            <div class="col-9 col-lg-9">
                                                <select class="form-control" name="id_ongkir" id="kota" onChange='changeValue(this.value)'>
                                                    <option value="" disabled selected>Pilih Kota / Kabupaten...</option>
                                                    <?php
                                                        include('koneksi.php');
                                                        $result = mysqli_query($koneksi, "SELECT * from ongkir");
                                                        $jsArray = "var prdName = new Array();\n";
                                                        while($row=mysqli_fetch_array($result)){

                                                            echo '<option value="'. $row['id_ongkir'] .'">'. $row['kota'] . '</option>';
                                                            $jsArray .= "prdName['". $row['id_ongkir'] ."'] = {tarif:'" . addslashes($row['tarif']) . "'};\n";
                                                            }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-3 col-form-label text-right">Tarif</label>
                                            <div class="col-9 col-lg-9">
                                                <input type="text" class="form-control" required="" value="0" name="tarif" id="tarif" readonly="readonly"  required="required" onKeyup="hitung();"/>
                                            </div>
                                        </div>

                                        <?php 
                                            $total=0;
                                            $id_pembeli = $_SESSION['id_pembeli'];

                                            $qty1=mysqli_query($koneksi, "SELECT * FROM cart WHERE id_pembeli='$id_pembeli'");
                                            while($data=mysqli_fetch_array($qty1)){

                                                $id_cart = $data['id_cart'];
                                                $id_keripik = $data['id_keripik'];
                                                $qty = $data['qty'];

                                            $barang=mysqli_query($koneksi, "SELECT * FROM keripik WHERE id_keripik = '$id_keripik'");
                                            while($baranghrg=mysqli_fetch_array($barang)){

                                                $id_keripik=$baranghrg['id_keripik'];
                                                $stok_produk = $baranghrg['stok'];
                                                $stok = $stok_produk - $qty;
                                                $harga = $baranghrg['harga'];
                                                $tot = $harga * $qty;
                                                $hrg = array($baranghrg['harga']);
                                                $values = array_sum($hrg);
                                                $totbayar += $values * $qty;
                                        ?>
                                        <div class="form-group col-md-6" hidden="hidden">
                                            <label>No Pesanan<span class="required">*</span></label>
                                            <input type="text" id="no_pesanan" class="form-control" name="no_pesanan[]" value="<?php echo $IDbaru;?>">
                                        </div>
                                        <div class="form-group col-md-6" hidden="hidden">
                                            <label>ID keripik</label>
                                            <input class="form-control" type="text" name="id_keripik[]" value="<?php echo $id_keripik;?>" readonly="readonly"  required="required"/>
                                        </div>
                                        <div class="form-group col-md-6" hidden="hidden">
                                            <label>QTY</label>
                                            <input class="form-control" type="text" name="qty[]" value="<?php echo $qty;?>" readonly="readonly"  required="required"/>
                                        </div>
                                        <div class="form-group col-md-6" hidden="hidden">
                                            <label>Harga</label>
                                            <input class="form-control" type="text" name="tot[]" value="<?php echo $tot;?>" readonly="readonly"  required="required"/>
                                        </div>
                                        <div class="form-group col-md-6" hidden="hidden">
                                            <label>Stok</label>
                                            <input class="form-control" type="text" name="stok[]" value="<?php echo $stok;?>" readonly="readonly"  required="required"/>
                                        </div>
                                        <?php } } ?>
                                        <div class="form-group row" hidden="hidden">
                                            <label class="col-3 col-lg-3 col-form-label text-right">Subtotal Belanja</label>
                                            <div class="col-9 col-lg-9">
                                                <input type="text" class="form-control" value="<?php echo $totbayar;?>" readonly="readonly" onChange="changeValue(this.value)" id="totbayar"/>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-3 col-form-label text-right">Subtotal Belanja</label>
                                            <div class="col-9 col-lg-9">
                                                <input type="text" class="form-control" name="totbyr" readonly="readonly" value="0" id="hasil"/>
                                            </div>
                                        </div>

                                        <div class="row pt-2 pt-sm-5">
                                            <div class="col-sm-6 pb-2 pb-sm-4 pb-lg-0 pr-0">
                                                
                                            </div>
                                            <div class="col-sm-6 pl-0">
                                                <p class="text-right">
                                                    <button type="submit" name="submit" class="btn btn-space btn-primary">Proses Pembayaran</button>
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

    <script type="text/javascript">
        <?php echo $jsArray;?>
        function changeValue(id){
            document.getElementById('tarif').value = prdName[id].tarif;

            var a =parseInt(document.getElementById('tarif').value);
            var b =parseInt(document.getElementById('totbayar').value);
            var result = parseFloat(a) + parseFloat(b);
            if (!isNaN(result)) {
                document.getElementById('hasil').value = result;
            }
        };
    </script>
<?php include 'footer.php';?>

<?php
    include "koneksi.php";
    if(isset($_POST['submit'])){

        $id_pembeli = $_SESSION['id_pembeli'];
        $fullname = $_POST['fullname'];
        $alamat = $_POST['alamat'];
        $telp = $_POST['telp'];
        $id_pesanan = $_POST['id_pesanan'];
        $id_ongkir = $_POST['id_ongkir'];
        $stok = $_POST['stok'];
        $totbyr = $_POST['totbyr'];

        $no_pesanan = $_POST['no_pesanan'];
        $count = count($no_pesanan);
        $id_keripik = $_POST['id_keripik'];
        $qty = $_POST['qty'];
        $tot = $_POST['tot'];
        $stok = $_POST['stok'];

        $pesanan   = "INSERT INTO pesanan(id_pesanan, id_keripik, qty, harga) VALUES ";

          for( $i=0; $i < $count; $i++ )
          {
            $pesanan .= "('{$no_pesanan[$i]}','{$id_keripik[$i]}','{$qty[$i]}','{$tot[$i]}')";
            $pesanan .= ",";

            mysqli_query($koneksi, "UPDATE keripik SET stok='$stok[$i]' WHERE id_keripik ='$id_keripik[$i]'"); 
          }

          $pesanan = rtrim($pesanan,",");

          $insert = mysqli_query($koneksi, $pesanan);

        $sql = "INSERT INTO transaksi (id_pembeli, id_pesanan, id_ongkir, tgl_pesan, total, status) VALUES ('$id_pembeli', '$id_pesanan', '$id_ongkir', NOW(), '$totbyr', 'Belum Lunas')";
        $query = mysqli_query($koneksi, $sql);
            echo "<script type='text/javascript'>
            alert('Data Berhasil Diproses!!!');
            </script>";
            echo "<meta http-equiv='refresh' content='0; print_faktur.php'>";

        $pembeli = "UPDATE pembeli SET fullname='$fullname', alamat='$alamat', telp='$telp' where id_pembeli=$id_pembeli";
        $qqq=mysqli_query($koneksi, $pembeli);

        $cart ="DELETE FROM cart WHERE id_pembeli ='$id_pembeli'";
        $query1 = mysqli_query($koneksi, $cart);
    }
?>