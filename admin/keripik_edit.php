<?php include 'header.php';?>
<?php
    include "koneksi.php";
    $data=mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM keripik WHERE id_keripik='$_GET[id]'"));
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
                                <h2 class="pageheader-title">Edit Data Keripik </h2>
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
                                                <label for="inputText3" class="col-form-label">ID Keripik</label>
                                                <input id="inputText3" type="text" name="id_keripik" value="<?php echo $data['id_keripik'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Nama Keripik</label>
                                                <input id="inputText3" type="text" name="nama_keripik" value="<?php echo $data['nama_keripik'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Harga Keripik</label>
                                                <input id="inputText3" type="text" name="harga" value="<?php echo $data['harga'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="inputText3" class="col-form-label">Stok Keripik</label>
                                                <input id="inputText3" type="text" name="stok" value="<?php echo $data['stok'];?>" class="form-control">
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleFormControlTextarea1">Komposisi</label>
                                                <textarea class="ckeditor" name="komposisi" id="ckeditor"><?php echo $data['komposisi'];?></textarea>
                                            </div>
                                            <div class="form-group">
                                                <label for="exampleFormControlTextarea1">Deskripsi</label>
                                                <textarea class="ckeditor" name="deskripsi" id="ckeditor"><?php echo $data['deskripsi'];?></textarea>
                                            </div>
                                            <div class="form-group" style="margin-bottom: 10px">
                                                <label for="inputPassword">Gambar</label><br/>
                                                <img src="produk/<?php echo $data['gambar'];?>" alt="user" class="rounded" width="25%"></br>
                                            </div>
                                            <div class="custom-file mb-3">
                                                <input type="file" class="custom-file-input" id="customFile" name="gambar">
                                                <label class="custom-file-label" for="customFile">File Input</label>
                                            </div>
                                            
                                            <button type="submit" name="submit" class="btn btn-rounded btn-primary">Edit</button>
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
include "koneksi.php";

if(isset($_POST['submit'])){

  $id_keripik   = $_POST['id_keripik'];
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

                   $query  = "UPDATE keripik SET nama_keripik='$nama_keripik', stok='$stok', harga='$harga', komposisi='$komposisi', deskripsi='$deskripsi', gambar='$nama_gambar_baru'";
                    $query .= "WHERE id_keripik = '$id_keripik'";
                    $result = mysqli_query($koneksi, $query);
                    
                    if(!$result){
                        die ("Query gagal dijalankan: ".mysqli_errno($koneksi).
                             " - ".mysqli_error($koneksi));
                    } else {
                      echo "<script>alert('Data Berhasil Diedit!!!');window.location='keripik.php';</script>";
                    }
              } else {     
                  echo "<script>alert('Ekstensi gambar yang boleh hanya jpg, jpeg atau png.');window.location='keripik_edit.php';</script>";
              }
    } else {
      
      $query  = "UPDATE keripik SET nama_keripik='$nama_keripik', stok='$stok', harga='$harga', komposisi='$komposisi', deskripsi='$deskripsi'";
      $query .= "WHERE id_keripik = '$id_keripik'";
      $result = mysqli_query($koneksi, $query);
      
      if(!$result){
            die ("Query gagal dijalankan: ".mysqli_errno($koneksi).
                             " - ".mysqli_error($koneksi));
      } else {
          echo "<script>alert('Data Berhasil Diedit!!!');window.location='keripik.php';</script>";
      }
    }
}
?>