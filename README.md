# LobbyFlow Enterprise — Smart Visitor Management System

Aplikasi web manajemen resepsionis lobi dan pemantauan kunjungan tamu perkantoran berbasis **Laravel 13** dan **Livewire 4**. Dirancang untuk menggantikan buku tamu manual dengan alur check-in/check-out digital yang cepat, aman, dan terintegrasi analitik AI.

---

## Deskripsi Singkat Aplikasi

**LobbyFlow Enterprise** membantu resepsionis dan administrator gedung mengelola seluruh siklus kunjungan tamu: mulai dari pra-registrasi janji temu, Smart Scan KTP (AI Vision/OCR), pencetakan Visitor Pass berbasis QR Code, check-out cepat 1 detik melalui kamera webcam (`jsQR`), notifikasi host via Email & WhatsApp, daftar evakuasi darurat K3, hingga laporan bulanan/rentang tanggal kustom dengan ringkasan eksekutif AI.

---

## Fitur Utama

- **Multi-Role Authentication & Authorization (`admin` & `receptionist`)**
  - **Administrator (`Admin Command Center`)**: Supervisi eksekutif, analitik & grafik kunjungan (`/laporan`) dengan filter **Bulan**, **Rentang Tanggal Kustom**, dan **Departemen Host**, ringkasan eksekutif AI (Google Gemini), ekspor Excel (`.csv`) & PDF, manajemen master pegawai (Tambah, Edit, Hapus, & No. WhatsApp), ubah pengumuman lobi & kredensial Wi-Fi tamu, serta penghapusan permanen data tamu.
  - **Resepsionis (`Meja Resepsionis Lobi`)**: Pendaftaran tamu masuk, pra-registrasi jadwal janji temu, konfirmasi kedatangan, Smart Scan KTP (OCR), cetak Visitor Pass QR Code (`/visitors/{id}/badge`), Quick Pass & Kamera QR Scanner (`WebRTC + jsQR`), notifikasi WhatsApp langsung ke nomor host, dan direktori host.
- **Autentikasi Email & Google (Gmail / OAuth 2.0)**: Mendukung login email/password dengan rate limiting (`throttle:10,1`) serta integrasi Google OAuth 2.0 (dan modal Gmail khusus mode pengembangan lokal).
- **Kamera QR Scanner Real-Time**: Pemindaian QR Visitor Pass langsung dari webcam browser menggunakan `BarcodeDetector` dan fallback `jsQR` lokal (mendukung check-out otomatis).
- **Privasi Dokumen Identitas (KTP)**: Foto KTP disimpan di disk privat (`storage/app/private/ktp_cards`), maksimal 2 MB, disajikan melalui endpoint terautentikasi (`/visitors/{id}/id-card`), dan otomatis dihapus dari disk saat data tamu dihapus.
- **Mode Kiosk Mandiri Terisolasi**: Antarmuka layar sentuh untuk self-check-in tamu yang terpisah dari dashboard petugas; keluar dari mode kiosk wajib verifikasi password petugas.
- **Keselamatan K3, VIP, & Wi-Fi Tamu**: Roster evakuasi darurat (tamu berstatus `INSIDE`) siap cetak, penanda tamu prioritas VIP emas, serta QR Code Wi-Fi otomatis (`WIFI:T:WPA;...`) yang kredensialnya tersimpan persisten di tabel `settings`.

---

## Teknologi yang Digunakan

- **Bahasa & Runtime**: PHP 8.3+ / PHP 8.4
- **Backend Framework**: Laravel Framework 13
- **Full-Stack Reactive UI**: Livewire 4 (Full-Page Components)
- **Frontend Styling & Build**: Tailwind CSS v4 + Vite
- **Visualisasi & QR**: Chart.js, BaconQrCode (`bacon/bacon-qr-code`), `jsQR` (WebRTC QR Decoder)
- **Database**: MySQL / SQLite
- **Automated Testing & Code Style**: Pest 5, Laravel Pint

---

## Struktur Folder Project

```text
lobbyflow/
├── app/
│   ├── Http/Middleware/        # Middleware otorisasi (EnsureUserIsAdmin)
│   ├── Livewire/               # Komponen full-page (LobbyDashboard, Login, ReportDashboard, VisitorBadge)
│   ├── Mail/                   # Mailable notifikasi host (VisitorArrivedMail)
│   ├── Models/                 # Model Eloquent (User, Employee, Visitor, Setting)
│   └── Services/               # Service layer (GeminiService, OcrService, QrCodeService)
├── bootstrap/                  # Bootstrapping aplikasi & providers
├── config/                     # Konfigurasi Laravel (app, database, filesystems, services)
├── database/
│   ├── factories/              # Model factories untuk testing
│   ├── migrations/             # Skema tabel users, employees, visitors, settings, & indexes
│   └── seeders/                # DatabaseSeeder & EmployeeSeeder (idempotent)
├── public/
│   ├── build/                  # Hasil build aset produksi Vite
│   └── vendor/jsqr/            # Library lokal jsQR untuk scanner kamera
├── resources/
│   ├── css/ & js/              # Entrypoint Tailwind CSS v4 & Vite JS
│   └── views/                  # Template Blade (layouts, livewire, emails, reports)
├── routes/
│   └── web.php                 # Definisi seluruh route web & middleware
├── tests/
│   ├── Feature/                # Feature test (Auth, Dashboard, Report, Visitor)
│   └── Unit/                   # Unit test (GeminiService, OcrService)
├── .env.example                # Contoh konfigurasi environment
├── composer.json               # Dependensi PHP & skrip Artisan
├── package.json                # Dependensi Frontend & Vite
└── README.md                   # Dokumentasi project
```

---

## Cara Instalasi

```bash
# 1. Clone repository
git clone https://github.com/username/project-nama-nim.git
cd project-nama-nim

# 2. Install dependency PHP & Frontend
composer install
npm install
npm run build

# 3. Salin konfigurasi environment & generate app key
cp .env.example .env
php artisan key:generate

# 4. Atur koneksi database di .env (MySQL atau SQLite), lalu jalankan migrasi & seeder
php artisan migrate --seed

# 5. Buat symlink storage publik
php artisan storage:link
```

### Variabel Environment Opsional (AI, OCR, & Google OAuth)

Tambahkan kunci API berikut di `.env` jika ingin mengaktifkan layanan eksternal secara live (jika dikosongkan, fitur AI/OCR otomatis memakai fallback lokal):

```env
GOOGLE_VISION_API_KEY=
GEMINI_API_KEY=
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=/auth/google/callback
```

---

## Cara Menjalankan Project

### Opsi 1: Menggunakan Artisan Server (Disarankan untuk Kamera Webcam Lokal)

```bash
php artisan serve
```

Buka **`http://localhost:8000`** di browser.

### Opsi 2: Menggunakan Laravel Herd

```bash
# Aktifkan HTTPS lokal agar fitur Kamera QR Scanner WebRTC diizinkan browser
herd secure lobbyflow
```

Buka **`https://lobbyflow.test`** di browser.

*(Opsional)* Jalankan queue worker jika ingin memproses antrean email notifikasi host secara real-time:

```bash
php artisan queue:work
```

---

## Akun Pengujian Default

Hasil `php artisan db:seed` menyediakan dua akun bawaan:

- **Administrator**: `admin@lobbyflow.com` / `password`
- **Resepsionis**: `resepsionis@lobbyflow.com` / `password`

Saat `APP_ENV=local`, halaman `/login` juga menyediakan tombol **Masuk dengan Google (Gmail)** untuk pengujian cepat akun resepsionis.

---

## Pengujian Otomatis (Pest)

```bash
# Menjalankan seluruh test suite
php vendor/bin/pest
```

*(Pada Windows PowerShell, gunakan `php vendor/bin/pest` secara langsung.)*
