# Praktikum 10 – PHP OOP dan Framework Modular

## 1. Deskripsi Project

Project ini dibuat untuk memenuhi tugas Praktikum 10 mata kuliah Pemrograman Web. Project menerapkan konsep Object Oriented Programming (OOP) menggunakan PHP serta pengembangan framework modular sederhana.

Fitur yang diterapkan meliputi penggunaan class dan object, pembuatan form dinamis, koneksi database, pengelolaan data barang menggunakan CRUD (Create, Read, Update, Delete), template halaman, dan routing menggunakan front controller.

## 2. Kebutuhan Perangkat

Perangkat lunak yang digunakan dalam pengerjaan project ini:

- XAMPP sebagai web server lokal.
- PHP sebagai bahasa pemrograman.
- MySQL sebagai database.
- Visual Studio Code sebagai code editor.
- Web browser untuk menjalankan dan menguji aplikasi.

## 3. Instalasi Project

1. Pastikan XAMPP sudah terinstal.
2. Salin folder project `lab10_php_oop` ke dalam folder `htdocs`.
3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
4. Buka phpMyAdmin melalui alamat `http://localhost/phpmyadmin`.
5. Buat database dengan nama `latihan_oop`.
6. Pastikan tabel `user` dan `data_barang` sudah tersedia di dalam database.
7. Buka project melalui browser dengan alamat:

   `http://localhost/lab10_php_oop/`

## 4. Konfigurasi Database

Konfigurasi database terdapat pada file `config.php`.

Pengaturan koneksi database yang digunakan:

- Host: `localhost`
- Username: `root`
- Password: kosong
- Database: `latihan_oop`

Pastikan nama database dan pengaturan koneksi sesuai dengan konfigurasi MySQL pada komputer yang digunakan.

## 5. Fitur Project

Fitur yang telah diterapkan dalam project ini:

1. Penerapan konsep OOP menggunakan class dan object.
2. Pembuatan class `Mobil`.
3. Pembuatan class `Form` untuk menghasilkan form dinamis.
4. Pembuatan class `Database` untuk mengelola koneksi dan operasi database.
5. Penggunaan template untuk header, sidebar, dan footer.
6. Penerapan routing menggunakan front controller.
7. Pengelolaan data barang menggunakan CRUD.
8. Penggunaan gambar pada data barang.

## 6. Langkah Pengujian

Pengujian dilakukan dengan menjalankan project melalui browser dan mencoba fitur yang tersedia.

1. Membuka halaman utama project.
2. Mengakses halaman artikel dan barang.
3. Menguji fitur tambah data barang.
4. Menguji fitur tampil data barang.
5. Menguji fitur ubah data barang.
6. Menguji fitur hapus data barang.
7. Memastikan gambar barang dapat ditampilkan.
8. Menguji halaman ketika route tidak ditemukan.

## 7. Kendala dan Solusi

Beberapa kendala yang ditemukan selama pengerjaan project antara lain:

- **Tabel database tidak ditemukan:** diselesaikan dengan menyesuaikan nama tabel pada kode dengan tabel yang tersedia di database.
- **Koneksi database gagal:** diselesaikan dengan memeriksa konfigurasi host, username, password, dan nama database.
- **Data barang tidak dapat ditampilkan:** diselesaikan dengan memeriksa query dan struktur tabel database.
- **Gambar barang tidak muncul:** diselesaikan dengan menyesuaikan lokasi folder dan path gambar.
- **Route tidak dapat diakses:** diselesaikan dengan memeriksa konfigurasi `.htaccess` dan daftar route pada `index.php`.

## 8. Kesimpulan

Melalui praktikum ini, konsep PHP OOP dan framework modular sederhana dapat diterapkan dalam sebuah project. Penggunaan class membantu membuat kode lebih terstruktur, sedangkan template dan routing membantu memisahkan tampilan dengan proses pengelolaan halaman. Selain itu, fitur CRUD memungkinkan pengelolaan data barang melalui database MySQL.