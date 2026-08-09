# Panduan Deploy Laravel CRM ke Railway

Panduan ini menjelaskan langkah-langkah untuk mendeploy proyek **Salon Bliss CRM** (Laravel 10 / TALL Stack) ke [Railway](https://railway.app), lengkap dengan konfigurasi yang perlu disiapkan.

> **Status: FINAL — menggunakan opsi paling sederhana (`php artisan serve`, tanpa Nginx)**

---

## 1. Ringkasan Kondisi Proyek Saat Ini

| Item | Kondisi |
|------|---------|
| Framework | Laravel 10 |
| PHP | ^8.1 |
| Database | MySQL (berencana pakai Railway MySQL) |
| Email | Mailgun |
| Queue | Database-based queued jobs (kirim email & analytics) |
| Auth | Jetstream + Sanctum |
| Monitoring | Telescope (harus dinonaktifkan di produksi) |
| Assets | Vite (Tailwind + Alpine.js) |
| Docker | Dockerfile sudah ada tapi masih terlalu sederhana |

---

## 2. Arsitektur Deployment di Railway

Railway akan menjalankan **3 service** (dalam 1 project):

1. **Web Service** — menjalankan `php artisan serve` untuk melayani request HTTP (opsi paling simpel, tanpa Nginx).
2. **Worker Service** — menjalankan `php artisan queue:work` untuk memproses background jobs (email & analytics).
3. **MySQL** — database dari Railway (service plugin).

```
[ Internet ] --> [ Web Service :8000 ] --> [ MySQL (Railway) ]
                        |
                        +--> [ Worker Service : queue:work ]
```

---

## 3. Perubahan yang Sudah Disiapkan

Berikut daftar file yang **sudah diterapkan** di proyek.

### 3.1 `Dockerfile` (SUDAH DIREVISI)

Multi-stage build dengan:
- **Stage builder:** install Composer deps (`--no-dev`) & build assets Vite.
- **Stage assets:** build CSS/JS via Node.
- **Stage runtime:** PHP 8.1-FPM-alpine + extension (`pdo_mysql`, `sockets`, `mbstring`, `gd`, `zip`, `intl`, `bcmath`) + jalankan `php artisan serve`.

Tidak pakai Nginx — cukup `php artisan serve` untuk kesederhanaan.

### 3.2 `nginx.conf` (TIDAK DIPAKAI)

Opsi simpel tidak memakai Nginx. `php artisan serve` sudah cukup untuk melayani request.

### 3.3 `Procfile` / `railway.json` (TIDAK DIPERLUKAN)

Dockerfile sudah punya `ENTRYPOINT` ke `entrypoint.sh`. Untuk worker service, cukup set variabel `ROLE=queue` di Railway.

### 3.4 `entrypoint.sh` (SUDAH DIBUAT)

Skrip startup yang dijalankan saat container start:
1. Menyalin `.env.example` → `.env` jika diperlukan.
2. Generate `APP_KEY` jika belum diset.
3. `php artisan storage:link` (buat symlink storage).
4. `php artisan migrate --force` (hanya web role).
5. `php artisan db:seed --force` (jika `SEED=true`).
6. `php artisan config:cache`, `route:cache`, `view:cache` (hanya web role).
7. Jalankan `php artisan serve` (web) atau `php artisan queue:work` (queue).

Mode ditentukan oleh env `ROLE`:
- `ROLE=web` (default) → `php artisan serve --host=0.0.0.0 --port=8000`
- `ROLE=queue` → `php artisan queue:work --sleep=3 --tries=3`

### 3.5 `.env.example` (SUDAH DIBUAT)

Template variabel environment untuk produksi sudah dibuat dengan semua opsi Railway (DB, Mailgun, Telescope dimatikan, dll).

---

## 4. Variabel Environment yang Harus Diisi di Railway

Saat membuat service di Railway, isi variabel berikut (via **Variables** tab):

```env
APP_NAME="Salon Bliss"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://<subdomain>.up.railway.app

# Key generated - generate dengan `php artisan key:generate` local lalu paste,
# atau Railway akan gagal jika tidak ada
APP_KEY=

# Database (diisi otomatis dari Railway MySQL via DATABASE_URL)
DB_CONNECTION=mysql
DB_HOST=<railway-mysql-host>
DB_PORT=3306
DB_DATABASE=railway
DB_USERNAME=root
DB_PASSWORD=<railway-mysql-password>

# Mailgun
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=<your-domain>
MAILGUN_SECRET=<your-mailgun-api-key>
MAIL_FROM_ADDRESS=no-reply@<your-domain>
MAIL_FROM_NAME="Salon Bliss"

# Queue - pakai database agar tidak butuh service tambahan (gratis)
QUEUE_CONNECTION=database

# Session & cache
SESSION_DRIVER=database
CACHE_DRIVER=file
FILESYSTEM_DISK=local

# Telescope - MATIKAN di produksi
TELESCOPE_ENABLED=false

# Trust proxy (biar Laravel tahu HTTPS di belakang proxy Railway)
TRUSTED_PROXIES=*
```

---

## 5. Langkah-Langkah Deploy (di Railway Dashboard)

### 5.1 Persiapan Repo
Pastikan perubahan (Dockerfile, entrypoint.sh, .env.example, dll) sudah di-commit & push ke GitHub.

### 5.2 Buat Project & Service di Railway
1. Login ke [railway.app](https://railway.app) → **New Project**.
2. Pilih **Deploy from GitHub repo** → pilih repo CRM kamu.
3. Railway akan otomatis buat **Web Service** dari `Dockerfile`.

### 5.3 Tambah MySQL
1. Di project, klik **+ New** → **Database** → **MySQL**.
2. Railway mengisi `DATABASE_URL`, `MYSQL_HOST`, `MYSQL_PORT`, dll otomatis.
3. Copy nilai host/port/db/password ke variabel web service (section 4).

### 5.4 Tambah Worker Service
1. Klik **+ New** → pilih repo yang sama → **Deploy a service**.
2. Set **variabel `ROLE=queue`** (Dockerfile/entrypoint otomatis menjalankan `php artisan queue:work`).
3. Isi variabel env yang sama (database, mailgun, dll).
4. Setierapkan **scale ke 1 replica** (gratis dalam jumlah tertentu).

### 5.5 Set Variabel Environment
Masukkan semua variabel dari section 4 ke **semua service** (web & worker).

### 5.6 Generate APP_KEY
- Railway tidak otomatis generate `APP_KEY`. Generate lokal:
  ```bash
  php artisan key:generate --show
  ```
- Paste hasilnya ke `APP_KEY` di Railway.

### 5.7 Deploy
- Setelah variabel terisi, Railway otomatis rebuild & redeploy.
- Cek logs di tab **Deployments** → **View Logs**.

### 5.8 Cek Hasil
- Buka `https://<subdomain>.up.railway.app`.
- Login admin: `admin@salonbliss.com` (password default `adminpassword` — **harus diganti**).

---

## 6. Catatan Penting / Risiko

### 6.1 Data Storage (upload file)
- Aplikasi pakai `storage/app/public` & `storage:link`.
- **Railway bersifat ephemeral** — file yang ditulis ke disk akan hilang saat redeploy/restart.
- Jika nanti butuh upload gambar permanen, sebaiknya gunakan **S3 / Cloudflare R2 / Railway Volume**.
- Untuk sekarang (belum ada upload penting), `FILESYSTEM_DISK=local` cukup.

### 6.2 Telescope
- **Wajib** set `TELESCOPE_ENABLED=false` di produksi, karena Telescope menulis banyak data ke DB & bisa bocorkan info sensitif.

### 6.3 Seeder
- `db:seed` membuat user admin & data dummy. **Diskusikan**: apakah perlu dijalankan di produksi atau cukup jalankan manual sekali saja.

### 6.4 Queue Worker
- Email & analytics butuh worker berjalan. Tanpa worker, jobs numpuk di DB.
- Default `QUEUE_CONNECTION=database` supaya tidak butuh Redis (gratis & simpel).

### 6.5 Email
- Mailgun butuh domain terverifikasi. Untuk testing bisa pakai sandbox domain dari Mailgun (batas 100 email/bulan).

### 6.6 HTTPS / APP_URL
- Railway memberi domain `.up.railway.app` dengan HTTPS otomatis. Pastikan `APP_URL` sesuai & `TRUSTED_PROXIES=*` agar redirect/auth berjalan benar.

---

## 7. Opsi Alternatif (jika mau lebih simpel)

- **Gunakan `php artisan serve`** sebagai web server (tanpa Nginx) — lebih simpel tapi kurang optimal untuk produksi.
- **Matikan queue** & pakai `QUEUE_CONNECTION=sync` — email/analytics diproses langsung (lebih lambat tapi tanpa worker tambahan). **Tidak disarankan** untuk produksi.

---

## 8. Checklist Akhir

- [x] Dockerfile multi-stage (install PHP extensions, Node, build assets)
- [x] entrypoint.sh (migrate, storage:link, cache, serve/queue)
- [x] .env.example diperbarui
- [ ] Push ke GitHub
- [ ] Buat project Railway + Web Service (Dockerfile)
- [ ] Tambah MySQL Railway
- [ ] Tambah Worker Service (set `ROLE=queue`)
- [ ] Isi variabel env (APP_KEY, DB, Mailgun, TELESCOPE_ENABLED=false)
- [ ] Deploy & cek logs
- [ ] Ganti password admin default
- [ ] Test alur booking & email

---

> **Panduan final.** File-file konfigurasi sudah diterapkan di proyek. Langkah selanjutnya adalah push ke GitHub dan ikuti section 5 di atas.
