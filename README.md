# Rental PS Firman

Web sederhana buat ngelola data rental PlayStation pakai PHP 8 native (PDO) dan MySQL. Sengaja dibuat polos pakai CSS biasa tanpa framework supaya kodenya gampang dibaca dan enteng pas dibuka di lokal ataupun hosting.

Di web ini sudah ada CRUD data unit PS, pencarian, filter status, sampai halaman login yang misahin akses antara `admin` dan `user` biasa.

## Fitur di Dalam Web

### Login, Daftar Akun, dan Logout (`login.php`, `register.php`, `logout.php`)
Halaman utama tidak bisa dibuka sebelum login dulu. Password tidak pernah disimpan polos di database, semuanya di-hash pakai `password_hash()` lalu dicek pakai `password_verify()` pas masuk. Kalau ada yang salah password sampai 5 kali berturut-turut, form login otomatis ketahan selama 60 detik. Untuk yang belum punya akun, tinggal daftar di `register.php` dan otomatis dapat role `user`, sekalian cek format email pakai `filter_var()`. Pas klik Logout, semua data session langsung dibersihkan pakai `session_unset()` dan `session_destroy()`.

### Daftar Unit PS (`index.php`)
Tabel utama mengambil data gabungan dari `unit_rental` dan `kategori_konsol` lewat query `INNER JOIN`, jadi nama konsol dan tarif sewanya langsung tampil bareng. Di bagian atas ada hitungan ringkas total unit, kolom cari, sama filter status (`Tersedia`, `Sedang Main`, `Maintenance`). Kalau login sebagai `admin`, tombol tambah, edit, dan hapus akan muncul semua. Beda dengan `user` biasa yang cuma bisa lihat daftar dan ngecek unit mana yang lagi kosong.

### Tambah dan Edit Data (`tambah.php`, `edit.php`)
Khusus buat `admin`. Kalau akun `user` nekat buka URL `tambah.php` atau `edit.php` secara langsung, sistem bakal nolak dan ngebalikin ke `index.php`. Di `tambah.php` ada pengecekan kode unit biar tidak ada yang kembar, sementara `edit.php` langsung ngisi form otomatis dari data lama sesuai `id_unit`. Input angka kayak jumlah stik dan pilihan kategori dicek dulu pakai `filter_var()`.

### Hapus Data (`hapus.php` & `footer.php`)
Tombol hapus tidak langsung buang data begitu diklik. Kotak konfirmasi muncul dulu di tengah layar, baru setelah dikonfirmasi datanya dikirim lewat `POST` ke `hapus.php`.

## Susunan File

```text
.
├── assets/
│   └── style.css
├── 244242008.sql
├── config.php
├── edit.php
├── erd_rental_ps.png
├── footer.php
├── hapus.php
├── header.php
├── index.php
├── login.php
├── logout.php
├── register.php
└── tambah.php
```

## Database (`244242008`)

File `244242008.sql` berisi 3 tabel:
- `kategori_konsol`: tabel induk untuk jenis PS, tarif per jam, dan deskripsi singkat.
- `unit_rental`: tabel data unit/penyewa PS yang terhubung ke `kategori_konsol` lewat foreign key `id_kategori` (`ON DELETE RESTRICT` dan `ON UPDATE CASCADE`).
- `users`: nyimpen akun login (`username`, `email`, `password` hasil hash, dan `role`).

Akun bawaan di file SQL:
- Admin: `firman` / `firman123`
- User: `reza` / `reza123`

## Cara Jalanin di Lokal (XAMPP)

1. Nyalain Apache sama MySQL di XAMPP Control Panel.
2. Taruh folder proyek di `C:\xampp\htdocs\rental_ps\`.
3. Buka `http://localhost/phpmyadmin`, masuk ke tab **Import**, lalu pilih file `244242008.sql`. Database `244242008` beserta tabel dan isi awalnya bakal kebikin otomatis.
4. Di `config.php`, koneksi ke `localhost` sudah diatur otomatis (user `root`, password kosong, database `244242008`).
5. Buka browser lalu masuk ke `http://localhost/rental_ps/login.php`.

## Catatan Keamanan

- Semua query yang nerima input dari form atau URL pakai PDO prepared statement (`prepare()` dan `execute()`) dengan `PDO::ATTR_EMULATE_PREPARES => false`.
- Tiap teks dari database yang dicetak ke HTML dilewatkan ke fungsi `e()` (`htmlspecialchars` pakai `ENT_QUOTES` dan `UTF-8`) buat cegah XSS.
- Input angka dan email divalidasi di sisi PHP memakai `filter_var()`.
- Hapus data wajib lewat `POST` dan cuma bisa dijalankan kalau login sebagai `admin`.
- Error database tidak ditampilkan mentah ke layar, tapi dicatat ke error log PHP.
