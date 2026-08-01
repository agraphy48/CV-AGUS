# CV-Agus — Panduan Deploy (Vercel Frontend + Render Backend)

Website portfolio Agus Setiawan terdiri dari:
- **Frontend**: React + Vite (di-deploy ke Vercel)
- **Backend/API**: Laravel + database (di-deploy ke Render, karena Vercel tidak menjalankan PHP/Laravel)

> Kenapa data Vercel tidak ter-update? Karena frontend memanggil API di `http://localhost:8000`
> (mesin lokal Anda), sedangkan Vercel tidak punya backend itu. Solusinya: deploy backend lalu
> arahkan frontend ke URL backend tersebut.

---

## 1. Deploy Backend Laravel ke Render

Render gratis dapat menjalankan PHP + PostgreSQL.

### Langkah:
1. Push repository ke GitHub (sudah termasuk `render.yaml` dan folder `cv-agus-laravel`).
2. Di **Render** → **New** → **Blueprint** (memakai `render.yaml`), atau:
   - **New** → **Web Service** → hubungkan repo GitHub.
   - **Root Directory**: `cv-agus-laravel`
   - **Runtime**: PHP
   - **Build Command**:
     ```
     composer install --no-dev --optimize-autoloader && php artisan key:generate && php artisan migrate --force
     ```
   - **Start Command**: `php artisan serve --host=0.0.0.0 --port=$PORT`
3. Buat database PostgreSQL di Render (atau pakai Supabase/Neon) dan isi env:
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://<nama-service>.onrender.com
   DB_CONNECTION=pgsql
   DB_HOST=<host-db>
   DB_PORT=5432
   DB_DATABASE=<nama-db>
   DB_USERNAME=<user>
   DB_PASSWORD=<password>
   FRONTEND_URL_1=https://cv-agus.vercel.app
   FRONTEND_URL_2=http://localhost:3000
   FRONTEND_URL_3=http://localhost:3001
   ```
4. Setelah deploy sukses, catat URL API, contoh: `https://cv-agus-api.onrender.com`.
   Uji dengan membuka `https://<url>/api/portfolio` — harus mengembalikan JSON.

> **Menyalin data lama ke server baru**: database di server masih kosong.
> Jalankan seeder di server, atau isi manual lewat panel admin setelah login.

---

## 2. Arahkan Frontend Vercel ke Backend

Setelah backend hidup, beri tahu frontend URL-nya.

### Di Vercel (dashboard project):
1. Buka project `cv-agus` → **Settings** → **Environment Variables**.
2. Tambahkan variabel:
   ```
   VITE_API_BASE = https://cv-agus-api.onrender.com
   ```
3. **Deploy** ulang project (atau otomatis saat push ke `main`).

### Di lokal (opsional):
Buat file `.env` di folder root frontend dengan:
```
VITE_API_BASE=http://localhost:8000
```

---

## 3. Login Admin di Server Baru

Kredensial admin default (dibuat oleh seeder):
- Email: `agus@polsri.ac.id`
- Password: `admin123`

> **Segera ganti password** setelah login (Pengaturan → Pengguna → Edit).

---

## 4. Sinkronisasi Google Scholar (Otomatis)

Backend sudah memiliki fitur sync Google Scholar:
- Tombol **"Sync Google Scholar"** di panel admin → menu Publikasi Ilmiah.
- Auto-sync setiap 6 jam (scheduler) dan saat `/api/portfolio` diakses.
- Command manual: `php artisan scholar:sync`

> Di Render, scheduler butuh **Cron Job** terpisah (New → Cron Job) yang menjalankan
> `php artisan scholar:sync` tiap 6 jam, karena Render tidak menjalankan Laravel scheduler
> secara otomatis di Web Service.

---

## Struktur File Deploy
- `vercel.json` — konfigurasi SPA untuk Vercel
- `render.yaml` — blueprint backend untuk Render
- `cv-agus-laravel/.env.example` — contoh env backend (sudah termasuk var CORS + Postgres)
- `.env.example` (root) — contoh env frontend (`VITE_API_BASE`)
- `src/config.ts` — pusat konfigurasi `API_BASE` frontend
