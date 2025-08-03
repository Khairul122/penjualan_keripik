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
                                <h2 class="pageheader-title">Daftar</h2>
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
                        <!-- Daftar form -->
                        <!-- ============================================================== -->
                        <div class="col-xl-8 col-lg-8 col-md-12 col-sm-12 col-12">
                            <div class="card">
                                <h5 class="card-header">Silahkan Daftar</h5>
                                <div class="card-body">
                                    <form method="post">
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-2 col-form-label text-right">Username</label>
                                            <div class="col-9 col-lg-10">
                                                <input type="username" required="" placeholder="Username" name="username" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-2 col-form-label text-right">Password</label>
                                            <div class="col-9 col-lg-10">
                                                <input type="password" required="" placeholder="Password" name="password" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-2 col-form-label text-right">Nama</label>
                                            <div class="col-9 col-lg-10">
                                                <input type="text" required="" placeholder="Nama" name="fullname" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-2 col-form-label text-right">Email</label>
                                            <div class="col-9 col-lg-10">
                                                <input type="email" required="" placeholder="Email" name="email" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-2 col-form-label text-right">Jenis Kelamin</label>
                                            <div class="col-9 col-lg-10">
                                                <select class="form-control" name="jk">
                                                    <option value="Laki-laki">Laki-laki</option>
                                                    <option value="Perempuan">Perempuan</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-2 col-form-label text-right">No Telp</label>
                                            <div class="col-9 col-lg-10">
                                                <input type="text" required="" placeholder="No Handphone" name="telp" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-3 col-lg-2 col-form-label text-right">Alamat</label>
                                            <div class="col-9 col-lg-10">
                                                <textarea class="form-control" id="exampleFormControlTextarea1" rows="4" name="alamat"></textarea>
                                            </div>
                                        </div>
                                        <div class="form-note text-center">Sudah Memiliki Akun ? <a href="login.php">Login Disini</a></div>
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
    include('koneksi.php');
    if(isset($_POST['submit'])){
        $username=$_POST['username'];
        $password=$_POST['password'];
        $fullname=$_POST['fullname'];
        $email=$_POST['email'];        
        $jk=$_POST['jk'];
        $telp=$_POST['telp'];
        $alamat=$_POST['alamat'];

        $cek = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pembeli WHERE email='$email' or username='$username'"));

        if($cek > 0){
            echo "<script>window.alert('Email dan Username Sudah Ada')window.location='daftar.php'</script>";
        }else{
            mysqli_query($koneksi, "INSERT INTO pembeli VALUES (
                    '',
                    '$username',
                    '$password',
                    '$fullname',
                    '$email',
                    '$jk',
                    '$telp',
                    '$alamat')");

            echo"<script>alert('Data Berhasil Disimpan, Silahkan Login!!!');window.location.href='login.php'</script>";
        }
    }   
?>