<?php
require 'koneksi.php';

$cari = trim($_GET['cari'] ?? '');

if ($cari !== '') {
    $like = '%' . $cari . '%';
    $stmt = $db->prepare("SELECT * FROM mahasiswa WHERE nim LIKE ? OR nama LIKE ? OR jurusan LIKE ? ORDER BY id DESC");
    $stmt->bind_param('sss', $like, $like, $like);
} else {
    $stmt = $db->prepare("SELECT * FROM mahasiswa ORDER BY id DESC");
}
$stmt->execute();
$hasil = $stmt->get_result();
$pesan = $_GET['pesan'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Mahasiswa</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <h1>Data Mahasiswa</h1>

    <?php if ($pesan): ?>
        <div class="alert"><?= e($pesan) ?></div>
    <?php endif; ?>

    <div class="bar">
        <form method="get">
            <input type="text" name="cari" placeholder="Cari NIM / nama / jurusan" value="<?= e($cari) ?>">
            <button class="btn" type="submit">Cari</button>
            <?php if ($cari !== ''): ?><a class="btn gray" href="index.php">Reset</a><?php endif; ?>
        </form>
        <a class="btn green" href="tambah.php">+ Tambah Data</a>
    </div>

    <div style="overflow-x:auto">
    <table>
        <thead>
            <tr><th>No</th><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Email</th><th>Angkatan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
        <?php $no = 1; while ($r = $hasil->fetch_assoc()): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= e($r['nim']) ?></td>
                <td><?= e($r['nama']) ?></td>
                <td><?= e($r['jurusan']) ?></td>
                <td><?= e($r['email']) ?></td>
                <td><?= e($r['angkatan']) ?></td>
                <td>
                    <a class="btn small" href="edit.php?id=<?= (int)$r['id'] ?>">Ubah</a>
                    <form method="post" action="hapus.php" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
                        <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                        <button class="btn small red" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        <?php if ($no === 1): ?>
            <tr><td colspan="7" class="empty">Data tidak ditemukan.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</body>
</html>
