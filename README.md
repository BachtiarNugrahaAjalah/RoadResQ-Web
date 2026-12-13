# RoadResQ Web — Provinsi Lampung (Dockerized)

Sistem Informasi Pelaporan dan Monitoring Kerusakan Infrastruktur Publik Wilayah **Provinsi Lampung** (15 Kabupaten/Kota & 229 Kecamatan) — Proyek UAP Praktikum Cloud Computing Universitas Lampung.

## Fitur Utama

- **Akses Publik (Tanpa Login):** Daftar & detail laporan terverifikasi (`Diverifikasi`, `Dalam Penanganan`, `Selesai`, non-arsip) dengan peta lokasi **Leaflet + OpenStreetMap**, foto awal & penyelesaian, serta **Catatan Perkembangan** publik tanpa data pribadi pelapor maupun catatan internal.
- **Masyarakat:** Registrasi/login/reset sandi, buat laporan tanpa input urgensi, peta interaktif **Leaflet + OpenStreetMap** yang langsung memusat ke lokasi GPS saat ini + **Nominatim** reverse geocoding ke Kabupaten/Kota & Kecamatan Provinsi Lampung, unggah **1–15 foto awal** (JPEG/WebP, maks 1 MB/foto, hapus EXIF otomatis), dan batalkan sebelum verifikasi.
- **Pegawai Dinas:** Notifikasi in-app & email saat laporan baru masuk, **penentuan & perubahan tingkat urgensi eksklusif** (`Rendah`, `Sedang`, `Tinggi`, `Darurat`), **rekomendasi otomatis Pengawas Lapangan sesuai kecamatan lokasi** dengan opsi ubah kecamatan, pengalihan tugas, serta ekspor global **PDF & XLSX**.
- **Pengawas Lapangan (Per Kecamatan Lampung):** Ruang kerja internal hanya untuk laporan ditugaskan (`ended_at IS NULL`), melihat urgensi dari Dinas (hanya-baca), verifikasi/tolak (alasan wajib), perbarui status + **Catatan Perkembangan** & **Catatan Internal**, unggah **1–15 foto penyelesaian**, serta ekspor **PDF & XLSX** khusus tugasnya.
- **Super Admin:** Laporan agregat sistem se-Provinsi Lampung, manajemen pengguna & pemetaan kecamatan Pengawas, master 15 Kabupaten/Kota & 229 Kecamatan Lampung, kategori berjenjang, indeks arsip non-privat khusus status final (`Selesai`, `Ditolak`, `Dibatalkan`) dengan alasan wajib, monitoring log email + retry manual, dan konfigurasi sistem.

## Arsitektur Docker (Multi-Container)

Proyek ini dikemas menggunakan **Multi-Stage `Dockerfile`** (`assets`, `app`, `nginx`) dan **`compose.yaml`** dengan 5 container:

| Service | Image / Target | Fungsi | Port Host |
|---|---|---|---|
| `nginx` | `Dockerfile` (`target: nginx`) | Reverse proxy & penyaji aset statis/foto | `8080:80` |
| `app` | `Dockerfile` (`target: app`) | Aplikasi Laravel (PHP 8.3-FPM + GD JPEG/WebP + PostgreSQL) | Internal `9000` |
| `worker` | `Dockerfile` (`target: app`) | Laravel Queue Worker (`queue:work`) untuk antrean email | Internal |
| `postgres` | `postgres:16-alpine` | Database PostgreSQL dengan persistent volume `pgdata` + healthcheck | Internal `5432` |
| `mailpit` | `axllent/mailpit:latest` | Server SMTP lokal (`1025`) & Web UI penangkap email notifikasi | `8025:8025` |

## Cara Menjalankan Aplikasi Menggunakan Docker

### Prasyarat
- **Docker** dan **Docker Compose** (Docker Desktop aktif).

### Langkah Menjalankan
1. Clone repository ini:
   ```bash
   git clone <URL_REPO_GITHUB_KALIAN>
   cd RoadResQ-Web
   ```
2. Build image dan jalankan seluruh container:
   ```bash
   docker compose up -d --build
   ```
   *(Migrasi database berjalan otomatis melalui `docker/entrypoint.sh` setelah container PostgreSQL berstatus `healthy`.)*
3. Pastikan seluruh container berjalan:
   ```bash
   docker compose ps
   ```
4. Jalankan seeder data awal (15 Kab/Kota & 229 Kecamatan Provinsi Lampung, kategori, dan akun demo):
   ```bash
   docker compose exec app php artisan db:seed
   ```
5. Akses melalui browser:
   - **Aplikasi Web RoadResQ:** `http://localhost:8080`
   - **Mailpit Web UI (Notifikasi Email):** `http://localhost:8025`

### Menghentikan & Menguji Persistensi Data
```bash
# Menghentikan & menghapus container (volume pgdata & storage_public tetap aman)
docker compose down

# Menjalankan kembali container — seluruh data laporan & foto tetap tersedia
docker compose up -d

# (Opsional) Hapus beserta seluruh volume data
docker compose down -v
```

## Akun Demo Hasil Seeder

Semua akun demo menggunakan kata sandi: `password123`

| Role | Email | Keterangan |
|---|---|---|
| Super Admin | `admin@roadresq.lampung.local` | Kelola sistem, wilayah, akun, kategori, arsip |
| Pegawai Dinas | `dinas@roadresq.lampung.local` | Tinjau laporan baru, tentukan urgensi, tugaskan pengawas |
| Pengawas Lapangan | `pengawas.kedaton@roadresq.lampung.local` | Pengawas Kecamatan Kedaton *(tersedia juga 41 kecamatan lain di Lampung, mis. `pengawas.rajabasa@...`, `pengawas.natar@...`, `pengawas.metro-pusat@...`)* |
| Masyarakat | `warga@roadresq.lampung.local` | Pelapor masyarakat |
