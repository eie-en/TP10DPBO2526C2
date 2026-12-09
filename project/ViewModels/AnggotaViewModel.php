<?php

// viewmodel untuk halaman anggota
class AnggotaViewModel
{
    public function __construct(private AnggotaModel $model) {}

    // render halaman list anggota
    public function renderList(string $viewPath): string
    {
        $anggotas = $this->model->getAll();
        $rowsHtml = '';

        foreach ($anggotas as $item) {
            $id = (int) $item['id'];
            $nama = $this->escape((string) $item['nama_anggota']);
            $email = $this->escape((string) $item['email']);
            $telepon = $this->escape((string) $item['no_telepon']);

            $rowsHtml .= "<tr>
                <td><strong>{$nama}</strong></td>
                <td>{$email}</td>
                <td>{$telepon}</td>
                <td>
                    <a class=\"action-link action-edit\" href=\"index.php?entity=anggota&action=edit&id={$id}\">Edit</a>
                    <a class=\"action-link action-delete\" href=\"index.php?entity=anggota&action=delete&id={$id}\" onclick=\"return confirm('Yakin ingin menghapus anggota ini?');\">Hapus</a>
                </td>
            </tr>";
        }

        $pageTitle = 'Daftar Anggota Perpustakaan';

        return $this->renderView($viewPath, $pageTitle, [
            '{{page_title}}' => $this->escape($pageTitle),
            '{{anggota_rows}}' => $rowsHtml ?: '<tr><td colspan="4" class="empty-state">Belum ada data anggota.</td></tr>',
        ]);
    }

    // render form tambah atau edit anggota
    public function renderForm(string $viewPath, ?int $id = null): string
    {
        $anggota = $id !== null ? $this->model->getById($id) : null;
        $isEdit = $anggota !== null;

        $formTitle = $isEdit ? 'Edit Anggota' : 'Tambah Anggota';
        $formAction = $isEdit
            ? 'index.php?entity=anggota&action=update&id=' . (int) $anggota['id']
            : 'index.php?entity=anggota&action=save';
        $namaAnggota = $isEdit ? $this->escape((string) $anggota['nama_anggota']) : '';
        $email = $isEdit ? $this->escape((string) $anggota['email']) : '';
        $noTelepon = $isEdit ? $this->escape((string) $anggota['no_telepon']) : '';

        return $this->renderView($viewPath, $formTitle, [
            '{{form_title}}' => $this->escape($formTitle),
            '{{form_action}}' => $this->escape($formAction),
            '{{nama_anggota}}' => $namaAnggota,
            '{{email}}' => $email,
            '{{no_telepon}}' => $noTelepon,
        ]);
    }

    // teruskan aksi CRUD ke model
    public function addAnggota(string $namaAnggota, string $email, string $noTelepon): bool
    {
        return $this->model->create($namaAnggota, $email, $noTelepon);
    }

    public function updateAnggota(int $id, string $namaAnggota, string $email, string $noTelepon): bool
    {
        return $this->model->update($id, $namaAnggota, $email, $noTelepon);
    }

    public function deleteAnggota(int $id): bool
    {
        return $this->model->delete($id);
    }

    // data binding template html ke layout.html
    private function renderView(string $viewPath, string $pageTitle, array $bindings): string
    {
        $content = str_replace(array_keys($bindings), array_values($bindings), (string) file_get_contents($viewPath));
        $layoutPath = dirname($viewPath) . '/layout.html';

        return str_replace(
            ['{{page_title}}', '{{content}}', '{{active_kategori}}', '{{active_buku}}', '{{active_anggota}}', '{{active_peminjaman}}'],
            [$this->escape($pageTitle), $content, '', '', 'active', ''],
            (string) file_get_contents($layoutPath)
        );
    }

    // sanitasi string biar aman
    private function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
