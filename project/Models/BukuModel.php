<?php

// model untuk operasi CRUD tabel buku
class BukuModel
{
    public function __construct(private PDO $db) {}

    // ambil semua buku sekalian join ke kategori biar nama kategori & raknya kebawa
    public function getAll(): array
    {
        $query = 'SELECT b.id, b.judul_buku, b.penulis, b.tahun_terbit, b.id_kategori,
                         k.nama_kategori, k.rak_lokasi
                  FROM buku b
                  JOIN kategori k ON b.id_kategori = k.id
                  ORDER BY b.id ASC';
        $stmt = $this->db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ambil satu data buku buat keperluan edit
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, judul_buku, penulis, tahun_terbit, id_kategori FROM buku WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // simpan buku baru
    public function create(string $judulBuku, string $penulis, int $tahunTerbit, int $idKategori): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO buku (judul_buku, penulis, tahun_terbit, id_kategori)
             VALUES (:judul_buku, :penulis, :tahun_terbit, :id_kategori)'
        );
        return $stmt->execute([
            ':judul_buku' => $judulBuku,
            ':penulis' => $penulis,
            ':tahun_terbit' => $tahunTerbit,
            ':id_kategori' => $idKategori,
        ]);
    }

    // update data buku
    public function update(int $id, string $judulBuku, string $penulis, int $tahunTerbit, int $idKategori): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE buku
             SET judul_buku = :judul_buku, penulis = :penulis, tahun_terbit = :tahun_terbit, id_kategori = :id_kategori
             WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':judul_buku' => $judulBuku,
            ':penulis' => $penulis,
            ':tahun_terbit' => $tahunTerbit,
            ':id_kategori' => $idKategori,
        ]);
    }

    // hapus buku
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM buku WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
