Saya Aghni Lutvia Sari dengan NIM 2508921 mengerjakan TP2
dalam mata kuliah DPBO untuk keberkahanNya maka saya
tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

## 1. Desain Database

Aplikasi **PustakaKu** memakai satu database bernama `pustakaku_db` yang skrip SQL-nya sudah disiapkan di `project/database/perpustakaan.sql`. Di dalamnya ada 4 tabel utama yang saling terhubung lewat 3 relasi *Foreign Key*, dan semuanya memakai *engine* `InnoDB` biar relasi datanya terjaga rapi.

* **Tabel `kategori**`: Dipakai buat menyimpan daftar jenis kategori buku sekaligus lokasi raknya. Kolomnya terdiri dari `id` sebagai kunci utama (*Primary Key* yang otomatis naik angkanya), `nama_kategori` untuk nama kategorinya, dan `rak_lokasi` untuk kode rak tempat buku ditaruh.


* **Tabel `buku**`: Menyimpan data koleksi buku yang ada di perpustakaan. Isinya ada `id` sebagai *Primary Key*, `judul_buku`, `penulis`, `tahun_terbit`, dan `id_kategori` yang nyambung ke tabel `kategori`.


* **Tabel `anggota**`: Menyimpan data orang-orang yang terdaftar sebagai anggota perpustakaan. Kolomnya meliputi `id` sebagai *Primary Key*, `nama_anggota`, `email`, dan `no_telepon`.


* **Tabel `peminjaman**`: Mencatat setiap transaksi peminjaman buku oleh anggota. Di dalamnya ada `id` sebagai *Primary Key*, `id_anggota` yang merujuk ke tabel `anggota`, `id_buku` yang merujuk ke tabel `buku`, `tanggal_pinjam`, `lama_hari` untuk durasi pinjamnya, dan `status` yang nilainya antara `'Dipinjam'` atau `'Dikembalikan'`.



Hubungan antar tabelnya juga sederhana dan gampang diikuti: satu kategori bisa punya banyak buku lewat `buku.id_kategori`, satu anggota bisa meminjam berkali-kali lewat `peminjaman.id_anggota`, dan satu judul buku bisa muncul di banyak catatan peminjaman lewat `peminjaman.id_buku`. Semua relasi ini dipasangi `ON DELETE CASCADE`, jadi kalau misalnya satu kategori atau anggota dihapus, data terkait di tabel lain ikut terhapus otomatis biar nggak ada data yatim yang nyangkut di database.

---

## 2. Desain Kode Program

Kode programnya disusun memakai pola **MVVM (Model-View-ViewModel)** dengan PHP Native. Intinya, tiap bagian punya tugas masing-masing supaya urusan database, pengolahan data, dan tampilan HTML nggak campur aduk dalam satu file.

* **`project/config/database.php`**: Bagian ini khusus ngurus koneksi dari PHP ke MySQL pakai `PDO`. Pengaturannya dibuat supaya kalau ada error langsung muncul pengecualian (*exception*) dan hasil pengambilan datanya langsung berbentuk array asosiatif.


* **`project/Models/`**: Lapisan Model ini tugasnya cuma satu, yaitu ngobrol langsung sama database untuk urusan CRUD (ambil semua data, ambil satu data berdasarkan ID, tambah, ubah, dan hapus). Ada empat file di sini: `KategoriModel.php`, `BukuModel.php`, `AnggotaModel.php`, dan `PeminjamanModel.php`. Khusus di `BukuModel` dan `PeminjamanModel`, query `getAll()` pakai `JOIN` supaya info dari tabel lain—seperti nama kategori, nama anggota, dan judul buku—bisa langsung ikut tampil. Semua query yang menerima input juga sudah pakai *prepared statement* biar lebih aman.


* **`project/ViewModels/`**: Lapisan ViewModel jadi jembatan di tengah antara Model dan View. Isinya ada `KategoriViewModel.php`, `BukuViewModel.php`, `AnggotaViewModel.php`, dan `PeminjamanViewModel.php`. Kerjanya adalah meminta data dari Model (bisa lebih dari satu Model, misalnya `PeminjamanViewModel` juga manggil `AnggotaModel` dan `BukuModel` buat ngisi pilihan *dropdown* di form), membersihkan teks pakai `htmlspecialchars()` biar aman saat ditampilkan, lalu menempelkan data ke template HTML menggunakan `file_get_contents()` dan `str_replace()`.


* **`project/Views/`**: Lapisan View ini murni berisi file `.html` tanpa ada kode `<?php ... ?>` sama sekali. File `layout.html` jadi kerangka utamanya yang memuat menu navigasi, CSS, dan tempat kosong `{{content}}`. Sementara file lainnya (`*_list.html` dan `*_form.html`) cuma berisi kerangka tabel atau form dengan penanda seperti `{{buku_rows}}` atau `{{form_action}}` yang nanti diisi otomatis oleh ViewModel.


* **`project/index.php`**: File ini jadi pintu masuk sekaligus pengatur arah (*router*) aplikasi. Dia baca parameter `entity` dan `action` dari URL (kalau kosong, otomatis diarahkan ke daftar `buku`), lalu memanggil Model dan ViewModel yang sesuai.



---

## 3. Flow Code (Alur Kerja Program)

Kalau dilihat dari awal pengguna membuka halaman sampai datanya berubah di database, alurnya berjalan seperti ini:

1. **Masuk lewat `index.php**`: Setiap kali pengguna mengklik menu atau tombol, browser mengirim alamat seperti `index.php?entity=peminjaman&action=list`. `index.php` langsung mengecek entitas mana yang diminta (`kategori`, `buku`, `anggota`, atau `peminjaman`), menyiapkan Model dan ViewModel-nya, lalu menjalankan aksi yang sesuai.


2. **Saat melihat daftar data (`action=list`)**: `index.php` memanggil `renderList()` di ViewModel. ViewModel mengambil seluruh data dari Model lewat `getAll()`, menyusunnya jadi baris-baris tabel HTML yang sudah dibersihkan dengan `htmlspecialchars()`, lalu memasukkannya ke file `*_list.html` dan membungkusnya ke dalam `layout.html`. Setelah jadi HTML utuh, `index.php` langsung menampilkannya ke browser dengan `echo`.


3. **Saat membuka form tambah atau edit (`action=add` & `action=edit`)**: Kalau pengguna mau menambah data (`add`), ViewModel menyiapkan form kosong (khusus peminjaman otomatis diisi tanggal hari ini dan durasi awal 7 hari) dengan tujuan pengiriman ke `action=save`. Kalau mau mengubah data (`edit`), ViewModel mengambil data lama dulu pakai `getById($id)`, mengisi kolom-kolom form serta menandai pilihan *dropdown* yang cocok, lalu mengarahkan form-nya ke `action=update&id=...`.


4. **Saat menyimpan atau mengubah data (`action=save` & `action=update`)**: Begitu tombol **Simpan** ditekan, data dari form dikirim lewat `POST` ke `index.php`. `index.php` merapikan inputnya dulu (menghapus spasi berlebih atau memastikan angka bertipe `int`), lalu meneruskannya ke ViewModel dan diteruskan lagi ke `create()` atau `update()` di Model untuk disimpan ke MySQL. Setelah selesai, `index.php` langsung mengarahkan ulang (*redirect*) browser balik ke halaman daftar (`action=list`) supaya data terbarunya langsung terlihat.


5. **Saat menghapus data (`action=delete`)**: Ketika pengguna klik tombol **Hapus** dan menyetujui kotak konfirmasi, `index.php` mengambil `id` dari URL, memanggil method hapus di ViewModel yang meneruskannya ke `delete($id)` di Model, lalu mengarahkan halaman kembali ke daftar terbaru.


## Dokumentasi
(skrinrikort ada di directory)

