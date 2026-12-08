# LobbyFlow Enterprise — Smart Visitor Management System

Sistem manajemen resepsionis lobi dan pemantauan kunjungan tamu perkantoran berbasis **Laravel 13**, **Livewire 4**, **Tailwind CSS**, **Chart.js**, dan **BaconQrCode**.

## Fitur Utama

- **Multi-Role Authentication & Authorization (`admin` & `receptionist`)**
  - **Administrator (`Admin Command Center`)**: Supervisi eksekutif, analitik bulanan & ringkasan AI (Google Gemini), ekspor Excel (CSV) & PDF, master pegawai, papan pengumuman lobi, dan penghapusan permanen data tamu.
  - **Resepsionis (`Meja Resepsionis Lobi`)**: Pendaftaran tamu, pra-registrasi jadwal janji temu, Smart Scan KTP (AI Vision/OCR), cetak Visitor Pass QR Code, Quick Pass Check-Out, notifikasi WhatsApp host, dan roster evakuasi K3.
- **Privasi Dokumen KTP**: Foto KTP disimpan di disk privat (`storage/app/private/ktp_cards`) dan hanya disajikan melalui endpoint terautentikasi (`/visitors/{id}/id-card`).
- **Mode Kiosk Mandiri Terisolasi**: Form self-check-in tamu terpisah dari dashboard petugas, dan keluar dari mode kiosk membutuhkan verifikasi password petugas.
- **Keselamatan K3 & Protokol VIP**: Roster evakuasi darurat (tamu `INSIDE`), badge prioritas VIP emas, dan QR Code Wi-Fi tamu otomatis.

## Panduan Instalasi & Setup

```bash
# 1. Install dependency PHP
composer install

# 2. Salin konfigurasi environment & generate app key
cp .env.example .env
php artisan key:generate

# 3. Jalankan migrasi & seeder database
php artisan migrate --seed

# 4. (Opsional) Jalankan queue worker untuk pengiriman email notifikasi host
php artisan queue:work
```

### Variabel Environment Opsional (AI & OCR)
Tambahkan kunci API berikut di `.env` untuk mengaktifkan ekstraksi OCR Vision dan ringkasan eksekutif Google Gemini secara live (jika kosong, sistem otomatis menggunakan fallback engine lokal):

```env
GOOGLE_VISION_API_KEY=your_google_vision_api_key
GEMINI_API_KEY=your_gemini_api_key
```

## Akun Pengujian Lokal

Saat `APP_ENV=local`, tombol **Quick Login** tersedia di halaman `/login`:
- **Admin**: `admin@lobbyflow.com` / `password`
- **Resepsionis**: `resepsionis@lobbyflow.com` / `password`

## Pengujian Otomatis (Pest)

```bash
php artisan test --compact
```
