<?php
$host="localhost";
$userdb="root";
$namadb="db_penjualan";
$passworddb="";
// koneksi ke database
$koneksi=mysqli_connect($host,$userdb,$passworddb,$namadb);
if(!$koneksi){
    echo "database tidak terkoneksi";
}
?>