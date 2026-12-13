# RoadResQ Web — Provinsi Lampung

Sistem Informasi Pelaporan dan Monitoring Kerusakan Infrastruktur Publik Wilayah **Provinsi Lampung** (15 Kabupaten/Kota & 229 Kecamatan), dibangun berdasarkan dokumen [PRDv1.3.md](./PRDv1.3.md).

## Fitur Utama (MVP Rilis 1)

- **Akses Publik (Tanpa Login):** Daftar & detail laporan terverifikasi (`Diverifikasi`, `Dalam Penanganan`, `Selesai`, tidak diarsipkan) dengan pencarian/filter se-Provinsi Lampung, peta lokasi **Leaflet + OpenStreetMap**, foto awal & penyelesaian, serta **Catatan Perkembangan** publik (tanpa data pribadi pelapor dan tanpa Catatan Internal).
- **Masyarakat:** Registrasi, login, lupa/reset kata sandi, buat laporan **tanpa pemilihan urgensi**, peta interaktif **Leaflet + OpenStreetMap** yang langsung memusat ke lokasi pengguna saat ini (seperti Google Maps) via HTML5 Geolocation API + **Nominatim** reverse geocoding ke Kabupaten/Kota & Kecamatan Provinsi Lampung (dengan fallback dropdown manual), unggah **1–15 foto awal** (JPEG/WebP, maks 1 MB/foto, hapus EXIF otomatis), pantau riwayat, serta batalkan sebelum verifikasi.
- **Pegawai Dinas:** Menerima **notifikasi dalam aplikasi & email** saat laporan baru masuk, **menentukan & mengubah tingkat urgensi** secara eksklusif (`Rendah`, `Sedang`, `Tinggi`, `Darurat`), mendapatkan **rekomendasi otomatis Pengawas Lapangan sesuai kecamatan lokasi** dengan opsi **"Ubah Pengawas Kecamatan"**, mengalihkan penugasan (1 laporan = 1 Pengawas aktif), serta ekspor rekapitulasi global **PDF & XLSX**.
- **Pengawas Lapangan (Per Kecamatan Lampung):** Ruang kerja internal ketat hanya pada laporan yang ditugaskan (`ended_at IS NULL`), melihat tingkat urgensi dari Pegawai Dinas (hanya-baca), verifikasi/tolak dengan alasan wajib, pembaruan status + **Catatan Perkembangan** & **Catatan Internal**, unggah **1–15 foto penyelesaian** (terpisah dari kuota foto awal), serta ekspor **PDF & XLSX** khusus tugasnya.
- **Super Admin:** Laporan agregat tingkat sistem se-Provinsi Lampung (tampilan layar), manajemen pengguna & pemetaan kecamatan Pengawas Lapangan, master data 15 Kabupaten/Kota & 229 Kecamatan Lampung, manajemen kategori infrastruktur & jenis kerusakan, indeks arsip non-privat khusus status final (`Selesai`, `Ditolak`, `Dibatalkan`) dengan alasan wajib (tanpa hapus permanen), monitoring `Email Notification Logs` + retry manual, serta konfigurasi sistem.

## Akun Demo Hasil Seeder

Semua akun demo menggunakan kata sandi: `password123`

| Role | Email | Keterangan |
|---|---|---|
| Super Admin | `admin@roadresq.lampung.local` | Kelola sistem, wilayah, akun, kategori, arsip |
| Pegawai Dinas | `dinas@roadresq.lampung.local` | Tinjau laporan baru, tentukan urgensi, tugaskan pengawas |
| Pengawas Lapangan | `pengawas.kedaton@roadresq.lampung.local` | Pengawas Kecamatan Kedaton (tersedia juga 41 kecamatan lain di Lampung, mis. `pengawas.rajabasa@...`, `pengawas.natar@...`, `pengawas.metro-pusat@...`, `pengawas.pringsewu@...`) |
| Masyarakat | `warga@roadresq.lampung.local` | Pelapor masyarakat |

## Menjalankan di Lingkungan Lokal (Laragon)

1. Pastikan **PostgreSQL** Laragon berjalan dan database `roadresq_v1` sudah tersedia (konfigurasi di `.env`).
2. Jalankan migrasi & seeder:
   ```powershell
   php artisan migrate:fresh --seed
   php artisan storage:link
   ```
3. Build aset frontend (Tailwind CSS v4 + Leaflet):
   ```powershell
   npm run build
   ```
4. Jalankan queue worker agar email notifikasi terkirim ke **Mailpit** (`127.0.0.1:1025`):
   ```powershell
   php artisan queue:work
   ```
5. Akses web melalui Laragon virtual host `http://roadresq-v1.test` atau jalankan `php artisan serve`.
6. Jalankan pengujian otomatis:
   ```powershell
   php artisan test
   ```

> **Catatan Docker & Mailpit:** Aplikasi ini sudah dirancang **Docker-ready** (seluruh konfigurasi via `.env`). Proses containerisasi Docker/Docker Compose (termasuk container Mailpit di port SMTP `1025` dan Web UI `8025`) dapat disusun manual sesuai kebutuhan deployment Anda.
