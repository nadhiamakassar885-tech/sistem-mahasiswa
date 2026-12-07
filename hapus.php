<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $db->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $pesan = $stmt->affected_rows > 0 ? 'Data berhasil dihapus.' : 'Data tidak ditemukan.';
} else {
    $pesan = 'Permintaan tidak valid.';
}

header('Location: index.php?pesan=' . urlencode($pesan));
exit;
