<?php

// model untuk operasi CRUD tabel anggota
class AnggotaModel
{
    public function __construct(private PDO $db) {}

    // ambil semua data anggota
    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT id, nama_anggota, email, no_telepon FROM anggota ORDER BY id ASC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ambil satu data anggota by id
    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nama_anggota, email, no_telepon FROM anggota WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row !== false ? $row : null;
    }

    // tambah anggota baru
    public function create(string $namaAnggota, string $email, string $noTelepon): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO anggota (nama_anggota, email, no_telepon) VALUES (:nama_anggota, :email, :no_telepon)'
        );
        return $stmt->execute([
            ':nama_anggota' => $namaAnggota,
            ':email' => $email,
            ':no_telepon' => $noTelepon,
        ]);
    }

    // update data anggota
    public function update(int $id, string $namaAnggota, string $email, string $noTelepon): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE anggota SET nama_anggota = :nama_anggota, email = :email, no_telepon = :no_telepon WHERE id = :id'
        );
        return $stmt->execute([
            ':id' => $id,
            ':nama_anggota' => $namaAnggota,
            ':email' => $email,
            ':no_telepon' => $noTelepon,
        ]);
    }

    // hapus anggota
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM anggota WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
