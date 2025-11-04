<div class="card">
  <div class="card-header" style="background-color: #e3f2fd;">
    Data Kategori
  </div>
  <div class="card-body">
    <h5 align="center">Data Kategori Mataram Olshop</h5>
    <a href="?page=tambahkategori">
      <button type="button" href="" class="btn btn-outline-success">TAMBAH
      </button></a><br><br>
    <table id="example" class="table table-striped" style="width:100%">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Kategori</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $tampil = "SELECT * FROM tbjenis";
        $query = mysqli_query($koneksi, $tampil);
        while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
          <td><?php echo $data['idjenis'];?></td>
          <td><?php echo $data['jenisbrg'];?></td>
          <td>
            <a href="?page=ubahkategori&&idjenis=<?php echo $data['idjenis'];?>"><i class="fas fa-edit"></i></a>
            <a href="javascript:if(confirm('Yakin Ingin Menghapus Data ini?'))
                    {document.location='hapuskategori.php?idjenis=<?php echo $data['idjenis'];?>';}"><i
                class="fas fa-trash-alt"></i></a>
          </td>
        </tr>
        <?php }?>
      </tbody>
    </table>
  </div>
</div>
</div><br>