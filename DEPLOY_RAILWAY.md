# Panduan Deploy — Railway (Backend Laravel + Database)

> **Kenapa Railway?** Railway bisa menjalankan PHP/Laravel **dan** database PostgreSQL dalam satu platform,
> dengan alur yang lebih sederhana daripada Render. Vercel tetap dipakai hanya untuk frontend.

---

## Ringkasan Arsitektur

```
Pengunjung
   │
   ▼
cv-agus.vercel.app (Frontend React — Vercel)
   │  memanggil API
   ▼
<nama>.up.railway.app (Backend Laravel — Railway)  ← SET VITE_API_BASE ke sini
   │
   ▼
PostgreSQL (Railway)
```

---

## Langkah 1 — Deploy Backend ke Railway

### 1.1 Buat akun & project
1. Daftar/login di [railway.app](https://railway.app) (bisa lewat GitHub).
2. Klik **New Project** → pilih **Empty Project** (kosong, kita siapkan manual).

### 1.2 Tambah Database PostgreSQL
1. Di dalam project → **+ New** → **Database** → **PostgreSQL**.
2. Tunggu hingga status `Healthy`.
3. Buka service Postgres → tab **Variables** → catat nilai:
   - `PGHOST` (host)
   - `PGPORT` (port)
   - `PGDATABASE` (nama db)
   - `PGUSER` (user)
   - `PGPASSWORD` (password)

### 1.3 Tambah Service Backend (Laravel)
1. **+ New** → **GitHub Repo** → pilih repo `CV-AGUS`.
2. **Root Directory**: isi `cv-agus-laravel`.
3. **Build Command**:
   ```
   composer install --no-dev --optimize-autoloader && php artisan key:generate
   ```
4. **Start Command**:
   ```
   php artisan serve --host=0.0.0.0 --port=$PORT
   ```

### 1.4 Isi Environment Variables (tab Variables service backend)
Tambahkan variabel berikut (gunakan nilai Postgres dari langkah 1.2, dan `PORT` diisi otomatis Railway):

```
APP_ENV=production
APP_DEBUG=false
APP_KEY=<akan digenerate otomatis>
APP_URL=https://<nama-service>.up.railway.app
DB_CONNECTION=pgsql
DB_HOST=${{Postgres.PGHOST}}
DB_PORT=${{Postgres.PGPORT}}
DB_DATABASE=${{Postgres.PGDATABASE}}
DB_USERNAME=${{Postgres.PGUSER}}
DB_PASSWORD=${{Postgres.PGPASSWORD}}
FRONTEND_URL_1=https://cv-agus.vercel.app
FRONTEND_URL_2=http://localhost:3000
FRONTEND_URL_3=http://localhost:3001
```

> Railway mendukung **referensi antar service** dengan format `${{ServiceName.VAR}}`.
> Pastikan nama service Postgres Anda persis sama (biasanya `Postgres`).

### 1.5 Migrasi + Seeder (buat tabel & akun admin)
Setelah service `Deployed`, buka tab **Deployments** → **...** (menu) → **Open Shell / Connect** lalu jalankan:

```
php artisan migrate --force
php artisan db:seed --force
```

> `db:seed` membuat akun admin + seluruh data contoh. **Tanpa ini, login di Vercel tetap gagal**
> karena user belum ada di database server.

### 1.6 Catat URL API
Di tab **Settings** service backend → bagian **Networking** → salin **Public Networking / Domain**,
contoh: `https://cv-agus-production.up.railway.app`.
Uji dengan membuka `https://<url>/api/portfolio` — harus mengembalikan JSON.

---

## Langkah 2 — Arahkan Frontend Vercel ke Backend

1. Buka dashboard **Vercel** → project `cv-agus` → **Settings → Environment Variables**.
2. Tambah variabel:
   ```
   VITE_API_BASE = https://<nama-service>.up.railway.app
   ```
   (ganti dengan URL dari Langkah 1.6, tanpa garis miring di akhir)
3. **Deploy** ulang project (atau otomatis saat push ke `main`).

---

## Langkah 3 — Login

Setelah semua selesai:
- Buka `https://cv-agus.vercel.app`
- Klik tombol **login** → masukkan:
  - **Email:** `agus@polsri.ac.id`
  - **Password:** `admin123`

> Akun ini dibuat oleh seeder di server (Langkah 1.5). Jika login gagal, pastikan:
> 1. `VITE_API_BASE` sudah di-set dan project Vercel sudah di-deploy ulang.
> 2. Seeder sudah dijalankan di Railway.
> 3. `https://<url>/api/portfolio` mengembalikan JSON (cek di browser).

---

## Referensi Variabel (Env CORS di backend)

Backend `config/cors.php` sudah membaca `FRONTEND_URL_1/2/3` untuk mengizinkan origin frontend
(Vercel + localhost). Pastikan `FRONTEND_URL_1=https://cv-agus.vercel.app` diset, jika tidak,
permintaan dari Vercel akan diblokir CORS.

---

## Troubleshooting

| Gejala | Penyebab | Solusi |
|--------|----------|--------|
| Login "Network Error" | `VITE_API_BASE` salah / belum di-deploy | Cek variabel & re-deploy Vercel |
| Login "401 / email salah" | Seeder belum jalan / user beda | Jalankan `db:seed --force` di Railway |
| API diblokir CORS | `FRONTEND_URL_1` tidak diset | Set origin Vercel di env backend |
| `/api/portfolio` error | Migrasi belum jalan | Jalankan `migrate --force` |
