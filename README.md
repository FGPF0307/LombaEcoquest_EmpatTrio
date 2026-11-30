# Website Desa Marga Mulya

## Cara Menjalankan

1. Clone repository:
   ```bash
   git clone https://github.com/FGPF0307/LombaEcoquest_EmpatTrio.git
   cd LombaEcoquest_EmpatTrio
   ```
2. Install dependency:
   ```bash
   composer install
   ```
3. Salin file konfigurasi:
   ```bash
   cp .env.example .env
   ```
4. Buat application key:
   ```bash
   php artisan key:generate
   ```
5. Buat database `db_desa` di phpMyAdmin, lalu atur di `.env`:
   ```
   
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306 
    DB_DATABASE=db_desa
    DB_USERNAME=root
    DB_PASSWORD=
   
   ```
6. Isi database:
   ```bash
   php artisan migrate --seed
   ```
7. Hubungkan folder upload:
   ```bash
   php artisan storage:link
   ```
8. Jalankan server:
   ```bash
   php artisan serve
   ```
9. Buka `http://localhost:8000` di browser.
