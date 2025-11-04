<?php
  include "koneksi.php";
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Halaman Administrator</title>
  <link href="css/bootstrap.min.css" rel="stylesheet">
  <link href="css/dataTables.bootstrap5.css" rel="stylesheet">
  <link href="fontawesome/css/fontawesome.css" rel="stylesheet" />
  <link href="fontawesome/css/brands.css" rel="stylesheet" />
  <link href="fontawesome/css/solid.css" rel="stylesheet" />
  <link href="fontawesome/css/sharp-thin.css" rel="stylesheet" />
  <link href="fontawesome/css/duotone-thin.css" rel="stylesheet" />
  <link href="fontawesome/css/sharp-duotone-thin.css" rel="stylesheet" />
</head>

<body>
  <div class="container">
    <nav class="navbar navbar-expand-lg" style="background-color: #e3f2fd;">
      <div class="container-fluid">
        <a class="navbar-brand" href="media.php">
          <img src="image/logo1.png" alt="Logo" width="45" height="35" class="d-inline-block align-text-top">
          Mataram-Olshop
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="media.php"><i class="fa-solid fa-house"></i> Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#"><i class="fa-solid fa-gear"></i> Pengaturan</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                <i class="fa-solid fa-bars"></i> Kategori
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#">Elektronik</a></li>
                <li><a class="dropdown-item" href="#">Fashion</a></li>
                <li><a class="dropdown-item" href="#">Rumah Tangga</a></li>
              </ul>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#"><i class="fa-solid fa-phone"></i> Kontak</a>
            </li>
          </ul>
          <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Cari" aria-label="Search">
            <button class="btn btn-outline-success" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
          </form>
        </div>
      </div>
    </nav><br>
    <div class="row">
      <div class="col-md-3">
        <div class="list-group">
          <a href="#" class="list-group-item list-group-item-action active" aria-current="true">
            Data Master
          </a>
          <a href="media.php" class="list-group-item list-group-item-action"><i class="fa-solid fa-home"></i>
            Beranda</a>
          <a href="?page=datakategori" class="list-group-item list-group-item-action"><i class="fa-solid fa-bars"></i>
            Data
            Kategori</a>
          <a href="?page=dataproduk" class="list-group-item list-group-item-action"><i class="fa-solid fa-gift"></i>
            Data Produk</a>
          <a href="?page=datapelanggan" class="list-group-item list-group-item-action"><i class="fa-solid fa-user"></i>
            Data
            Pelanggan</a>
          <a href="#" class="list-group-item list-group-item-action"><i class="fa-solid fa-bag-shopping"></i> Promo
            Produk</a>
        </div><br>
        <div class="list-group">
          <a href="#" class="list-group-item list-group-item-action active" aria-current="true">
            Transaksi
          </a>
          <a href="#" class="list-group-item list-group-item-action"><i class="fa-solid fa-cart-plus"></i> Pesanan</a>
          <a href="#" class="list-group-item list-group-item-action"><i class="fa-solid fa-truck-fast"></i>
            Pengiriman</a>
          <a href="#" class="list-group-item list-group-item-action"><i class="fa-solid fa-coins"></i> Pembayaran</a>
          <a href="#" class="list-group-item list-group-item-action"><i class="fa-solid fa-message"></i> Ulasan
            Produk</a>
        </div>
      </div><br>

      <div class="col-md-9">
        <?php include "konten.php" ;?>
      </div><br>

      <div class="card">
        <div class="card-body">
          <center><em>Copyright &copy; 2024 by Muhammad Multazam</em></center>
        </div>
      </div>
    </div>
    <script src="js/chart.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/jquery-3.7.1.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/dataTables.js"></script>
    <script src="js/dataTables.bootstrap5.js"></script>
    <script src="js/chart.js"></script>
    <script>
    new DataTable('#example');
    </script>
    <script>
    const ctx = document.getElementById('myChart');

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
        datasets: [{
          label: 'Penjualan 6 Bulan Terakhir',
          data: [12, 19, 9, 11, 8, 5],
          backgroundColor: [
            'rgba(255, 99, 132, 0.2)',
            'rgba(255, 77, 64, 0.2)',
            'rgba(255, 205, 86, 0.2)',
            'rgba(75, 192, 192, 0.2)',
            'rgba(150, 30, 235, 0.2)',
            'rgba(153, 102, 255, 0.2)'
          ],
          borderColor: [
            'rgb(255, 99, 132)',
            'rgb(255, 159, 64)',
            'rgb(255, 205, 86)',
            'rgb(75, 192, 192)',
            'rgb(54, 162, 235)',
            'rgb(153, 102, 255)'
          ],
          borderWidth: 1
        }]
      },
      options: {
        scales: {
          y: {
            beginAtZero: true
          }
        }
      }
    });
    </script>
</body>

</html>