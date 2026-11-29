<section class="content">
  <h2>Tambah Barang</h2>
  <form method="post" action="">
    <label>Nama</label>
    <input type="text" name="nama" required>
    <button type="submit">Simpan</button>
  </form>
</section>
<?php
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama     = trim($_POST['nama'] ?? '');
    $kategori = trim($_POST['kategori'] ?? '');
    $harga    = (int)($_POST['harga_jual'] ?? 0);
    $stok     = (int)($_POST['stok'] ?? 0);

    if (!csrfValid()) {
        $error = 'Token tidak valid, muat ulang halaman.';
    } elseif ($nama === '') {
        $error = 'Nama barang wajib diisi.';
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO data_barang (nama, kategori, harga_jual, stok) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'ssii', $nama, $kategori, $harga, $stok);
        mysqli_stmt_execute($stmt);
        header('Location: index.php?page=barang/list');
        exit;
    }
}
?>
<section class="content">
  <h2>Tambah Barang</h2>
  <?php if ($error): ?><p style="color:#c62828"><?= e($error) ?></p><?php endif; ?>
  <form method="post" action="index.php?page=barang/add">
    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
    <p><label>Nama<br><input type="text" name="nama" required></label></p>
    <p><label>Kategori<br><input type="text" name="kategori"></label></p>
    <p><label>Harga Jual<br><input type="number" name="harga_jual" min="0" required></label></p>
    <p><label>Stok<br><input type="number" name="stok" min="0" required></label></p>
    <button type="submit">Simpan</button>
    <a href="index.php?page=barang/list">Batal</a>
  </form>
</section>