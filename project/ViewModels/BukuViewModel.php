<?php

// viewmodel untuk halaman buku (butuh KategoriModel juga buat dropdown kategori)
class BukuViewModel
{
    public function __construct(
        private BukuModel $bukuModel,
        private KategoriModel $kategoriModel
    ) {}

    // render halaman daftar buku
    public function renderList(string $viewPath): string
    {
        $bukus = $this->bukuModel->getAll();
        $rowsHtml = '';

        foreach ($bukus as $item) {
            $id = (int) $item['id'];
            $judul = $this->escape((string) $item['judul_buku']);
            $penulis = $this->escape((string) $item['penulis']);
            $tahun = (int) $item['tahun_terbit'];
            $kategori = $this->escape((string) $item['nama_kategori']);
            $rak = $this->escape((string) $item['rak_lokasi']);

            $rowsHtml .= "<tr>
                <td><strong>{$judul}</strong></td>
                <td>{$penulis}</td>
                <td>{$tahun}</td>
                <td>{$kategori} <span class=\"badge badge-rak\">{$rak}</span></td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=buku&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=buku&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus buku ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Koleksi Buku';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{buku_rows}}' => $rowsHtml ?: '<tr><td colspan="5" class="empty-state">Belum ada data buku.</td></tr>',
        ]);
    }

    // render form tambah atau edit buku
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $buku = $id !== null ? $this->bukuModel->getById($id) : null;
        $isEdit = $buku !== null;

        // siapkan pilihan dropdown kategori, tandai selected kalau lagi edit
        $selectedKategoriId = $isEdit ? (int) $buku['id_kategori'] : null;
        $kategoriOptions = '';

        foreach ($this->kategoriModel->getAll() as $kategori) {
            $kategoriId = (int) $kategori['id'];
            $selected = $kategoriId === $selectedKategoriId ? ' selected' : '';
            $label = $this->escape((string) $kategori['nama_kategori']) . ' (' . $this->escape((string) $kategori['rak_lokasi']) . ')';
            $kategoriOptions .= "<option value=\"{$kategoriId}\"{$selected}>{$label}</option>";
        }

        $formTitle = $isEdit ? 'Edit Buku' : 'Tambah Buku';
        $formAction = $isEdit
            ? 'index.php?entity=buku&action=update&id=' . (int) $buku['id']
            : 'index.php?entity=buku&action=save';
        $judulBuku = $isEdit ? $this->escape((string) $buku['judul_buku']) : '';
        $penulis = $isEdit ? $this->escape((string) $buku['penulis']) : '';
        $tahunTerbit = $isEdit ? $this->escape((string) $buku['tahun_terbit']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{judul_buku}}' => $judulBuku,
            '{{penulis}}' => $penulis,
            '{{tahun_terbit}}' => $tahunTerbit,
            '{{kategori_options}}' => $kategoriOptions,
        ]);
    }

    // teruskan aksi CRUD ke BukuModel
    public function addBuku(string $judulBuku, string $penulis, int $tahunTerbit, int $idKategori): bool
    {
        return $this->bukuModel->create($judulBuku, $penulis, $tahunTerbit, $idKategori);
    }

    public function updateBuku(int $id, string $judulBuku, string $penulis, int $tahunTerbit, int $idKategori): bool
    {
        return $this->bukuModel->update($id, $judulBuku, $penulis, $tahunTerbit, $idKategori);
    }

    public function deleteBuku(int $id): bool
    {
        return $this->bukuModel->delete($id);
    }

    // replace placeholder di view html lalu bungkus ke layout utama
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        $layoutPath = dirname($viewPath) . '/layout.html';

        return str_replace(
            ['{{page_title}}', '{{content}}', '{{active_kategori}}', '{{active_buku}}', '{{active_anggota}}', '{{active_peminjaman}}'],
            [$this->escape($pageTitle), $content, '', 'active', '', ''],
            (string) file_get_contents($layoutPath)
        );
    }

    // sanitasi output html
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
