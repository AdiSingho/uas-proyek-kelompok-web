# Aplikasi Katalog Buku dengan Sistem Login dan Favorit

Proyek ini merupakan aplikasi katalog buku sederhana menggunakan PHP native dan database SQLite. Aplikasi ini mendukung fitur login, register, melihat detail buku, dan menambahkan buku ke daftar favorit. Aplikasi ini dikembangkan sebagai bagian dari tugas UAS Pemrograman Web I.

## 📁 Struktur Folder

- `Controller/`  
  - **BukuController.php**: Mengatur logika untuk daftar buku dan detail buku. Menangani pemanggilan model dan meneruskan data ke view.
  - **UserController.php**: Menangani proses login, register, dan logout.
  - **FavoriteController.php**: Mengelola logika penambahan dan penghapusan buku favorit pengguna.

- `Model/`  
  - **Buku.php**: Menyediakan fungsi untuk mengambil semua buku, mencari buku, dan mengambil detail buku berdasarkan ID.
  - **User.php**: Mengatur fungsi login, register, dan validasi pengguna.
  - **Favorite.php**: Membuat halaman favorite untuk menambahkan buku favorit, dan menyambungkan relasi antar user.

- `views/`  
  - `home.php`: Tampilan awal ketika pengguna membuka aplikasi.
  - `listing-buku.php`: Menampilkan daftar seluruh buku.
  - `show-buku.php`: Menampilkan detail dari sebuah buku.
  - `buku/create.php`: Formulir untuk menambahkan buku baru.
  - `buku/edit.php`: Formulir untuk mengedit data buku.
  - `buku/detail.php`: Menampilkan informasi rinci buku (dengan layout berbeda).
  - `buku/favorites.php`: Daftar buku yang sudah ditambahkan sebagai favorit.
  - `user/login.php`: Formulir login pengguna.
  - `user/register.php`: Formulir pendaftaran pengguna.
  - `user/favorite.php`: Menampilkan daftar buku favorit milik pengguna yang sedang login.
  - `404.php`: Halaman error jika rute atau fitur tidak ditemukan.
  - `header.php` & `footer.php`: Template bagian atas dan bawah HTML.
  - `style.css`: File CSS utama untuk mempercantik tampilan UI aplikasi.

- `data/`  
  - `init.sql`: Skrip SQL untuk membuat dan mengisi tabel awal (`users`, `buku`, dan relasi favorit).
  - `database.db`: File database SQLite yang digunakan oleh aplikasi.
  - `users.json`: Data log pengguna (opsional untuk pencatatan manual).

- `index.php`: Titik awal aplikasi. Semua permintaan ke aplikasi web dimulai dari file ini.
- `router.php`: Pengatur rute yang membaca URL dan mengarahkan ke controller dan fungsi yang sesuai.

---

## 👥 Anggota Kelompok

1. **Vera Amalia (202359201001)**  
   - Membuat `Controller/UserController`, `Controller/FavoriteController`, dan semua file di folder `views/`:
     - `views/buku/create.php`, `views/user/login.php`, `views/user/register.php`
     - `views/buku/favorites.php`, `views/show-buku.php`, `views/user/favorite.php`
   - Membuat `Model/User.php`, `Model/Favorite.php`
   - Memperbaiki error database dan menambahkan relasi pada `init.sql`
   - Menata tampilan `home.php`
   - Menyusun laporan proyek

2. **Singgih Adi Nugroho (202359201011)**  
   - Membuat `init.sql`, `database.db`, dan `users.json`
   - Membuat `views/buku/edit.php`, `views/buku/detail.php`
   - Memperbaiki `BukuController` dan `index.php`
   - Memperbaiki sistem login dan register
   - Menyediakan laptop untuk testing dan perwakilan push ke GitHub

3. **Lusiana Estela Rao (202359201037)**  
   - Membuat `BukuController`, `Model/Buku.php`, dan `views/404.php`
   - Membuat `views/listing-buku.php`
   - Membuat `router.php`

4. **Krisologus Genesis Santiago Sentunu (202359201023)**  
   - Membuat tampilan UI di `views/style.css`
   - Membuat `views/header.php`

5. **Novriadi R. Naibaho (202359201041)**  
   - Membuat tampilan dashboard `index.php`
   - Membuat `views/footer.php`

---

## 💻 Cara Menjalankan Aplikasi

Buka browser dan akses http://localhost:8000/index.php untuk menggunakan aplikasi. Semua file dan folder telah disiapkan, termasuk file database (data/database.db) sehingga pengguna tidak perlu melakukan inisialisasi atau migrasi data secara manual.