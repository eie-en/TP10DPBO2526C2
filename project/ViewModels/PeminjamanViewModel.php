<?php

// viewmodel untuk transaksi peminjaman (butuh AnggotaModel & BukuModel buat pilihan dropdown)
class PeminjamanViewModel
{
    public function __construct(
        private PeminjamanModel $peminjamanModel,
        private AnggotaModel $anggotaModel,
        private BukuModel $bukuModel
    ) {}

    // render halaman list peminjaman
    public function renderList(string $viewPath): string
    {
        $peminjamans = $this->peminjamanModel->getAll();
        $rowsHtml = '';

        foreach ($peminjamans as $item) {
            $id = (int) $item['id'];
            $anggota = $this->escape((string) $item['nama_anggota']);
            $buku = $this->escape((string) $item['judul_buku']);
            $tanggalPinjam = $this->escape((string) $item['tanggal_pinjam']);
            $lamaHari = (int) $item['lama_hari'];
            $statusRaw = (string) $item['status'];
            $status = $this->escape($statusRaw);

            // beda warna badge sesuai status peminjaman
            $badgeClass = $statusRaw === 'Dikembalikan' ? 'badge-returned' : 'badge-borrowed';

            $rowsHtml .= "<tr>
                <td><strong>{$anggota}</strong></td>
                <td>{$buku}</td>
                <td>{$tanggalPinjam}</td>
                <td>{$lamaHari} hari</td>
                <td><span class=\"badge {$badgeClass}\">{$status}</span></td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=peminjaman&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=peminjaman&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus data peminjaman ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Peminjaman Buku';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{peminjaman_rows}}' => $rowsHtml ?: '<tr><td colspan="6" class="empty-state">Belum ada data peminjaman.</td></tr>',
        ]);
    }

    // render form tambah atau edit peminjaman
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $peminjaman = $id !== null ? $this->peminjamanModel->getById($id) : null;
        $isEdit = $peminjaman !== null;

        $selectedAnggotaId = $isEdit ? (int) $peminjaman['id_anggota'] : null;
        $selectedBukuId = $isEdit ? (int) $peminjaman['id_buku'] : null;
        $selectedStatus = $isEdit ? (string) $peminjaman['status'] : 'Dipinjam';

        // susun dropdown anggota
        $anggotaOptions = '';
        foreach ($this->anggotaModel->getAll() as $anggota) {
            $anggotaId = (int) $anggota['id'];
            $selected = $anggotaId === $selectedAnggotaId ? ' selected' : '';
            $label = $this->escape((string) $anggota['nama_anggota']);
            $anggotaOptions .= "<option value=\"{$anggotaId}\"{$selected}>{$label}</option>";
        }

        // susun dropdown buku
        $bukuOptions = '';
        foreach ($this->bukuModel->getAll() as $buku) {
            $bukuId = (int) $buku['id'];
            $selected = $bukuId === $selectedBukuId ? ' selected' : '';
            $label = $this->escape((string) $buku['judul_buku']) . ' — ' . $this->escape((string) $buku['penulis']);
            $bukuOptions .= "<option value=\"{$bukuId}\"{$selected}>{$label}</option>";
        }

        // susun dropdown status
        $statusList = ['Dipinjam', 'Dikembalikan'];
        $statusOptions = '';
        foreach ($statusList as $st) {
            $selected = $st === $selectedStatus ? ' selected' : '';
            $escapedSt = $this->escape($st);
            $statusOptions .= "<option value=\"{$escapedSt}\"{$selected}>{$escapedSt}</option>";
        }

        $formTitle = $isEdit ? 'Edit Peminjaman' : 'Tambah Peminjaman';
        $formAction = $isEdit
            ? 'index.php?entity=peminjaman&action=update&id=' . (int) $peminjaman['id']
            : 'index.php?entity=peminjaman&action=save';

        // kalau tambah baru, tanggal default hari ini dan lama pinjam 7 hari
        $tanggalPinjam = $isEdit ? $this->escape((string) $peminjaman['tanggal_pinjam']) : date('Y-m-d');
        $lamaHari = $isEdit ? $this->escape((string) $peminjaman['lama_hari']) : '7';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{anggota_options}}' => $anggotaOptions,
            '{{buku_options}}' => $bukuOptions,
            '{{tanggal_pinjam}}' => $tanggalPinjam,
            '{{lama_hari}}' => $lamaHari,
            '{{status_options}}' => $statusOptions,
        ]);
    }

    // teruskan aksi CRUD ke PeminjamanModel
    public function addPeminjaman(int $idAnggota, int $idBuku, string $tanggalPinjam, int $lamaHari, string $status): bool
    {
        return $this->peminjamanModel->create($idAnggota, $idBuku, $tanggalPinjam, $lamaHari, $status);
    }

    public function updatePeminjaman(int $id, int $idAnggota, int $idBuku, string $tanggalPinjam, int $lamaHari, string $status): bool
    {
        return $this->peminjamanModel->update($id, $idAnggota, $idBuku, $tanggalPinjam, $lamaHari, $status);
    }

    public function deletePeminjaman(int $id): bool
    {
        return $this->peminjamanModel->delete($id);
    }

    // data binding ke file html lalu bungkus ke layout utama
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        $layoutPath = dirname($viewPath) . '/layout.html';

        return str_replace(
            ['{{page_title}}', '{{content}}', '{{active_kategori}}', '{{active_buku}}', '{{active_anggota}}', '{{active_peminjaman}}'],
            [$this->escape($pageTitle), $content, '', '', '', 'active'],
            (string) file_get_contents($layoutPath)
        );
    }

    // sanitasi output biar aman dari XSS
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
