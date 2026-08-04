# Panduan Deploy ke CyberPanel (2 Website: API + Frontend)

Project ini terdiri dari dua bagian yang di-deploy terpisah di CyberPanel:
- **API Backend** — Laravel (folder `cv-agus-laravel`)
- **Frontend** — React/Vite (folder root, hasil build di `dist/`)

Arsitektur target:
```
cvagus.com (Frontend React)  ──>  api.cvagus.com (API Laravel)
```

> Sesuaikan nama domain di panduan ini (cvagus.com / api.cvagus.com) dengan domain Anda.

---

## PERSIAPAN DI LOKAL (Windows)

Sebelum upload, siapkan file yang benar.

### 1. Build Frontend
Buka terminal di folder root project:
```powershell
npm install
npm run build
```
Hasil build ada di folder `dist/`.

### 2. Siapkan konfigurasi API URL
File `src/config.ts` membaca `VITE_API_BASE`. Saat build, atur agar frontend menunjuk ke API server:
```powershell
$env:VITE_API_BASE="https://api.cvagus.com"
npm run build
```
(Atau buat file `.env` berisi `VITE_API_BASE=https://api.cvagus.com` lalu `npm run build`.)

### 3. Exclude file sensitif
Pastikan `.env` (berisi password DB) TIDAK ikut di-upload. Yang di-upload hanya kode + config contoh.

---

## BAGIAN A — BUAT WEBSITE DI CYBERPANEL

### A.1 Website API (Laravel)
1. Login CyberPanel → **Websites → Create Website**.
2. **Domain:** `api.cvagus.com`
3. **Package:** pilih (mis. Default)
4. **PHP Version:** pilih **PHP 8.3** (cocok untuk Laravel 11/13).
5. **Create.**

### A.2 Website Frontend (React)
1. **Websites → Create Website**.
2. **Domain:** `cvagus.com`
3. **PHP Version:** apa saja (frontend statis), atau PHP 8.3.
4. **Create.**

---

## BAGIAN B — UPLOAD FILE

Gunakan **File Manager** di CyberPanel (atau SFTP/FileZilla).

### B.1 Upload Backend Laravel → api.cvagus.com
1. Buka File Manager website `api.cvagus.com` → folder `public_html`.
2. Kosongkan isi `public_html` (jika ada).
3. Upload **isi folder `cv-agus-laravel`** (kecuali `.env`, `node_modules`, `vendor`) ke `public_html`.
   - Yang penting: `app/`, `bootstrap/`, `config/`, `database/`, `public/`, `resources/`, `routes/`, `composer.json`, `composer.lock`, `artisan`.

### B.2 Upload Frontend → cvagus.com
1. Buka File Manager website `cvagus.com` → folder `public_html`.
2. Kosongkan `public_html`.
3. Upload **isi folder `dist/`** (index.html + folder `assets/`) ke `public_html`.

---

## BAGIAN C — INSTALL DEPENDENCIES (via Terminal/SSH)

CyberPanel punya terminal per website.

### C.1 Install Composer untuk Laravel
1. Di CyberPanel → website `api.cvagus.com` → **Terminal**.
2. Jalankan:
```bash
cd /home/<username>/public_html
composer install --no-dev --optimize-autoloader
```

### C.2 Konfigurasi Environment (.env)
1. Salin `.env.example` menjadi `.env`:
```bash
cp .env.example .env
php artisan key:generate
```

### C.3 Izinkan menulis storage & bootstrap
```bash
chmod -R 775 storage bootstrap/cache
chown -R <username>:<username> storage bootstrap/cache
```

---

## BAGIAN D — BUAT DATABASE & SET .env

### D.1 Buat Database di CyberPanel
1. **Databases → Create Database** (atau via phpMyAdmin).
2. Catat: `nama_db`, `nama_user`, `password`.

### D.2 Edit `.env` (File Manager → edit `.env`)
Ubah bagian database menjadi:
```env
APP_NAME="CV Agus Setiawan - POLSRI"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.cvagus.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_db
DB_USERNAME=nama_user
DB_PASSWORD=password_db

FRONTEND_URL_1=https://cvagus.com
FRONTEND_URL_2=http://localhost:3000
FRONTEND_URL_3=http://localhost:3001

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync
```

---

## BAGIAN E — SET ROOT DIREKTORI & MIGRASI

### E.1 Arahkan root ke folder `public`
1. CyberPanel → website `api.cvagus.com` → **Websites → Manage → vhosts** (atau **Website → vhost**).
2. Ubah **Document Root / Root Directory** menjadi:
```
/home/<username>/public_html/public
```
(Ini penting: Laravel harus diarahkan ke `public/`, bukan `public_html`.)
> Di CyberPanel, edit pada bagian `document root` di config Apache/LiteSpeed, lalu **Rebuild/Reload**.

### E.2 Jalankan Migrasi & Seeder
Di Terminal website `api.cvagus.com`:
```bash
cd /home/<username>/public_html
php artisan migrate --force
php artisan db:seed --force
```
`db:seed` membuat akun admin & data (termasuk artikel contoh).

### E.3 Buat storage link (untuk upload gambar)
```bash
php artisan storage:link
```

### E.4 Cache Laravel
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

---

## BAGIAN F — KONFIGURASI SSL & FRONTEND ROUTING

### F.1 SSL (opsional tapi disarankan)
1. CyberPanel → **SSL → Issue/Let's Encrypt** → pilih domain → **Issue**.
2. Lakukan untuk `cvagus.com` dan `api.cvagus.com`.

### F.2 Routing Frontend (SPA)
Frontend React butuh semua route diarahkan ke `index.html`.
Di website `cvagus.com`, buat file `.htaccess` di `public_html`:
```apache
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /
    RewriteRule ^index\.html$ - [L]
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule . /index.html [L]
</IfModule>
```
> Jika CyberPanel memakai OpenLiteSpeed, buat file `.htaccess` yang sama dan pastikan **Apache rewrite** diaktifkan.

---

## BAGIAN G — UJI

1. **API:** buka `https://api.cvagus.com/api/portfolio` → harus muncul JSON.
2. **Frontend:** buka `https://cvagus.com` → website tampil.
3. **Panel admin:** `https://api.cvagus.com/admin` → login.

### Kredensial admin default (hasil seeder)
- Email: `agus@polsri.ac.id`
- Password: `admin123`

> **Segera ganti password** setelah login pertama.

---

## TROUBLESHOOTING

| Masalah | Penyebab | Solusi |
|--------|----------|--------|
| Halaman putih / 500 | `.env` / izin folder | Jalankan `php artisan config:clear`, cek log di `storage/logs/laravel.log` |
| Route tidak ditemukan | Root salah | Pastikan root mengarah ke `public/` |
| 404 halaman frontend | Rewrite SPA mati | Pastikan `.htaccess` SPA ada di `public_html` |
| API 500 / DB error | Konfigurasi DB | Cek `DB_HOST`, kredensial, pastikan database dibuat |
| CORS diblokir | `FRONTEND_URL_1` salah | Set `FRONTEND_URL_1=https://cvagus.com` di `.env` |
| Upload gambar gagal | storage link | Jalankan `php artisan storage:link` |

---

## CATATAN PENTING
- **Jangan upload `.env` lokal** ke server — buat ulang di server dengan kredensial server.
- **Vendor** di-install via `composer install` di server, bukan di-upload.
- Update berkala: pull kode baru, jalankan `composer install`, `php artisan migrate`, lalu `php artisan config:cache`.
- Database server terpisah dari lokal — data (artikel, edit admin) diisi ulang lewat seeder atau panel admin di server.
