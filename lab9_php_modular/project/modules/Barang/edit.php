<section class="content">
  <h2>Ubah Barang</h2>
  <p>Form ubah barang ditampilkan pada bagian ini.</p>
  <a href="index.php?page=barang/list">Kembali</a>
</section>

<?php
$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT * FROM data_barang WHERE id_barang = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$barang = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$barang) {
    echo '<section class="content"><h2>Barang tidak ditemukan</h2>
          <a href="index.php?page=barang/list">Kembali</a></section>';
    return;
}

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
            "UPDATE data_barang SET nama=?, kategori=?, harga_jual=?, stok=? WHERE id_barang=?");
        mysqli_stmt_bind_param($stmt, 'ssiii', $nama, $kategori, $harga, $stok, $id);
        mysqli_stmt_execute($stmt);
        header('Location: index.php?page=barang/list');
        exit;
    }
    $barang['nama'] = $nama; $barang['kategori'] = $kategori;
    $barang['harga_jual'] = $harga; $barang['stok'] = $stok;
}
?>
<section class="content">
  <h2>Ubah Barang</h2>
  <?php if ($error): ?><p style="color:#c62828"><?= e($error) ?></p><?php endif; ?>
  <form method="post" action="index.php?page=barang/edit&id=<?= $id ?>">
    <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
    <p><label>Nama<br><input type="text" name="nama" value="<?= e((string)$barang['nama']) ?>" required></label></p>
    <p><label>Kategori<br><input type="text" name="kategori" value="<?= e((string)$barang['kategori']) ?>"></label></p>
    <p><label>Harga Jual<br><input type="number" name="harga_jual" min="0" value="<?= (int)$barang['harga_jual'] ?>" required></label></p>
    <p><label>Stok<br><input type="number" name="stok" min="0" value="<?= (int)$barang['stok'] ?>" required></label></p>
    <button type="submit">Simpan Perubahan</button>
    <a href="index.php?page=barang/list">Batal</a>
  </form>
</section>