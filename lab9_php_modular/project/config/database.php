<?php
$conn = mysqli_connect('localhost', 'root', '', 'latihan1');
if (!$conn) {
    error_log(mysqli_connect_error());
    http_response_code(500);
    exit('Terjadi kesalahan pada koneksi database.');
}
mysqli_set_charset($conn, 'utf8mb4');
?>