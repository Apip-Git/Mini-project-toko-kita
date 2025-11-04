<?php
include "koneksi.php";
if(isset($_GET['kdbarang'])){
  $kdbarang = $_GET['kdbarang'];
  $a = "DELETE FROM tbbarang WHERE kdbarang='$kdbarang'";
  $b = mysqli_query($koneksi, $a);
  if($b){
    header("location:media.php?page=dataproduk");
  }else{
    echo "Data gagal dihapus!";
  }
}
?>