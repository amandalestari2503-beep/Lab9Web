<section class="content">
  <h2>Data Barang</h2>
  <p>Daftar barang ditampilkan pada bagian ini.</p>
  <p>Contoh harga: <?php echo formatRupiah(150000); ?></p>
  <a href="index.php?page=barang/add">Tambah Barang</a>
</section>
<?php
$result = mysqli_query($conn, "SELECT * FROM data_barang ORDER BY id_barang DESC");
?>
<section class="content">
  <h2>Data Barang</h2>
  <a href="index.php?page=barang/add">Tambah Barang</a>
  <table border="1" cellpadding="6" cellspacing="0" style="margin-top:12px; width:100%">
    <tr>
      <th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <tr>
      <td><?= e((string)$row['nama']) ?></td>
      <td><?= e((string)$row['kategori']) ?></td>
      <td><?= formatRupiah((float)$row['harga_jual']) ?></td>
      <td><?= (int)$row['stok'] ?></td>
      <td>
        <a href="index.php?page=barang/edit&id=<?= (int)$row['id_barang'] ?>">Ubah</a>
        <form method="post" action="index.php?page=barang/delete" style="display:inline"
              onsubmit="return confirm('Hapus barang ini?')">
          <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
          <input type="hidden" name="id" value="<?= (int)$row['id_barang'] ?>">
          <button type="submit">Hapus</button>
        </form>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</section>