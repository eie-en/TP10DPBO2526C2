<?php

// model untuk operasi CRUD tabel peminjaman
class PeminjamanModel
{
    public function __construct(private PDO $db) {}

    // ambil semua transaksi peminjaman + join anggota dan buku
    public function getAll(): array
    {
        $query = 'SELECT p.id, p.id_anggota, p.id_buku, p.tanggal_pinjam, p.lama_hari, p.status,
                         a.nama_anggota, b.judul_buku, b.penulis
                  FROM peminjaman p
                  JOIN anggota a ON p.id_anggota = a.id
                  JOIN buku b ON p.id_buku = b.id
                  ORDER BY p.id ASC';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ambil satu transaksi peminjaman by id
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, id_anggota, id_buku, tanggal_pinjam, lama_hari, status FROM peminjaman WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // simpan data peminjaman baru
    public function create(int $idAnggota, int $idBuku, string $tanggalPinjam, int $lamaHari, string $status): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, lama_hari, status)
             VALUES (:id_anggota, :id_buku, :tanggal_pinjam, :lama_hari, :status)'
        );
        return $stmt->execute([
            ':id_anggota' => $idAnggota,
            ':id_buku' => $idBuku,
            ':tanggal_pinjam' => $tanggalPinjam,
            ':lama_hari' => $lamaHari,
            ':status' => $status,
        ]);
    }

    // update transaksi peminjaman
    public function update(int $id, int $idAnggota, int $idBuku, string $tanggalPinjam, int $lamaHari, string $status): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE peminjaman
             SET id_anggota = :id_anggota, id_buku = :id_buku, tanggal_pinjam = :tanggal_pinjam,
                 lama_hari = :lama_hari, status = :status
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':id_anggota' => $idAnggota,
            ':id_buku' => $idBuku,
            ':tanggal_pinjam' => $tanggalPinjam,
            ':lama_hari' => $lamaHari,
            ':status' => $status,
        ]);
    }

    // hapus transaksi peminjaman
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM peminjaman WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
