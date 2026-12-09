-- buat database pustakaku_db
CREATE DATABASE IF NOT EXISTS pustakaku_db;
USE pustakaku_db;

-- tabel kategori buku
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(100) NOT NULL,
  `rak_lokasi` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- tabel buku, relasi ke kategori
CREATE TABLE IF NOT EXISTS `buku` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul_buku` varchar(150) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `tahun_terbit` int(4) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_buku_kategori` (`id_kategori`),
  CONSTRAINT `fk_buku_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- tabel anggota perpustakaan
CREATE TABLE IF NOT EXISTS `anggota` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_anggota` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_telepon` varchar(30) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- tabel transaksi peminjaman, relasi ke anggota dan buku
CREATE TABLE IF NOT EXISTS `peminjaman` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_anggota` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `lama_hari` int(11) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'Dipinjam',
  PRIMARY KEY (`id`),
  KEY `fk_peminjaman_anggota` (`id_anggota`),
  KEY `fk_peminjaman_buku` (`id_buku`),
  CONSTRAINT `fk_peminjaman_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_peminjaman_buku` FOREIGN KEY (`id_buku`) REFERENCES `buku` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- data awal biar tabel langsung ada isinya
INSERT INTO `kategori` (`id`, `nama_kategori`, `rak_lokasi`) VALUES
(1, 'Teknologi & Pemrograman', 'Rak A-01'),
(2, 'Sastra & Fiksi', 'Rak B-02'),
(3, 'Sains Populer', 'Rak C-01'),
(4, 'Sejarah & Budaya', 'Rak D-03');

INSERT INTO `buku` (`id`, `judul_buku`, `penulis`, `tahun_terbit`, `id_kategori`) VALUES
(1, 'Clean Code', 'Robert C. Martin', 2008, 1),
(2, 'Bumi Manusia', 'Pramoedya Ananta Toer', 1980, 2),
(3, 'Cosmos', 'Carl Sagan', 1980, 3),
(4, 'Design Patterns', 'Erich Gamma et al.', 1994, 1),
(5, 'Sapiens: Riwayat Singkat Umat Manusia', 'Yuval Noah Harari', 2011, 4);

INSERT INTO `anggota` (`id`, `nama_anggota`, `email`, `no_telepon`) VALUES
(1, 'Raka Pratama', 'raka.pratama@email.com', '081234567890'),
(2, 'Nadia Kusuma', 'nadia.kusuma@email.com', '082198765432'),
(3, 'Dimas Saputra', 'dimas.saputra@email.com', '085611223344');

INSERT INTO `peminjaman` (`id`, `id_anggota`, `id_buku`, `tanggal_pinjam`, `lama_hari`, `status`) VALUES
(1, 1, 1, '2026-12-01', 7, 'Dipinjam'),
(2, 2, 2, '2026-12-03', 5, 'Dikembalikan'),
(3, 3, 5, '2026-12-05', 14, 'Dipinjam'),
(4, 1, 3, '2026-12-07', 7, 'Dipinjam');
