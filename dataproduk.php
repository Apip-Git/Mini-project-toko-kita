<div class="card">
  <div class="card-header" style="background-color: #e3f2fd;">
    Data Produk
  </div>
  <div class="card-body">
    <h5 align="center">Data Produk Mataram Olshop</h5>
    <a href="?page=tambahproduk">
      <button type="button" class="btn btn-outline-success">TAMBAH
      </button></a><br><br>
    <table id="example" class="table table-striped" style="width:100%">
      <thead>
        <tr>
          <th>foto</th>
          <th>Kode</th>
          <th>Nama Produk</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Kondisi</th>
          <th>Deskripsi</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $tampil = "SELECT * FROM tbbarang, tbjenis WHERE tbbarang.idjenis=tbjenis.idjenis";
        $query = mysqli_query($koneksi, $tampil);
        while($data = mysqli_fetch_array($query)){
        $harga = "Rp. ".number_format($data['harga'],0,',','.').",00";
        ?>
        <tr>
          <td><img src="image/<?php echo $data['foto'];?>" width="80"></td>
          <td><?php echo $data['kdbarang'];?></td>
          <td><?php echo $data['nmbarang'];?></td>
          <td><?php echo $data['jenisbrg'];?></td>
          <td><?php echo $data['kondisi'];?></td>
          <td><?php echo $harga;?></td>
          <td><?php echo $data['deskripsi'];?></td>
          <td>
            <a href="?page=ubahproduk&&kdbarang=<?php echo $data['kdbarang'];?>"><i class="fas fa-edit"></i></a>
            <a href="javascript:if(confirm('Yakin Ingin Menghapus Data ini?'))
                    {document.location='hapusproduk.php?kdbarang=<?php echo $data['kdbarang'];?>';}"><i
                class="fas fa-trash-alt"></i></a>
          </td>
        </tr>
        <?php }?>
      </tbody>
    </table>
  </div>
</div>
</div><br>