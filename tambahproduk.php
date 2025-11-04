<div class="card">
  <div class="card-header" style="background-color: #e3f2fd;">
    Data Produk
  </div>
  <div class="card-body">
    <h5 align="center">Form Tambah Produk</h5><br>

    <?php
      if(isset($_POST['simpan'])){
        $kdbarang = $_POST['kdbarang'];
        $nmbarang = $_POST['nmbarang'];
        $idjenis  = $_POST['idjenis'];
        $kondisi  = $_POST['kondisi'];
        $harga    = $_POST['harga'];
        $deskripsi= $_POST['deskripsi'];
        $foto     = $_FILES['foto']['name'];
        $tmp      = $_FILES['foto']['tmp_name'];
        //proses input ke database
        $sql = "INSERT INTO tbbarang VALUES('$kdbarang', '$nmbarang', 
        '$idjenis', '$kondisi', '$harga', '$deskripsi', '$foto')";
        $query = mysqli_query($koneksi, $sql);
        move_uploaded_file($tmp, "image/$foto");
        if($query){
          echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>
          <strong>Pesan!</strong> Data berhasil disimpan, 
          <a href='?page=dataproduk'>lihat data!</a>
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
        <label for="Example" class="col-sm-3 col-form-label">Kode Produk</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" name="kdbarang" id="inputKode">
        </div>
      </div>

      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">Nama Produk</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" name="nmbarang" id="inputNama">
        </div>
      </div>

      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">Harga Produk</label>
        <div class="col-sm-9">
          <input type="number" class="form-control" name="harga" id="inputHarga">
        </div>
      </div>

      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">Kategori Produk</label>
        <div class="col-sm-9">
          <select class="form-select" name="idjenis" aria-label="Default select example">
            <?php
            $a = "SELECT * FROM tbjenis";
            $b = mysqli_query($koneksi, $a);
            while ($c = mysqli_fetch_array($b)){
              echo "<option value='$c[idjenis]'>$c[jenisbrg]</option>";
            }
            ?>
          </select>
        </div>
      </div>

      <fieldset class="row mb-3">
        <legend class="col-form-label col-sm-3 pt-0">Kondisi</legend>
        <div class="col-sm-9">
          <div class="form-check">
            <input class="form-check-input" name="kondisi" type="radio" name="gridRadios" id="gridRadios1" value="Baru"
              checked>
            <label class="form-check-label" for="gridRadios1">
              Baru
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" name="kondisi" type="radio" name="gridRadios" id="gridRadios2"
              value="Bekas">
            <label class="form-check-label" for="gridRadios2">
              Bekas
            </label>
          </div>
        </div>
      </fieldset>

      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">Deskripsi Produk</label>
        <div class="col-sm-9">
          <textarea class="form-control" name="deskripsi" id="exampleFormControlTextarea1" rows="3"></textarea>
        </div>
      </div>

      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">Upload Foto</label>
        <div class="col-sm-9">
          <input class="form-control" name="foto" type="file" id="formFile">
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