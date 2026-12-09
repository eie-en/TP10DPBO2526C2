<?php

// load konfigurasi db, model, dan viewmodel
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/Models/KategoriModel.php';
require_once __DIR__ . '/Models/BukuModel.php';
require_once __DIR__ . '/Models/AnggotaModel.php';
require_once __DIR__ . '/Models/PeminjamanModel.php';
require_once __DIR__ . '/ViewModels/KategoriViewModel.php';
require_once __DIR__ . '/ViewModels/BukuViewModel.php';
require_once __DIR__ . '/ViewModels/AnggotaViewModel.php';
require_once __DIR__ . '/ViewModels/PeminjamanViewModel.php';

// ambil entity & action dari url, defaultnya langsung ke daftar buku
$entity = $_GET['entity'] ?? 'buku';
$action = $_GET['action'] ?? 'list';

// routing untuk entitas kategori
if ($entity === 'kategori') {
    $model = new KategoriModel($pdo);
    $vm = new KategoriViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/kategori_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/kategori_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/kategori_form.html', $id);
            break;
        case 'save':
            $namaKategori = trim((string) ($_POST['nama_kategori'] ?? ''));
            $rakLokasi = trim((string) ($_POST['rak_lokasi'] ?? ''));
            $vm->addKategori($namaKategori, $rakLokasi);
            // redirect balik ke list setelah simpan
            header('Location: index.php?entity=kategori&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $namaKategori = trim((string) ($_POST['nama_kategori'] ?? ''));
            $rakLokasi = trim((string) ($_POST['rak_lokasi'] ?? ''));
            $vm->updateKategori($id, $namaKategori, $rakLokasi);
            header('Location: index.php?entity=kategori&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteKategori($id);
            header('Location: index.php?entity=kategori&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }

// routing untuk entitas buku
} elseif ($entity === 'buku') {
    $bukuModel = new BukuModel($pdo);
    $kategoriModel = new KategoriModel($pdo);
    $vm = new BukuViewModel($bukuModel, $kategoriModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/buku_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/buku_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/buku_form.html', $id);
            break;
        case 'save':
            $judulBuku = trim((string) ($_POST['judul_buku'] ?? ''));
            $penulis = trim((string) ($_POST['penulis'] ?? ''));
            $tahunTerbit = (int) ($_POST['tahun_terbit'] ?? 0);
            $idKategori = (int) ($_POST['id_kategori'] ?? 0);
            $vm->addBuku($judulBuku, $penulis, $tahunTerbit, $idKategori);
            header('Location: index.php?entity=buku&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $judulBuku = trim((string) ($_POST['judul_buku'] ?? ''));
            $penulis = trim((string) ($_POST['penulis'] ?? ''));
            $tahunTerbit = (int) ($_POST['tahun_terbit'] ?? 0);
            $idKategori = (int) ($_POST['id_kategori'] ?? 0);
            $vm->updateBuku($id, $judulBuku, $penulis, $tahunTerbit, $idKategori);
            header('Location: index.php?entity=buku&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteBuku($id);
            header('Location: index.php?entity=buku&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }

// routing untuk entitas anggota
} elseif ($entity === 'anggota') {
    $model = new AnggotaModel($pdo);
    $vm = new AnggotaViewModel($model);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/anggota_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/anggota_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/anggota_form.html', $id);
            break;
        case 'save':
            $namaAnggota = trim((string) ($_POST['nama_anggota'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $noTelepon = trim((string) ($_POST['no_telepon'] ?? ''));
            $vm->addAnggota($namaAnggota, $email, $noTelepon);
            header('Location: index.php?entity=anggota&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $namaAnggota = trim((string) ($_POST['nama_anggota'] ?? ''));
            $email = trim((string) ($_POST['email'] ?? ''));
            $noTelepon = trim((string) ($_POST['no_telepon'] ?? ''));
            $vm->updateAnggota($id, $namaAnggota, $email, $noTelepon);
            header('Location: index.php?entity=anggota&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deleteAnggota($id);
            header('Location: index.php?entity=anggota&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }

// routing untuk entitas peminjaman
} elseif ($entity === 'peminjaman') {
    $peminjamanModel = new PeminjamanModel($pdo);
    $anggotaModel = new AnggotaModel($pdo);
    $bukuModel = new BukuModel($pdo);
    $vm = new PeminjamanViewModel($peminjamanModel, $anggotaModel, $bukuModel);

    switch ($action) {
        case 'list':
            echo $vm->renderList(__DIR__ . '/Views/peminjaman_list.html');
            break;
        case 'add':
            echo $vm->renderForm(__DIR__ . '/Views/peminjaman_form.html');
            break;
        case 'edit':
            $id = (int) ($_GET['id'] ?? 0);
            echo $vm->renderForm(__DIR__ . '/Views/peminjaman_form.html', $id);
            break;
        case 'save':
            $idAnggota = (int) ($_POST['id_anggota'] ?? 0);
            $idBuku = (int) ($_POST['id_buku'] ?? 0);
            $tanggalPinjam = trim((string) ($_POST['tanggal_pinjam'] ?? ''));
            $lamaHari = (int) ($_POST['lama_hari'] ?? 1);
            $status = trim((string) ($_POST['status'] ?? 'Dipinjam'));
            $vm->addPeminjaman($idAnggota, $idBuku, $tanggalPinjam, $lamaHari, $status);
            header('Location: index.php?entity=peminjaman&action=list');
            exit;
        case 'update':
            $id = (int) ($_GET['id'] ?? 0);
            $idAnggota = (int) ($_POST['id_anggota'] ?? 0);
            $idBuku = (int) ($_POST['id_buku'] ?? 0);
            $tanggalPinjam = trim((string) ($_POST['tanggal_pinjam'] ?? ''));
            $lamaHari = (int) ($_POST['lama_hari'] ?? 1);
            $status = trim((string) ($_POST['status'] ?? 'Dipinjam'));
            $vm->updatePeminjaman($id, $idAnggota, $idBuku, $tanggalPinjam, $lamaHari, $status);
            header('Location: index.php?entity=peminjaman&action=list');
            exit;
        case 'delete':
            $id = (int) ($_GET['id'] ?? 0);
            $vm->deletePeminjaman($id);
            header('Location: index.php?entity=peminjaman&action=list');
            exit;
        default:
            echo 'Invalid action.';
            break;
    }
} else {
    echo 'Invalid entity.';
}
