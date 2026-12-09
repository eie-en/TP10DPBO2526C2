# PustakaKu — Aplikasi Manajemen Perpustakaan (MVVM PHP Native)

Proyek ini merupakan implementasi Tugas Praktikum Modul 11 DPBO dengan pola arsitektur **Model-View-ViewModel (MVVM)** menggunakan PHP Native, PDO MySQL, dan template HTML murni (*pure HTML views*) tanpa tag `<?php ... ?>`.

## 1. Desain Database

Database yang digunakan bernama `pustakaku_db` dan terdiri dari **4 tabel** dengan **3 relasi (Primary Key – Foreign Key)**:

1. **`kategori`**: Menyimpan kategori buku beserta lokasi rak.
   - `id` (INT, PK, AUTO_INCREMENT)
   - `nama_kategori` (VARCHAR(100))
   - `rak_lokasi` (VARCHAR(50))
2. **`buku`**: Menyimpan data koleksi buku perpustakaan.
   - `id` (INT, PK, AUTO_INCREMENT)
   - `judul_buku` (VARCHAR(150))
   - `penulis` (VARCHAR(100))
   - `tahun_terbit` (INT(4))
   - `id_kategori` (INT, FK -> `kategori.id` ON DELETE CASCADE)
3. **`anggota`**: Menyimpan data anggota perpustakaan.
   - `id` (INT, PK, AUTO_INCREMENT)
   - `nama_anggota` (VARCHAR(100))
   - `email` (VARCHAR(100))
   - `no_telepon` (VARCHAR(30))
4. **`peminjaman`**: Menyimpan transaksi peminjaman buku oleh anggota.
   - `id` (INT, PK, AUTO_INCREMENT)
   - `id_anggota` (INT, FK -> `anggota.id` ON DELETE CASCADE)
   - `id_buku` (INT, FK -> `buku.id` ON DELETE CASCADE)
   - `tanggal_pinjam` (DATE)
   - `lama_hari` (INT)
   - `status` (VARCHAR(30))

### Relasi Antar Tabel
- `kategori (1) ──< (N) buku` melalui `buku.id_kategori -> kategori.id`
- `anggota (1) ──< (N) peminjaman` melalui `peminjaman.id_anggota -> anggota.id`
- `buku (1) ──< (N) peminjaman` melalui `peminjaman.id_buku -> buku.id`

## 2. Desain Kode Program (Arsitektur MVVM)

- `project/config/database.php`: Konfigurasi koneksi database menggunakan PDO.
- `project/database/perpustakaan.sql`: Skema DDL tabel, relasi Foreign Key, dan data awal (*seed data*).
- `project/Models/`: Lapisan **Model** (`KategoriModel`, `BukuModel`, `AnggotaModel`, `PeminjamanModel`) yang menangani query SQL CRUD menggunakan PDO *prepared statements*.
- `project/ViewModels/`: Lapisan **ViewModel** (`KategoriViewModel`, `BukuViewModel`, `AnggotaViewModel`, `PeminjamanViewModel`) yang mengambil data dari Model, memformat dan menyaring data dengan `htmlspecialchars()`, lalu melakukan *data binding* ke template HTML menggunakan `file_get_contents()` dan `str_replace()`.
- `project/Views/`: Lapisan **View** berisi file `.html` murni (`layout.html`, `*_list.html`, `*_form.html`) yang hanya memuat struktur tampilan dan placeholder `{{...}}`.
- `project/index.php`: *Entry point* dan *router* utama berdasarkan query parameter `entity` dan `action`.

## 3. Flow Code

1. Pengguna mengakses URL seperti `index.php?entity=buku&action=list`.
2. `index.php` membaca parameter `entity` dan `action`, lalu menginisialisasi Model dan ViewModel yang sesuai.
3. **Alur Read (`list`) / Form (`add`, `edit`)**: ViewModel meminta data ke Model -> Model menjalankan query `SELECT` -> ViewModel memformat data & men-sanitasi dengan `htmlspecialchars()` -> ViewModel menyuntikkan data ke placeholder `{{...}}` di `Views/*.html` dan membungkusnya ke `layout.html` -> HTML akhir dikirim ke browser.
4. **Alur Mutasi (`save`, `update`, `delete`)**: Pengguna mengirim form (`POST`) atau klik hapus (`GET`) -> `index.php` meneruskan input ke ViewModel -> ViewModel memanggil method `create`/`update`/`delete` pada Model -> Model mengeksekusi query ke MySQL -> `index.php` melakukan redirect (*Post/Redirect/Get*) kembali ke halaman daftar (`action=list`).

## 4. Cara Menjalankan

1. Import file `project/database/perpustakaan.sql` ke MySQL / phpMyAdmin.
2. Sesuaikan kredensial database pada `project/config/database.php` jika diperlukan.
3. Jalankan server lokal di folder `project/` melalui XAMPP (`htdocs`) atau PHP built-in server:
   ```bash
   cd project
   php -S localhost:8000
   ```
4. Buka browser dan akses `http://localhost:8000`.
