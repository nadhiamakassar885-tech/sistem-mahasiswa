<?php
require 'koneksi.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

$stmt = $db->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$d = $stmt->get_result()->fetch_assoc();

if (!$d) {
    header('Location: index.php?pesan=' . urlencode('Data tidak ditemukan.'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['nim', 'nama', 'jurusan', 'email', 'angkatan', 'alamat'] as $k) {
        $d[$k] = trim($_POST[$k] ?? '');
    }

    if ($d['nim'] === '' || $d['nama'] === '' || $d['jurusan'] === '') {
        $error = 'NIM, Nama, dan Jurusan wajib diisi.';
    } elseif ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        $cek = $db->prepare("SELECT id FROM mahasiswa WHERE nim = ? AND id <> ?");
        $cek->bind_param('si', $d['nim'], $id);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $error = 'NIM sudah dipakai mahasiswa lain.';
        } else {
            $angkatan = (int)$d['angkatan'];
            $up = $db->prepare("UPDATE mahasiswa SET nim=?, nama=?, jurusan=?, email=?, angkatan=?, alamat=? WHERE id=?");
            $up->bind_param('ssssisi', $d['nim'], $d['nama'], $d['jurusan'], $d['email'], $angkatan, $d['alamat'], $id);
            $up->execute();
            header('Location: index.php?pesan=' . urlencode('Data berhasil diubah.'));
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ubah Mahasiswa</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <h1>Ubah Data Mahasiswa</h1>
    <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
        <input type="hidden" name="id" value="<?= (int)$id ?>">
        <label>NIM</label>
        <input type="text" name="nim" value="<?= e($d['nim']) ?>" required>
        <label>Nama</label>
        <input type="text" name="nama" value="<?= e($d['nama']) ?>" required>
        <label>Jurusan</label>
        <input type="text" name="jurusan" value="<?= e($d['jurusan']) ?>" required>
        <label>Email</label>
        <input type="email" name="email" value="<?= e($d['email']) ?>">
        <label>Angkatan</label>
        <input type="text" name="angkatan" value="<?= e($d['angkatan']) ?>">
        <label>Alamat</label>
        <textarea name="alamat" rows="3"><?= e($d['alamat']) ?></textarea>
        <p>
            <button class="btn" type="submit">Perbarui</button>
            <a class="btn gray" href="index.php">Batal</a>
        </p>
    </form>
</div>
</body>
</html>
