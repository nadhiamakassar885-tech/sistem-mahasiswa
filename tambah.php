<?php
require 'koneksi.php';

$error = '';
$d = ['nim' => '', 'nama' => '', 'jurusan' => '', 'email' => '', 'angkatan' => date('Y'), 'alamat' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($d as $k => $_) {
        $d[$k] = trim($_POST[$k] ?? '');
    }

    if ($d['nim'] === '' || $d['nama'] === '' || $d['jurusan'] === '') {
        $error = 'NIM, Nama, dan Jurusan wajib diisi.';
    } elseif ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Format email tidak valid.';
    } else {
        $cek = $db->prepare("SELECT id FROM mahasiswa WHERE nim = ?");
        $cek->bind_param('s', $d['nim']);
        $cek->execute();
        if ($cek->get_result()->num_rows > 0) {
            $error = 'NIM sudah terdaftar.';
        } else {
            $angkatan = (int)$d['angkatan'];
            $stmt = $db->prepare("INSERT INTO mahasiswa (nim, nama, jurusan, email, angkatan, alamat) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param('ssssis', $d['nim'], $d['nama'], $d['jurusan'], $d['email'], $angkatan, $d['alamat']);
            $stmt->execute();
            header('Location: index.php?pesan=' . urlencode('Data berhasil ditambahkan.'));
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
<title>Tambah Mahasiswa</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrap">
    <h1>Tambah Data Mahasiswa</h1>
    <?php if ($error): ?><div class="alert err"><?= e($error) ?></div><?php endif; ?>
    <form method="post">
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
            <button class="btn green" type="submit">Simpan</button>
            <a class="btn gray" href="index.php">Batal</a>
        </p>
    </form>
</div>
</body>
</html>
