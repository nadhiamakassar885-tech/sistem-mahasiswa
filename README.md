# Sistem Data Mahasiswa (PHP + MySQL)

Fitur: tambah, ubah, hapus, dan cari data mahasiswa.

## 1. Jalankan di localhost (Laragon)

1. Ekstrak folder `sistem-mahasiswa` ke `C:\laragon\www\`.
2. Jalankan Laragon, klik **Start All**.
3. Buat database dan tabel:
   - Klik **Database** di Laragon (HeidiSQL) atau buka `http://localhost/phpmyadmin`.
   - Import file `database.sql`.
4. Buka `http://localhost/sistem-mahasiswa` (atau `http://sistem-mahasiswa.test`).

Pengaturan default di `koneksi.php`: host `localhost`, user `root`, password kosong, database `db_mahasiswa`.

## 2. Pindah ke layanan PaaS (AWS / Azure / Google Cloud)

Kode membaca konfigurasi dari environment variable, jadi tidak perlu mengubah kode:

| Variable  | Isi                                  |
|-----------|--------------------------------------|
| DB_HOST   | alamat server MySQL di cloud         |
| DB_USER   | username database                    |
| DB_PASS   | password database                    |
| DB_NAME   | nama database (default db_mahasiswa) |
| DB_PORT   | port (default 3306)                  |

Langkah umum:
1. Buat database MySQL terkelola:
   - AWS: **RDS for MySQL**
   - Azure: **Azure Database for MySQL Flexible Server**
   - Google Cloud: **Cloud SQL for MySQL**
2. Import `database.sql` ke database tersebut (lewat MySQL Workbench / HeidiSQL / klien mysql).
3. Deploy aplikasi PHP ke PaaS:
   - AWS: **Elastic Beanstalk** (platform PHP) - upload zip.
   - Azure: **App Service** (runtime PHP) - deploy zip / Git.
   - Google Cloud: **App Engine** (runtime PHP) - butuh `app.yaml` dengan `runtime: php83`.
4. Isi environment variable di atas pada pengaturan aplikasi PaaS.
5. Pastikan firewall/security group database mengizinkan koneksi dari aplikasi.

## Struktur file

- `index.php` - daftar + pencarian
- `tambah.php` - tambah data
- `edit.php` - ubah data
- `hapus.php` - hapus data
- `koneksi.php` - koneksi database
- `style.css` - tampilan
- `database.sql` - skema dan data contoh
