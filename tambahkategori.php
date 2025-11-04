<div class="card">
  <div class="card-header" style="background-color: #e3f2fd;">
    Data Kategori
  </div>
  <div class="card-body">
    <h5 align="center">Form Tambah Kategori</h5><br>

    <?php
      if(isset($_POST['simpan'])){
        $idjenis  = $_POST['idjenis'];
        $jenisbrg  = $_POST['jenisbrg'];
        //proses input ke database
        $sql = "INSERT INTO tbjenis VALUES('$idjenis', '$jenisbrg')";
        $query = mysqli_query($koneksi, $sql);
        if($query){
          echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
          <strong>Pesan!</strong> Data berhasil disimpan, 
          <a href='?page=datakategori'>lihat data!</a>
          <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button></div>";
        }else{
          echo "<div class='alert alert-warning alert-dismissible fade show' role='alert'>
          <strong>Pesan!</strong> Data gagal disimpan 
          <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>";
        }
      }
    ?>

    <form method="POST" action="" enctype="multipart/form-data">
      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">ID Kategori</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" name="idjenis">
        </div>
      </div>

      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">Nama Kategori</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" name="jenisbrg">
        </div>
      </div>

      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">&nbsp;</label>
        <div class="col-sm-9">
          <button type="submit" name="simpan" class="btn btn-primary">SIMPAN</button>
          <button type="reset" name="batal" class="btn btn-warning">BATAL</button>
        </div>
      </div>
    </form>
  </div>
</div>
</div><br>