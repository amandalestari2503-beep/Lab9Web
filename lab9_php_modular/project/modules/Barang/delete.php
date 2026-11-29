<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrfValid()) {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = mysqli_prepare($conn, "DELETE FROM data_barang WHERE id_barang = ?");
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
}
header('Location: index.php?page=barang/list');
exit;