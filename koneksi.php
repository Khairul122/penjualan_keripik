<?php
$koneksi = mysqli_connect("localhost", "root", "", "crm_keripik");

if(mysqli_connect_errno()){
	echo "Database Tidak Terkoneksi".mysqli_connect_error(); 
}
?>