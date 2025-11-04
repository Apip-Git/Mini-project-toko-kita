<?php
include "koneksi.php";
if(isset($_GET['idjenis'])){
  $idjenis = $_GET['idjenis'];
  $a = "DELETE FROM tbjenis WHERE idjenis='$idjenis'";
  $b = mysqli_query($koneksi, $a);
  if($b){
    header("location:media.php?page=datakategori");
  }else{
    echo "Data gagal dihapus!";
  }
}
?>