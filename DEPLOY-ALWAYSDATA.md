# Deploy ke alwaysdata (gratis)

Panduan deploy website Desa Marga Mulya ke **alwaysdata paket Free**
(0 €/bulan, disk 1 GB, RAM 256 MB, PHP 8.4–8.6, MariaDB/MySQL, SSH tersedia).

Di semua perintah di bawah, ganti **`AKUN`** dengan nama akun alwaysdata kalian
(contoh: `margamulya`). Nama akun ini juga jadi alamat website:
`https://AKUN.alwaysdata.net`.

---

## 1. Siapkan akun di panel admin (https://admin.alwaysdata.com)

1. **Daftar** paket **Free** di https://www.alwaysdata.com/en/offers/.
2. **Pilih versi PHP** → menu **Environment > PHP** → pilih **8.4** (atau 8.5).
   Proyek ini butuh PHP **8.4 ke atas**.
3. **Aktifkan login SSH dengan password** → menu **Remote access > SSH/SFTP** →
   edit user `AKUN` → centang izin login dengan password → simpan.
4. **Buat database** → menu **Databases > MySQL** → buat database
   (contoh `AKUN_desa`) dan user dengan hak **GRANT ALL PRIVILEGES**.
   Catat nama database, user, dan password-nya.
   Host database: `mysql-AKUN.alwaysdata.net`, port `3306`.

---

## 2. Ambil kode lewat SSH

Buka PowerShell / terminal di laptop:

```bash
ssh AKUN@ssh-AKUN.alwaysdata.net
```

Lalu di server:

```bash
php -v        # pastikan 8.4 atau lebih baru

git clone -b update-kode https://github.com/FGPF0307/LombaEcoquest_EmpatTrio.git lomba-ecoquest
cd lomba-ecoquest

# RAM paket Free hanya 256 MB → naikkan batas memori Composer
COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader
```

> Kalau perintah `composer` tidak ditemukan:
> `curl -sS https://getcomposer.org/installer | php` lalu pakai `php composer.phar install --no-dev --optimize-autoloader`.

---

## 3. Buat file `.env` produksi

```bash
cp .env.example .env
nano .env
```

Ubah baris-baris berikut (sisanya biarkan):

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://AKUN.alwaysdata.net

LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=mysql-AKUN.alwaysdata.net
DB_PORT=3306
DB_DATABASE=AKUN_desa
DB_USERNAME=user_database_kalian
DB_PASSWORD=password_database_kalian
```

Simpan (Ctrl+O, Enter, Ctrl+X), lalu:

```bash
php artisan key:generate
```

> **`APP_DEBUG` wajib `false`** di server. Kalau `true`, pesan error bisa
> menampilkan password database ke pengunjung.

---

## 4. Isi database (pilih salah satu)

**A. Pakai data yang sudah kalian isi di laptop (disarankan)**
1. Buka **phpMyAdmin**: https://phpmyadmin.alwaysdata.com/ → login dengan user database.
2. Pilih database `AKUN_desa` → tab **Import** → pilih file
   `db_ecoquest_untuk_alwaysdata.sql` → **Import**.

   File ini hasil export database lokal (`db_ecoquest`) tanpa data sesi/login.
   Cara membuat ulang di laptop (XAMPP MySQL menyala):
   ```powershell
   C:\xampp\mysql\bin\mysqldump.exe -u root --single-transaction --default-character-set=utf8mb4 --no-tablespaces --result-file="db_ecoquest_untuk_alwaysdata.sql" db_ecoquest
   ```
3. Setelah import, jalankan di SSH (aman, hanya menambah tabel yang belum ada):
   ```bash
   php artisan migrate --force
   ```

**B. Mulai dari data contoh (seeder)**
```bash
php artisan migrate --seed --force
```

---

## 5. Upload foto & aktifkan link storage

Foto yang pernah di-upload lewat admin **tidak ikut di git**. Kirim lewat SFTP
(mis. FileZilla, host `ssh-AKUN.alwaysdata.net`, port `22`, user `AKUN`):

- dari laptop: `storage/app/public/` (isi foldernya: `aparat`, `proyek`, `potensi`, dst.)
- ke server: `/home/AKUN/lomba-ecoquest/storage/app/public/`

Lalu di SSH:

```bash
php artisan storage:link
```

---

## 6. Daftarkan website

Menu **Web > Sites > Add a site**:

- **Type**: PHP
- **Addresses**: `AKUN.alwaysdata.net`
- **Root directory**: `/lomba-ecoquest/public`
  (harus folder **`public`**, bukan folder proyeknya)

Simpan, tunggu sebentar, lalu buka `https://AKUN.alwaysdata.net`.

---

## 7. Optimasi (opsional, setelah website jalan)

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## 8. Wajib setelah online

- **Ganti password admin** (`admin@desa.id` / `password123` tercantum di seeder
  yang ada di GitHub publik) lewat menu **Pengguna** di panel admin.
- Cek halaman utama, Infografis, Profil, dan login admin.

---

## Update kode di kemudian hari

```bash
ssh AKUN@ssh-AKUN.alwaysdata.net
cd lomba-ecoquest
git pull
COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
```

---

## Kalau ada masalah

| Gejala | Penyebab umum |
|---|---|
| Halaman **500 Server Error** | `.env` belum ada / `APP_KEY` kosong → jalankan langkah 3. Lihat log: `tail -50 storage/logs/laravel.log` |
| **403 / daftar file** muncul | Root directory site belum diarahkan ke `/lomba-ecoquest/public` |
| `SQLSTATE[HY000] [2002]` / `Access denied` | Isi `DB_HOST` / `DB_DATABASE` / `DB_USERNAME` / `DB_PASSWORD` di `.env` salah |
| Foto tidak tampil | Belum `php artisan storage:link` atau foto belum di-upload (langkah 5) |
| `composer install` berhenti / *Killed* | Kehabisan RAM → pastikan pakai `COMPOSER_MEMORY_LIMIT=-1`, ulangi |
| `requires php ^8.3` / versi PHP salah | Ganti versi di **Environment > PHP** lalu buka ulang SSH |
