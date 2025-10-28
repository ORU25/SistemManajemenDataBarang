<?php
require_once 'config.php';
require_once 'functions.php';

// Cek apakah request adalah POST
if (!is_post()) {
    set_flash('message', 'Metode request tidak valid', 'error');
    redirect('index.php');
}

// Ambil ID dari POST
$id = post('id');

// Validasi ID
if (empty($id) || !is_numeric($id)) {
    set_flash('message', 'ID barang tidak valid', 'error');
    redirect('index.php');
}

// Koneksi database
$pdo = getConnection();

// Cek apakah barang ada
$check_query = "SELECT id, nama_barang FROM barang WHERE id = :id";
$stmt = $pdo->prepare($check_query);
$stmt->execute([':id' => $id]);
$barang = $stmt->fetch();

if (!$barang) {
    set_flash('message', 'Data barang tidak ditemukan', 'error');
    redirect('index.php');
}

// Hapus data
$delete_query = "DELETE FROM barang WHERE id = :id";
$stmt = $pdo->prepare($delete_query);

try {
    $stmt->execute([':id' => $id]);
    
    if ($stmt->rowCount() > 0) {
        set_flash('message', 'Barang "' . $barang['nama_barang'] . '" berhasil dihapus', 'success');
    } else {
        set_flash('message', 'Tidak ada data yang dihapus', 'error');
    }
} catch (PDOException $e) {
    set_flash('message', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.', 'error');
}

redirect('index.php');
?>
