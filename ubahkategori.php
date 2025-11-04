<div class="card">
  <div class="card-header" style="background-color: #e3f2fd;">
    Data Produk
  </div>
  <div class="card-body">
    <h5 align="center">Form Ubah Produk</h5><br>
    <?php
      if(isset($_GET['kdbarang'])){
        $kdbarang = $_GET['kdbarang'];
        $a = "SELECT * FROM tbbarang WHERE kdbarang='$kdbarang'";
        $b = mysqli_query($koneksi, $a);
        $c = mysqli_fetch_array($b);
      }
    ?>

    <?php
      if(isset($_POST['simpan'])){
        $nmbarang = $_POST['nmbarang'];
        $idjenis  = $_POST['idjenis'];
        $kondisi  = $_POST['kondisi'];
        $harga    = $_POST['harga'];
        $deskripsi= $_POST['deskripsi'];
        $foto     = $_FILES['foto']['name'];
        $tmp      = $_FILES['foto']['tmp_name'];
        //proses input ke database
        $sql = "UPDATE tbbarang SET nmbarang='$nmbarang', 
        idjenis='$idjenis', kondisi='$kondisi', harga='$harga', deskripsi='$deskripsi', foto='$foto' WHERE kdbarang=$kdbarang)";
        $query = mysqli_query($koneksi, $sql);
        if(strlen($foto)>0){
            $sql2   = "UPDATE tbbarang SET foto='$foto' WHERE kdbarang='$kdbarang'";
            $query2 = mysqli_query($koneksi, $sql2);
            move_uploaded_file($tmp, "image/$foto");
        }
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
          <input type="text" class="form-control" name="kdbarang" value="<?php echo $c['kdbarang']; ?>" disabled>
        </div>
      </div>

      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">Nama Produk</label>
        <div class="col-sm-9">
          <input type="text" class="form-control" name="nmbarang" value="<?php echo $c['nmbarang']; ?>">
        </div>
      </div>

      <div class=" row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">Harga Produk</label>
        <div class="col-sm-9">
          <input type="number" class="form-control" name="harga" value="<?php echo $c['harga']; ?>">
        </div>
      </div>

      <div class=" row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">Kategori Produk</label>
        <div class="col-sm-9">
          <select class="form-select" name="idjenis" aria-label="Default select example">
            <?php
                $j = mysqli_query($koneksi, "SELECT * FROM tbjenis");
                while ($k = mysqli_fetch_array($j)){
                  $pilih = ($k['idjenis'] == $c['idjenis'])? "Selected" : "";
                  echo "<option value='$k[idjenis]' $pilih> $k[jenisbrg]</option>";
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
              <?php if($c['kondisi'] =="Baru"){ echo "checked";}?>>
            <label class=" form-check-label" for="gridRadios1">
              Baru
            </label>
          </div>
          <div class="form-check">
            <input class="form-check-input" name="kondisi" type="radio" name="gridRadios" id="gridRadios2" value="Bekas"
              <?php if($c['kondisi'] =="Bekas"){ echo "checked";}?>>
            <label class="form-check-label" for="gridRadios2">
              Bekas
            </label>
          </div>
        </div>
      </fieldset>

      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">Deskripsi Produk</label>
        <div class="col-sm-9">
          <textarea class="form-control" name="deskripsi" id="exampleFormControlTextarea1"
            rows="3"><?php echo $c['deskripsi']; ?></textarea>
        </div>
      </div>

      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">Upload Foto</label>
        <div class="col-sm-9">
          <img src="image/<?php echo $c['foto'];?>" width="80" height="85">
          <input class=" form-control" name="foto" type="file" id="formFile">
        </div>
      </div>

      <div class="row mb-3">
        <label for="Example" class="col-sm-3 col-form-label">&nbsp;</label>
        <div class="col-sm-9">
          <button type="submit" name="simpan" class="btn btn-primary">SIMPAN</button>
          <a href="?page=dataproduk"><button type="button" name="batal" class="btn btn-warning">BATAL</button></a>
        </div>
      </div>
    </form>
  </div>
</div>
</div><br>