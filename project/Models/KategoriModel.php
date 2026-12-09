<?php

// model untuk operasi CRUD tabel kategori
class KategoriModel
{
    public function __construct(private PDO $db) {}

    // ambil semua data kategori
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, nama_kategori, rak_lokasi FROM kategori ORDER BY id ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ambil satu kategori berdasarkan id
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nama_kategori, rak_lokasi FROM kategori WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // tambah kategori baru
    public function create(string $namaKategori, string $rakLokasi): bool
    {
        $stmt = $this->db->prepare('INSERT INTO kategori (nama_kategori, rak_lokasi) VALUES (:nama_kategori, :rak_lokasi)');
        return $stmt->execute([
            ':nama_kategori' => $namaKategori,
            ':rak_lokasi' => $rakLokasi,
        ]);
    }

    // update data kategori
    public function update(int $id, string $namaKategori, string $rakLokasi): bool
    {
        $stmt = $this->db->prepare('UPDATE kategori SET nama_kategori = :nama_kategori, rak_lokasi = :rak_lokasi WHERE id = :id');
        return $stmt->execute([
            ':id' => $id,
            ':nama_kategori' => $namaKategori,
            ':rak_lokasi' => $rakLokasi,
        ]);
    }

    // hapus kategori by id
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM kategori WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
