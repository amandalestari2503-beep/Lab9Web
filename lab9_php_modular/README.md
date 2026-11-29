# Lab9Web - Praktikum 9: PHP Modular

## Tujuan Project
Menerapkan modularisasi PHP: template (header/footer), function (helpers),
struktur direktori, routing sederhana dengan whitelist, dan integrasi CRUD
data barang dari praktikum sebelumnya.

## Kebutuhan Perangkat
- XAMPP (Apache, PHP, MySQL)
- Browser
- Visual Studio Code

## Cara Menjalankan
1. Salin folder ke `C:\xampp\htdocs\lab9_php_modular`.
2. Start Apache dan MySQL di XAMPP.
3. Pastikan database `latihan1` dengan tabel `data_barang` tersedia.
4. Latihan: buka `http://localhost/lab9_php_modular/home.php`.
5. Aplikasi modular: buka `http://localhost/lab9_php_modular/project/index.php`.

## Struktur Direktori
(tempel struktur folder project, lihat modul bagian F)

## Daftar Rute
| Parameter page | File | Keterangan |
|---|---|---|
| dashboard | views/dashboard.php | Halaman utama |
| barang/list | modules/barang/list.php | Daftar barang |
| barang/add | modules/barang/add.php | Tambah barang |
| barang/edit | modules/barang/edit.php | Ubah barang |
| barang/delete | modules/barang/delete.php | Hapus barang (POST) |
Halaman yang tidak terdaftar menampilkan 404.

## Langkah Praktikum
1. Uji include dan require.
2. Membuat template header/footer dan halaman.
3. Membuat function dan helper.
4. Menyusun struktur direktori.
5. Membuat router dengan whitelist dan halaman 404.
6. Refactor CRUD ke struktur modular.

## Kendala dan Solusi
- File functions.php tidak ditemukan karena salah ketik nama (fuctions.php); diperbaiki dengan rename.
- Folder modul masih bernama `user`; di-rename menjadi `barang`.
(tambahkan kendala lain yang kamu alami)

## Sreenshot hasil projek
Screenshot hasil praktikum 
![](ss1.png)
![](ss2.png)
![](ss3.png)
![](ss4.png)
![](ss5.png)
![](ss6.png)
![](ss7.png)
![](ss8.png)
![](ss9.png)
![](ss10.png)
![](ss11.png)
![](ss12.png)
![](ss13.png)
![](ss14.png)
![](ss15.png)
![](ss16.png)
![](ss17.png)
![](ss18.png)
![](ss19.png)
![](ss20.png)
![](ss21.png)