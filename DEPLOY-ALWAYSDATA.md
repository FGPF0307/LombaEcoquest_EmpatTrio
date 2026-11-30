# Deploy ke alwaysdata (gratis)

Panduan deploy website Desa Marga Mulya ke **alwaysdata paket Free**
(0 €/bulan, disk 1 GB, RAM 256 MB, PHP 8.4–8.6, MariaDB/MySQL, SSH tersedia).

Versi yang sedang online: **https://margamulya.alwaysdata.net**
(akun `margamulya`, kode di `/home/margamulya/lomba-ecoquest`).

Di perintah di bawah, ganti **`AKUN`** dengan nama akun alwaysdata (mis. `margamulya`).

---

## 1. Siapkan akun di panel admin (https://admin.alwaysdata.com)

1. **Daftar paket Free.** Kalau muncul halaman *Billing* / pembayaran (mis. "6€ HT / 1 month"),
   berarti yang terpilih paket berbayar → kembali dan pilih **Free (0 €)** di *Public Cloud*.
2. **Versi PHP** → **Environment > PHP** → pilih **8.4** atau lebih baru.
3. **SSH** → **Remote access > SSH/SFTP** → edit user `AKUN`:
   - centang izin **login dengan password**, dan isi **password SSH**
     (password SSH ≠ password login panel).
4. **Database** → **Databases > MySQL**:
   - buat **database** — nama otomatis diawali `AKUN_` (mis. ketik `desa` → `AKUN_desa`);
   - buat **user** — juga diawali `AKUN_` (mis. `AKUN_admin`) — **jangan lupa, database
     tanpa user tidak bisa dipakai**;
   - di **Permissions** user tersebut, beri **GRANT ALL PRIVILEGES** ke database `AKUN_desa`.
   - Cek dengan login ke https://phpmyadmin.alwaysdata.com/ memakai user & password itu.
5. **Site** → **Web > Sites** → edit site `AKUN.alwaysdata.net`:
   - **Type**: PHP
   - **Root directory**: kolom sudah berisi `/home/AKUN/` → ganti `www/` menjadi
     **`lomba-ecoquest/public`** (hasil: `/home/AKUN/lomba-ecoquest/public`).

---

## 2. Kirim kode ke server

Repo GitHub **private**, jadi `git clone` dari server **tidak bisa**. Kirim dari laptop
(PowerShell, di folder proyek; hanya file yang ter-commit — `.env` tidak ikut):

```powershell
git archive --format=tar.gz -o lomba-ecoquest.tar.gz HEAD
scp lomba-ecoquest.tar.gz AKUN@ssh-AKUN.alwaysdata.net:~/
```

Lalu masuk ke server:

```powershell
ssh AKUN@ssh-AKUN.alwaysdata.net
```

```bash
mkdir -p ~/lomba-ecoquest
tar -xzf ~/lomba-ecoquest.tar.gz -C ~/lomba-ecoquest && rm ~/lomba-ecoquest.tar.gz
cd ~/lomba-ecoquest

# RAM paket Free hanya 256 MB → naikkan batas memori Composer
COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader
```

> Tanpa laptop: terminal di browser juga bisa dipakai — `https://ssh-AKUN.alwaysdata.net`
> (login: nama akun + password SSH). **Ketik nama akun dulu di prompt `login:`**, baru
> tempel perintah setelah muncul `AKUN@ssh...:~$`.

---

## 3. Buat file `.env` produksi

```bash
cd ~/lomba-ecoquest
cp .env.example .env
nano .env
```

Ubah baris berikut:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://AKUN.alwaysdata.net
LOG_LEVEL=error

DB_HOST=mysql-AKUN.alwaysdata.net
DB_PORT=3306
DB_DATABASE=AKUN_desa
DB_USERNAME=AKUN_admin
DB_PASSWORD=password_user_database
```

- `DB_PASSWORD` = password **user database** (dibuat di Databases > MySQL), bukan password
  panel/SSH. Kalau mengandung `#`, `$` atau spasi, apit dengan kutip ganda: `DB_PASSWORD="..."`.
- Simpan: Ctrl+O, Enter, Ctrl+X. Lalu:

```bash
chmod 600 .env
php artisan key:generate --force
php artisan db:show      # harus menampilkan MariaDB + nama database, bukan "Access denied"
```

> **`APP_DEBUG` wajib `false`** di server.

---

## 4. Isi database (pilih salah satu)

**A. Data contoh (seeder)** — yang dipakai di versi online sekarang:
```bash
php artisan migrate --seed --force
```

**B. Data dari laptop**
1. Export di laptop (XAMPP MySQL menyala):
   ```powershell
   C:\xampp\mysql\bin\mysqldump.exe -u root --single-transaction --default-character-set=utf8mb4 --no-tablespaces --result-file="db_ecoquest_untuk_alwaysdata.sql" db_ecoquest
   ```
2. Import lewat https://phpmyadmin.alwaysdata.com/ → database `AKUN_desa` → **Import**.
3. Di server: `php artisan migrate --force`

---

## 5. Storage & optimasi

```bash
php artisan storage:link
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Foto yang pernah di-upload di laptop (`storage/app/public/`) tidak ikut di git — kirim lewat
SFTP/`scp -r` ke `~/lomba-ecoquest/storage/app/public/` bila diperlukan.

---

## 6. Wajib setelah online

- **Ganti password admin** (`admin@desa.id` / `password123` tercantum di seeder) lewat
  menu **Pengguna** di panel admin website.
- Situs paket Free berhenti setelah **30 menit tanpa pengunjung**; akses pertama setelahnya
  sedikit lebih lambat (normal).

---

## Update kode di kemudian hari

Di laptop (setelah commit perubahan):

```powershell
git archive --format=tar.gz -o lomba-ecoquest.tar.gz HEAD
scp lomba-ecoquest.tar.gz AKUN@ssh-AKUN.alwaysdata.net:~/
```

Di server (`.env`, `vendor/` dan `storage/` yang sudah ada tidak tertimpa):

```bash
cd ~/lomba-ecoquest
tar -xzf ~/lomba-ecoquest.tar.gz && rm ~/lomba-ecoquest.tar.gz
COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --optimize-autoloader
php artisan migrate --force
php artisan optimize:clear
php artisan optimize
```

---

## Kalau ada masalah

| Gejala | Penyebab umum |
|---|---|
| Halaman **500 Server Error** | `.env` belum ada / `APP_KEY` kosong (langkah 3). Log: `tail -50 storage/logs/laravel.log` |
| **403 / halaman kosong / daftar file** | Root directory site belum `/home/AKUN/lomba-ecoquest/public` |
| `Access denied for user ... (using password: YES)` | User database belum dibuat, atau password di `.env` beda dengan di panel |
| `Access denied for user ... to database ...` | User belum diberi **GRANT ALL PRIVILEGES** ke database itu |
| `remote username contains invalid characters` (terminal browser) | Perintah ditempel di prompt `login:` — ketik nama akun dulu |
| `Permission denied` saat login SSH | Password SSH belum diset / login password belum diizinkan (Remote access > SSH/SFTP) |
| `git clone ... could not read Username` | Repo private — kirim kode dengan `git archive` + `scp` (langkah 2) |
| `composer install` berhenti / *Killed* | Kehabisan RAM → pakai `COMPOSER_MEMORY_LIMIT=-1`, ulangi |
| Foto tidak tampil | Belum `php artisan storage:link`, atau file foto belum dikirim |
