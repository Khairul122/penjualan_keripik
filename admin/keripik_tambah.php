<?php include 'header.php';?>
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
                                <h2 class="pageheader-title">Tambah Data Keripik </h2>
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
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Nama Keripik</label>
                                                <input id="inputText3" type="text" name="nama_keripik" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Harga Keripik</label>
                                                <input id="inputText3" type="text" name="harga" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Stok Keripik</label>
                                                <input id="inputText3" type="text" name="stok" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleFormControlTextarea1">Komposisi</label>
                                                <textarea class="ckeditor" name="komposisi" id="ckeditor"></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleFormControlTextarea1">Deskripsi</label>
                                                <textarea class="ckeditor" name="deskripsi" id="ckeditor"></textarea>
                                            </div>
                                            <div class="form-group" style="margin-bottom: 0px">
                                                <label for="inputPassword">Gambar</label>
                                            </div>
                                            <div class="custom-file mb-3">
                                                <input type="file" class="custom-file-input" id="customFile" name="gambar">
                                                <label class="custom-file-label" for="customFile">File Input</label>
                                            </div>
                                            
                                            <button type="submit" name="submit" class="btn btn-rounded btn-primary">Simpan</button>
                                            <a href="keripik.php" class="btn btn-rounded btn-danger">Kembali</a>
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

  $nama_keripik   = $_POST['nama_keripik'];
  $stok     = $_POST['stok'];
  $harga     = $_POST['harga'];
  $komposisi     = $_POST['komposisi'];
  $deskripsi     = $_POST['deskripsi'];
  $gambar = $_FILES['gambar']['name'];

if($gambar != ""){
  $ekstensi_diperbolehkan = array('png','jpg','jpeg');
  $x = explode('.', $gambar);
  $ekstensi = strtolower(end($x));
  $file_tmp = $_FILES['gambar']['tmp_name'];   
  $nama_gambar_baru = 'Dua-Putri_'.time().'.'.strtolower($x[1]); 

        if(in_array($ekstensi, $ekstensi_diperbolehkan) == TRUE){     
                move_uploaded_file($file_tmp, 'produk/'.$nama_gambar_baru); 

                  $query = "INSERT INTO keripik (nama_keripik, stok, harga, komposisi, deskripsi, gambar) VALUES ('$nama_keripik', '$stok', '$harga', '$komposisi', '$deskripsi', '$nama_gambar_baru')";
                  $result = mysqli_query($koneksi, $query);

                  if(!$result){
                      die ("Query gagal dijalankan: ".mysqli_errno($koneksi).
                           " - ".mysqli_error($koneksi));
                  } else {
                    echo "<script>alert('Data Berhasil Disimpan!!!');window.location='keripik.php';</script>";
                  }

            } else {     
                echo "<script>alert('Ekstensi gambar yang boleh hanya jpg atau png.');window.location='keripik_tambah.php';</script>";
            }
} else {
   $query = "INSERT INTO keripik (nama_keripik, stok, harga, komposisi, deskripsi) VALUES ('$nama_keripik', '$stok', '$harga', '$komposisi, '$deskripsi')";
                  $result = mysqli_query($koneksi, $query);
                  
                  if(!$result){
                      die ("Query gagal dijalankan: ".mysqli_errno($koneksi).
                           " - ".mysqli_error($koneksi));
                  } else {
                    echo "<script>alert('Data Berhasil Disimpan!!!');window.location='keripik.php';</script>";
                  }
}

?>