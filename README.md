# Praktikum 10 dan 11 – PHP OOP, Framework Modular, Autentikasi dan Manajemen Sesi

## 1. Deskripsi Project

Project ini dibuat untuk memenuhi tugas Praktikum 10 dan Praktikum 11 mata kuliah Pemrograman Web. Project menerapkan konsep Object Oriented Programming (OOP) menggunakan PHP serta pengembangan framework modular sederhana.

Pada Praktikum 10, project menerapkan penggunaan class dan object, pembuatan form dinamis, koneksi database, pengelolaan data barang menggunakan CRUD (Create, Read, Update, Delete), template halaman, dan routing menggunakan front controller.

Pada Praktikum 11, project dikembangkan dengan menambahkan fitur autentikasi dan manajemen sesi pengguna, meliputi registrasi, login, logout, password hashing, pembatasan akses halaman, serta pengaturan hak akses berdasarkan role pengguna.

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
4. Buat database dengan nama `latihan_oop`.
5. Pastikan tabel `user` dan `data_barang` tersedia di dalam database.
6. Pastikan tabel `user` memiliki kolom `password_hash` dan `role`.
7. Sesuaikan konfigurasi koneksi database dengan pengaturan MySQL.
8. Buka project melalui browser dengan alamat:

   `http://localhost/lab10_php_oop/index.php`

## 4. Konfigurasi Database

Database yang digunakan dalam project ini bernama `latihan_oop`.
Konfigurasi koneksi database disimpan pada file `config.php` yang berada di folder utama project.
Pengaturan koneksi database yang digunakan:

- Host: `localhost`
- Username: `root`
- Password: kosong
- Database: `latihan_oop`

File `class/Database.php` menggunakan konfigurasi dari `config.php` untuk menghubungkan aplikasi dengan database MySQL menggunakan MySQLi.

Tabel yang digunakan:

- `user`: menyimpan data pengguna.
- `data_barang`: menyimpan data barang.

Pada tabel `user`, terdapat penambahan kolom:

- `password_hash`: menyimpan password dalam bentuk hash.
- `role`: menyimpan hak akses pengguna, seperti `user` dan `admin`.

Password disimpan menggunakan fungsi `password_hash()` dan diperiksa menggunakan `password_verify()`.

## 5. Fitur Project

### A. Fitur Praktikum 10

1. Penerapan konsep OOP menggunakan class dan object.
2. Pembuatan class `Mobil`.
3. Pembuatan class `Form` untuk menghasilkan form dinamis.
4. Pembuatan class `Database` untuk mengelola koneksi dan operasi database.
5. Penggunaan template untuk header, sidebar, dan footer.
6. Penerapan routing menggunakan front controller.
7. Pengelolaan data barang menggunakan CRUD.
8. Penggunaan gambar pada data barang.

### B. Fitur Praktikum 11

1. Registrasi pengguna dengan validasi data.
2. Validasi email dan password.
3. Pengecekan email yang sudah terdaftar.
4. Penyimpanan password menggunakan password hashing.
5. Login menggunakan email dan password.
6. Logout dan penghapusan session.
7. Penggunaan session untuk menyimpan informasi pengguna.
8. Pembatasan akses halaman menggunakan `Auth::requireLogin()`.
9. Pengaturan hak akses berdasarkan role menggunakan `Auth::requireRole()`.
10. Halaman Dashboard untuk menampilkan informasi pengguna.
11. Halaman Profil untuk menampilkan nama, email, dan role pengguna.
12. Penanganan halaman yang tidak ditemukan menggunakan respons 404.
13. Pembatasan akses halaman admin menggunakan respons 403.

### C. Fitur Praktikum 12 – Integrasi REST API, JSON, Fetch API dan AJAX

Praktikum 12 mengembangkan project dengan menambahkan integrasi REST API menggunakan format JSON dan Fetch API untuk melakukan komunikasi data antara halaman web dengan server tanpa memuat ulang seluruh halaman.

Fitur yang diterapkan:

1. Pembuatan endpoint REST API pada file `api/barang.php`.
2. Pengambilan data barang menggunakan metode HTTP GET.
3. Penambahan data barang menggunakan metode HTTP POST.
4. Perubahan seluruh data barang menggunakan metode HTTP PUT.
5. Perubahan sebagian data barang menggunakan metode HTTP PATCH.
6. Penghapusan data barang menggunakan metode HTTP DELETE.
7. Penggunaan JSON sebagai format pertukaran data.
8. Penggunaan Fetch API pada file `assets/js/barang-api.js`.
9. Penampilan data barang secara dinamis pada halaman API Demo.
10. Validasi input sebelum data diproses oleh server.
11. Pembatasan akses untuk operasi perubahan data dengan autentikasi pengguna.
12. Penggunaan CSRF token untuk melindungi permintaan perubahan data.

### D. Dokumentasi REST API Praktikum 12

**Alamat Endpoint:**

`http://localhost/lab10_php_oop/api/barang.php`

**Metode HTTP yang digunakan:**

| Metode | Fungsi |
|---|---|
| GET | Mengambil seluruh data barang |
| POST | Menambahkan data barang |
| PUT | Mengubah seluruh data barang |
| PATCH | Mengubah sebagian data barang |
| DELETE | Menghapus data barang |

**Format Request dan Response:**

Request untuk operasi POST, PUT, PATCH, dan DELETE menggunakan format JSON.

Response dari server menggunakan format JSON dengan informasi status keberhasilan dan data atau pesan hasil proses.

**Contoh Response GET:**

```json
{
  "success": true,
  "data": [
    {
      "id_barang": "8",
      "kategori": "smartphone",
      "nama": "Xiaomi",
      "gambar": null,
      "harga_beli": "2000000",
      "harga_jual": "2400000",
      "stok": "50"
    }
  ]
}
```

**Autentikasi dan Keamanan:**

- GET dapat diakses tanpa login.
- POST, PUT, PATCH, dan DELETE memerlukan login.
- Permintaan perubahan data menggunakan CSRF token.
- Server melakukan validasi input sebelum memproses data.

## 6. Daftar Route

Route yang tersedia dalam project:

| Route | Keterangan |
|---|---|
| `artikel/index` | Menampilkan artikel |
| `artikel/tambah` | Menambah artikel |
| `artikel/ubah` | Mengubah artikel |
| `barang/index` | Menampilkan barang |
| `barang/tambah` | Menambah barang |
| `barang/ubah` | Mengubah barang |
| `barang/hapus` | Menghapus barang |
| `barang/api-demo` | Halaman demo integrasi REST API |
| `auth/register` | Registrasi pengguna |
| `auth/login` | Login pengguna |
| `auth/logout` | Logout pengguna |
| `auth/profile` | Profil pengguna |
| `dashboard/index` | Dashboard pengguna |
| `admin/kelola` | Halaman khusus admin |

## 7. Langkah Pengujian

Pengujian dilakukan dengan menjalankan project melalui browser dan mencoba fitur yang tersedia.

### A. Pengujian Praktikum 10

1. Membuka halaman utama project.
2. Mengakses halaman artikel dan barang.
3. Menguji fitur tambah data barang.
4. Menguji fitur tampil data barang.
5. Menguji fitur ubah data barang.
6. Menguji fitur hapus data barang.
7. Memastikan gambar barang dapat ditampilkan.
8. Menguji halaman ketika route tidak ditemukan.

### B. Pengujian Praktikum 11

1. Menguji registrasi dengan data kosong.
2. Menguji validasi format email.
3. Menguji password kurang dari 8 karakter.
4. Menguji konfirmasi password.
5. Menguji registrasi dengan email yang sudah terdaftar.
6. Menguji registrasi menggunakan data yang valid.
7. Memastikan password tersimpan dalam bentuk hash pada database.
8. Menguji login dengan password yang salah.
9. Menguji login menggunakan data yang benar.
10. Menguji akses Dashboard setelah login.
11. Menguji akses Dashboard tanpa login.
12. Menguji refresh halaman Dashboard.
13. Menguji logout.
14. Menguji akses Dashboard setelah logout.
15. Menguji route yang tidak terdaftar dan memastikan muncul respons 404.
16. Menguji akses halaman admin menggunakan akun dengan role `user` dan memastikan muncul respons 403.
17. Menguji halaman Profil pengguna.

### C. Pengujian Praktikum 12

1. Mengakses endpoint `api/barang.php` menggunakan browser untuk memastikan data berhasil ditampilkan dalam format JSON.
2. Menguji pengambilan data barang menggunakan metode GET.
3. Menguji penambahan data barang menggunakan metode POST.
4. Menguji perubahan seluruh data barang menggunakan metode PUT.
5. Menguji perubahan sebagian data barang menggunakan metode PATCH.
6. Menguji penghapusan data barang menggunakan metode DELETE.
7. Menguji penampilan data menggunakan Fetch API pada halaman API Demo.
8. Menguji permintaan melalui tab Network pada Developer Tools browser.
9. Menguji operasi penambahan data tanpa login untuk memastikan akses ditolak.
10. Menguji input tidak valid untuk memastikan server menolak data yang tidak sesuai.
11. Memastikan data yang berhasil ditambahkan atau diubah tersimpan pada database MySQL.

## 8. Kendala dan Solusi

Beberapa kendala yang ditemukan selama pengerjaan project antara lain:

- **Tabel database tidak ditemukan:** diselesaikan dengan menyesuaikan nama tabel pada kode dengan tabel yang tersedia di database.
- **Koneksi database gagal:** diselesaikan dengan memeriksa konfigurasi host, username, password, dan nama database.
- **Data barang tidak dapat ditampilkan:** diselesaikan dengan memeriksa query dan struktur tabel database.
- **Gambar barang tidak muncul:** diselesaikan dengan menyesuaikan lokasi folder dan path gambar.
- **Route tidak dapat diakses:** diselesaikan dengan memeriksa konfigurasi `.htaccess` dan daftar route pada `index.php`.
- **Password tidak sesuai saat login:** diselesaikan dengan memeriksa proses penyimpanan password menggunakan `password_hash()` dan proses verifikasi menggunakan `password_verify()`.
- **Halaman admin tidak dapat diakses oleh pengguna biasa:** diselesaikan dengan menerapkan pemeriksaan role menggunakan `Auth::requireRole()`.
- **Endpoint API tidak dapat diakses:** diselesaikan dengan memeriksa alamat endpoint dan konfigurasi routing project.
- **Permintaan Fetch API gagal:** diselesaikan dengan memeriksa URL endpoint, metode HTTP, format JSON, dan respons server.
- **Permintaan perubahan data ditolak:** diselesaikan dengan memeriksa status login, CSRF token, dan validasi input.

## 9. Akun Pengujian

Akun pengujian dibuat melalui halaman registrasi aplikasi.

- Role pengguna: `user`
- Role admin: diatur secara manual melalui database.

Password akun pengujian tidak dituliskan dalam dokumentasi ini.

## 10. Kesimpulan

Melalui Praktikum 10, 11, dan 12, project aplikasi berbasis PHP berhasil dikembangkan secara bertahap dengan menerapkan konsep OOP, framework modular sederhana, autentikasi, manajemen sesi, serta integrasi REST API.

Pada Praktikum 10, project menerapkan pengelolaan data barang menggunakan database MySQL dan fitur CRUD. Pada Praktikum 11, project dikembangkan dengan menambahkan autentikasi pengguna, password hashing, session, dan pembatasan hak akses berdasarkan role.

Pada Praktikum 12, project dikembangkan dengan menambahkan REST API menggunakan format JSON dan Fetch API. API mendukung metode GET, POST, PUT, PATCH, dan DELETE untuk mengelola data barang tanpa perlu memuat ulang seluruh halaman.

Dengan pengembangan tersebut, project menjadi lebih terstruktur, memiliki pengaturan akses pengguna, serta mampu melakukan pertukaran data antara client dan server secara asynchronous.


