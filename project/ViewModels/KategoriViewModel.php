<?php

// viewmodel penghubung KategoriModel sama template html kategori
class KategoriViewModel
{
    public function __construct(private KategoriModel $model) {}

    // render halaman list kategori
    public function renderList(string $viewPath): string
    {
        $kategoris = $this->model->getAll();
        $rowsHtml = '';

        // susun tiap baris tabel dari data database
        foreach ($kategoris as $item) {
            $id = (int) $item['id'];
            $nama = $this->escape((string) $item['nama_kategori']);
            $rak = $this->escape((string) $item['rak_lokasi']);

            $rowsHtml .= "<tr>
                <td><strong>{$nama}</strong></td>
                <td><span class=\"badge badge-rak\">{$rak}</span></td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=kategori&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=kategori&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus kategori ini? Semua buku di kategori ini juga akan terhapus.');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Kategori Buku';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{kategori_rows}}' => $rowsHtml ?: '<tr><td colspan="3" class="empty-state">Belum ada data kategori.</td></tr>',
        ]);
    }

    // render form tambah atau edit kategori
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        // kalau id ada berarti mode edit, kalau null berarti tambah baru
        $kategori = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $kategori !== null;

        $formTitle = $isEdit ? 'Edit Kategori' : 'Tambah Kategori';
        $formAction = $isEdit
            ? 'index.php?entity=kategori&action=update&id=' . (int) $kategori['id']
            : 'index.php?entity=kategori&action=save';
        $namaKategori = $isEdit ? $this->escape((string) $kategori['nama_kategori']) : '';
        $rakLokasi = $isEdit ? $this->escape((string) $kategori['rak_lokasi']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_kategori}}' => $namaKategori,
            '{{rak_lokasi}}' => $rakLokasi,
        ]);
    }

    // teruskan aksi CRUD ke model
    public function addKategori(string $namaKategori, string $rakLokasi): bool
    {
        return $this->model->create($namaKategori, $rakLokasi);
    }

    public function updateKategori(int $id, string $namaKategori, string $rakLokasi): bool
    {
        return $this->model->update($id, $namaKategori, $rakLokasi);
    }

    public function deleteKategori(int $id): bool
    {
        return $this->model->delete($id);
    }

    // data binding ke file html murni lalu dibungkus layout.html
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        $layoutPath = dirname($viewPath) . '/layout.html';

        return str_replace(
            ['{{page_title}}', '{{content}}', '{{active_kategori}}', '{{active_buku}}', '{{active_anggota}}', '{{active_peminjaman}}'],
            [$this->escape($pageTitle), $content, 'active', '', '', ''],
            (string) file_get_contents($layoutPath)
        );
    }

    // sanitasi string biar aman dari XSS
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
