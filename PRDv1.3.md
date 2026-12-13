# Product Requirements Document (PRD)
# RoadResQ Web

**Nama Produk:** RoadResQ Web  
**Deskripsi:** Sistem Informasi Pelaporan dan Monitoring Kerusakan Infrastruktur Publik Wilayah Provinsi Lampung  
**Versi Dokumen:** 1.3 (Revisi Final)  
**Status:** Draft 1.3 — cakupan Provinsi Lampung per kecamatan, penetapan urgensi eksklusif oleh Pegawai Dinas, notifikasi laporan baru ke Pegawai Dinas, rekomendasi otomatis Pengawas Lapangan berbasis kecamatan (1 pengawas aktif per laporan) dengan opsi ubah kecamatan, peta interaktif Leaflet + OpenStreetMap + Nominatim (auto-center lokasi pengguna), email lokal Mailpit, dan fokus pengembangan web terlebih dahulu (Docker manual)  
**Platform:** Web Application (Responsive)  
**Target Deployment:** Aplikasi Web Docker-Ready (fokus pengembangan aplikasi web terlebih dahulu; proses containerisasi Docker & Docker Compose dikerjakan manual oleh pemilik proyek)  
**Bahasa Antarmuka:** Bahasa Indonesia  

---

## 1. Ringkasan Produk

RoadResQ Web adalah sistem informasi berbasis web untuk pelaporan dan monitoring kerusakan infrastruktur publik yang mencakup **seluruh wilayah Provinsi Lampung** (terdiri dari seluruh Kabupaten/Kota dan Kecamatan di Provinsi Lampung yang dikelola sebagai master data wilayah). Sistem tidak dirancang untuk cakupan lintas provinsi/nasional pada versi ini.

Masyarakat dapat membuat laporan setelah login. Setiap laporan wajib memiliki koordinat lokasi yang dapat dipilih melalui peta interaktif **Leaflet + OpenStreetMap** — saat peta muncul, tampilan **langsung memusat ke koordinat lokasi pengguna saat ini (seperti Google Maps)** melalui HTML5 Geolocation API (dengan fallback ke titik pusat Provinsi Lampung jika izin lokasi tidak tersedia) dan pengguna dapat mengklik atau menggeser pin untuk menentukan titik kejadian secara akurat. Dari koordinat tersebut, sistem menggunakan **Nominatim (reverse geocoding)** untuk mendeteksi **Kabupaten/Kota dan Kecamatan di Provinsi Lampung** secara otomatis dengan opsi koreksi/pilihan dropdown manual sebagai cadangan, sedangkan alamat atau keterangan lokasi manual bersifat opsional. Laporan dari masyarakat mencakup kategori infrastruktur, jenis kerusakan, judul, deskripsi, lokasi, dan foto awal — **pelapor tidak memilih tingkat urgensi**. Format foto yang diterima adalah JPEG dan WebP, **minimal 1 dan maksimal 15 foto awal** per laporan, dengan ukuran maksimal 1 MB per foto. Foto penyelesaian wajib diunggah sebelum laporan dinyatakan selesai dengan ketentuan **minimal 1 dan maksimal 15 foto penyelesaian**, dihitung terpisah dari kuota foto awal, dan setiap berkas tetap dibatasi maksimal 1 MB.

Sistem memiliki empat role internal: **Masyarakat**, **Pengawas Lapangan**, **Pegawai Dinas**, dan **Super Admin**.

- Saat laporan baru dikirim oleh Masyarakat, sistem langsung mengirimkan **notifikasi dalam aplikasi dan email kepada Pegawai Dinas**.
- **Pegawai Dinas** meninjau laporan baru tersebut, lalu **menentukan tingkat urgensi** (**Rendah**, **Sedang**, **Tinggi**, atau **Darurat**) sekaligus menetapkan **1 Pengawas Lapangan** untuk menangani laporan. Hanya Pegawai Dinas yang berwenang menentukan maupun mengubah tingkat urgensi; tingkat urgensi tersebut diteruskan dan ditampilkan kepada Pengawas Lapangan.
- **Pengawas Lapangan** dibagi berdasarkan lingkup wilayah **per Kecamatan di Provinsi Lampung** (bukan penomoran generik seperti Pengawas 1, 2, 3). Berdasarkan lokasi/kecamatan laporan yang dimasukkan pelapor, sistem **secara otomatis merekomendasikan Pengawas Lapangan di kecamatan tersebut** sehingga Pegawai Dinas tidak perlu mencari secara manual. Meski sudah tersedia rekomendasi otomatis, Pegawai Dinas tetap diberi **opsi untuk mengubah/memilih Pengawas Lapangan dari kecamatan lain** apabila diperlukan (misalnya lokasi perbatasan atau pengalihan tugas).
- **Satu laporan ditangani oleh 1 Pengawas Lapangan aktif** pada satu waktu. Pengawas Lapangan hanya dapat mengelola laporan yang ditugaskan kepadanya di ruang kerja internal; ia melihat tingkat urgensi yang ditetapkan Pegawai Dinas, memverifikasi atau menolak laporan dengan alasan wajib, memperbarui status, menambahkan **Catatan Perkembangan** (terlihat pelapor/publik) maupun **Catatan Internal**, dan mengunggah foto penyelesaian.

Super Admin berfokus pada pengelolaan sistem (akun, role, pemetaan kecamatan Pengawas Lapangan, master wilayah Provinsi Lampung, kategori, konfigurasi), pengarsipan dan pemulihan laporan berstatus final (**Selesai**, **Ditolak**, atau **Dibatalkan**) dengan alasan wajib, serta akses terhadap laporan agregat tingkat sistem. Super Admin tidak menjalankan proses operasional penugasan, penentuan urgensi, verifikasi, atau penanganan laporan. Pengarsipan bukan penghapusan permanen.

Laporan hanya dapat dilihat publik tanpa login setelah melewati verifikasi (status **Diverifikasi**, **Dalam Penanganan**, dan **Selesai**) dan selama tidak diarsipkan. Tampilan publik tidak menampilkan data pribadi pelapor (nama maupun email) atau catatan internal. Perubahan status menghasilkan notifikasi dalam aplikasi dan email kepada pelapor; perubahan urgensi oleh Pegawai Dinas menghasilkan notifikasi dalam aplikasi kepada pelapor dan Pengawas Lapangan yang ditugaskan. Saat Pengawas Lapangan mendapat penugasan baru, dialihkan penugasannya, atau laporan yang ditugaskan dibatalkan pelapor, sistem mengirim notifikasi kepada Pengawas Lapangan tersebut.

Sistem wajib menyediakan rekapitulasi PDF dan XLSX. Pengawas Lapangan hanya dapat mengekspor laporan yang ditugaskan kepadanya; Pegawai Dinas dapat mengekspor seluruh laporan di Provinsi Lampung; Super Admin mengakses ringkasan/agregasi tingkat sistem di layar, bukan ekspor global detail seluruh laporan. Pengujian pengiriman email pada lingkungan lokal menggunakan **Mailpit** (SMTP lokal melalui konfigurasi `.env`). Rancangan fase saat ini difokuskan pada pengembangan aplikasi web terlebih dahulu dengan arsitektur yang **Docker-ready**, sementara proses containerisasi Docker dan Docker Compose (termasuk container Mailpit) dikerjakan secara manual oleh pemilik proyek.

RoadResQ Web berfokus pada **monitoring laporan dan proses tindak lanjut**, bukan pemantauan kondisi fisik infrastruktur secara otomatis melalui sensor atau perangkat IoT.

---

## 2. Latar Belakang dan Permasalahan

Pelaporan kerusakan infrastruktur publik di wilayah Provinsi Lampung dapat tersebar melalui berbagai saluran dan tidak selalu terdokumentasi dalam format yang seragam. Kondisi tersebut berpotensi menyebabkan laporan sulit dilacak, informasi lokasi atau bukti kerusakan tidak lengkap, penentuan prioritas tidak terukur, proses distribusi tugas ke pengawas wilayah berjalan lambat, dan masyarakat kesulitan mengetahui tindak lanjut laporannya.

Dari sisi pengelola dinas, laporan yang tidak terpusat menyulitkan proses pencarian, pengelompokan per kabupaten/kota dan kecamatan, penentuan tingkat urgensi yang objektif, penugasan ke pengawas kecamatan yang tepat, serta pemantauan status penanganan. Diperlukan suatu sistem yang menyatukan proses pelaporan dan pengelolaan laporan dalam satu alur yang dapat ditelusuri.

### 2.1 Masalah yang Ingin Diselesaikan

1. Masyarakat belum memiliki satu kanal digital terstruktur untuk melaporkan beragam kerusakan infrastruktur publik di Provinsi Lampung.
2. Informasi laporan, seperti kategori, lokasi (koordinat dan kecamatan), deskripsi, dan foto, dapat diterima dalam format yang tidak seragam.
3. Penentuan tingkat urgensi sering kali tidak objektif bila diserahkan ke pelapor; diperlukan peninjauan dan penetapan urgensi secara terpusat oleh Pegawai Dinas.
4. Pegawai Dinas membutuhkan pemberitahuan segera saat laporan masuk serta rekomendasi otomatis Pengawas Lapangan sesuai kecamatan lokasi agar tidak perlu mencari petugas secara manual.
5. Pengawas Lapangan per kecamatan membutuhkan sarana untuk memeriksa, memverifikasi, dan memperbarui tindak lanjut laporan yang ditugaskan kepadanya sesuai urgensi yang ditetapkan dinas.
6. Masyarakat membutuhkan informasi status, alasan keputusan, dan riwayat perkembangan laporan secara transparan.
7. Pengelola membutuhkan ringkasan statistik dan rekapitulasi lintas kabupaten/kota dan kecamatan untuk membantu monitoring.

---

## 3. Visi Produk

Menjadi platform pelaporan dan monitoring kerusakan infrastruktur publik Provinsi Lampung yang mudah diakses, terstruktur, cepat didistribusikan ke pengawas wilayah, transparan, dan membantu proses tindak lanjut laporan.

---

## 4. Tujuan Produk

### 4.1 Tujuan Utama

- Memudahkan masyarakat menyampaikan laporan kerusakan infrastruktur publik di Provinsi Lampung.
- Menyediakan data laporan yang terstruktur, terdokumentasi, dan terpetakan hingga tingkat kecamatan.
- Mempercepat respons Pegawai Dinas melalui notifikasi laporan baru, penetapan urgensi terpusat, dan rekomendasi otomatis Pengawas Lapangan berdasarkan kecamatan lokasi.
- Membantu Pengawas Lapangan per kecamatan melakukan verifikasi dan memperbarui perkembangan penanganan laporan yang ditugaskan.
- Memberikan transparansi kepada masyarakat melalui informasi status, catatan perkembangan, dan riwayat laporan.
- Membantu pengelola memantau laporan berdasarkan wilayah (kabupaten/kota dan kecamatan), status, kategori, dan urgensi.

### 4.2 Indikator Keberhasilan Produk

Indikator berikut merupakan target evaluasi produk. Nilai target numeriknya perlu ditentukan setelah pengujian awal.

| Indikator | Cara Pengukuran | Target Awal |
|---|---|---|
| Keberhasilan pengiriman laporan | Persentase laporan valid yang berhasil tersimpan | Ditentukan saat pengujian |
| Kelengkapan data laporan | Persentase laporan dengan seluruh kolom wajib terisi (termasuk koordinat & kecamatan) | 100% untuk validasi formulir |
| Akurasi rekomendasi pengawas kecamatan | Persentase rekomendasi otomatis yang cocok dengan kecamatan lokasi laporan | 100% untuk kecamatan yang memiliki pengawas aktif |
| Keberhasilan alur status & urgensi | Persentase perubahan status dan urgensi yang tercatat dalam histori | 100% |
| Pemisahan hak akses | Hasil pengujian akses untuk setiap role | Seluruh skenario akses sesuai matriks izin |
| Perlindungan data privat | Pengujian respons endpoint publik dan arsip | 0 kebocoran data pribadi dan catatan internal |
| Persistensi data | Pemeriksaan konsistensi data di PostgreSQL dan penyimpanan file (serta kesiapan persistent volume saat containerisasi Docker) | Data tetap tersedia dan konsisten |
| Responsivitas | Pengujian halaman pada desktop dan smartphone | Halaman inti dapat digunakan pada kedua ukuran layar |

---

## 5. Pengguna dan Persona

RoadResQ Web memiliki empat role internal terautentikasi serta pengunjung publik yang tidak perlu login untuk melihat laporan yang telah lolos verifikasi.

### 5.1 Pengunjung Publik

**Kebutuhan:**
- Melihat daftar laporan terverifikasi (status **Diverifikasi**, **Dalam Penanganan**, dan **Selesai**) yang tidak diarsipkan, lengkap dengan pencarian dan filter (termasuk filter Kabupaten/Kota dan Kecamatan di Provinsi Lampung).
- Membuka detail laporan publik, melihat status, tingkat urgensi yang ditetapkan dinas, lokasi/kecamatan, foto awal, foto penyelesaian (bila tersedia), serta catatan perkembangan publik.
- Tidak perlu membuat akun atau login hanya untuk melihat laporan publik.

**Batas akses:** Pengunjung publik tidak dapat membuat laporan, melihat data pribadi pelapor (nama/email), melihat catatan internal, atau mengakses fitur pengelolaan. Laporan berstatus **Menunggu Verifikasi**, **Ditolak**, **Dibatalkan**, atau yang **diarsipkan** tidak ditampilkan pada halaman publik.

### 5.2 Masyarakat

**Kebutuhan:**
- Membuat akun, masuk, dan melakukan reset kata sandi jika lupa.
- Menyampaikan laporan kerusakan dengan kategori infrastruktur, jenis kerusakan, judul, deskripsi, lokasi melalui peta interaktif Leaflet + OpenStreetMap (langsung memusat ke lokasi pengguna saat ini + deteksi otomatis Kabupaten/Kota & Kecamatan via Nominatim + opsi koreksi manual), alamat opsional, dan minimal 1 foto awal — **tanpa perlu menentukan tingkat urgensi**.
- Melihat, mencari, dan memfilter daftar laporan miliknya.
- Membatalkan laporan miliknya selama status masih **Menunggu Verifikasi** (laporan yang sudah dikirim tidak dapat diedit; apabila terdapat kesalahan sebelum verifikasi, pelapor dapat membatalkan lalu membuat laporan baru).
- Mengetahui status, tingkat urgensi yang ditetapkan Pegawai Dinas, alasan perubahan urgensi, catatan perkembangan, alasan penolakan (bila ditolak), serta riwayat laporan miliknya melalui aplikasi dan menerima email saat status berubah.

**Batas akses:** Masyarakat tidak memilih atau mengubah tingkat urgensi, tidak dapat melihat catatan internal, dan tidak dapat mengelola laporan milik orang lain.

**Tujuan pengguna:** Menyampaikan laporan dengan mudah dan cepat tanpa bingung menentukan urgensi teknis, serta memperoleh informasi tindak lanjut yang transparan.

### 5.3 Pegawai Dinas

**Kebutuhan:**
- Menerima **notifikasi dalam aplikasi dan email** segera ketika laporan baru masuk dari masyarakat.
- Melihat daftar laporan global se-Provinsi Lampung lintas kabupaten/kota dan kecamatan beserta pencarian dan filter untuk mengoordinasikan tindak lanjut.
- Meninjau detail laporan baru masuk dan **menentukan tingkat urgensi** (**Rendah**, **Sedang**, **Tinggi**, atau **Darurat**).
- Menetapkan **1 Pengawas Lapangan** pada laporan dengan memanfaatkan **rekomendasi otomatis Pengawas Lapangan sesuai kecamatan lokasi laporan** (tanpa perlu mencari manual), namun tetap memiliki **opsi untuk mengubah/memilih Pengawas Lapangan dari kecamatan lain** bila diperlukan.
- Mengalihkan/mengganti Pengawas Lapangan atau **mengubah tingkat urgensi** (dengan alasan wajib) selama laporan belum berstatus final.
- Melihat status penugasan, catatan internal, dan cakupan laporan secara global.
- Mengekspor rekapitulasi PDF dan XLSX yang mencakup seluruh laporan di wilayah Provinsi Lampung.

**Batas akses:** Pegawai Dinas berwenang penuh atas penentuan/perubahan urgensi, penugasan pengawas, dan rekapitulasi global, tetapi tidak melakukan verifikasi, penolakan, pembaruan status penanganan lapangan, unggah foto penyelesaian, maupun pengarsipan/pemulihan laporan.

**Tujuan pengguna:** Menilai urgensi laporan secara objektif, mendistribusikan laporan secara cepat ke Pengawas Lapangan kecamatan yang tepat, dan memperoleh rekapitulasi menyeluruh tingkat Provinsi Lampung.

### 5.4 Pengawas Lapangan

**Kebutuhan:**
- Memiliki lingkup wilayah kerja yang jelas **per Kecamatan di Provinsi Lampung** (bukan penomoran Pengawas 1, 2, 3).
- Melihat dan menangani pada ruang kerja internalnya hanya laporan yang memiliki penugasan melekat kepadanya (termasuk laporan yang telah ia selesaikan atau tolak selama penugasannya tidak dialihkan/dicabut).
- Menerima dan melihat **tingkat urgensi yang telah ditetapkan oleh Pegawai Dinas** sebagai acuan prioritas kerja di lapangan.
- Memeriksa detail, koordinat, kecamatan, dan foto laporan.
- Memverifikasi atau menolak laporan dengan alasan wajib.
- Memperbarui status, menambahkan **Catatan Perkembangan** (terlihat oleh pelapor dan publik) serta **Catatan Internal** (hanya terlihat oleh Pengawas Lapangan yang ditugaskan dan Pegawai Dinas), serta mengunggah foto penyelesaian.
- Mengekspor rekapitulasi PDF dan XLSX yang hanya mencakup laporan yang ditugaskan kepadanya.
- Menerima notifikasi dalam aplikasi dan email ketika memperoleh penugasan baru (lengkap dengan info tingkat urgensi dan kecamatan), ketika penugasan dialihkan, atau ketika laporan yang ditugaskan dibatalkan pelapor, serta notifikasi dalam aplikasi bila Pegawai Dinas mengubah urgensi laporannya.

**Batas akses:** Pengawas Lapangan **tidak dapat menentukan atau mengubah tingkat urgensi** (hanya menerima dan melihat urgensi dari Pegawai Dinas). Pembatasan ruang kerja internal Pengawas Lapangan wajib diterapkan di backend; meskipun secara teknis ia tetap dapat membuka halaman publik seperti pengunjung biasa (hanya melihat atribut publik), ia tidak dapat membuka detail internal, catatan internal, aksi penanganan, atau ekspor atas laporan yang tidak ditugaskan kepadanya.

**Tujuan pengguna:** Menangani laporan di wilayah kecamatannya (atau penugasan alihan dari dinas) sesuai prioritas urgensi yang ditetapkan Pegawai Dinas dan mendokumentasikan setiap proses.

### 5.5 Super Admin

**Kebutuhan:**
- Mengelola akun pengguna, status aktif akun, role, serta **pemetaan wilayah Kecamatan untuk setiap akun Pengawas Lapangan**.
- Mengelola master data wilayah Provinsi Lampung (**Kabupaten/Kota** dan **Kecamatan**).
- Mengelola kategori infrastruktur dan jenis kerusakan.
- Mengelola konfigurasi sistem.
- Melihat indeks administrasi laporan final untuk keperluan pengarsipan dan pemulihan laporan dengan alasan wajib.
- Mengakses laporan agregat tingkat sistem untuk melihat ringkasan operasional dan kondisi data se-Provinsi Lampung.

**Batas akses:** Super Admin tidak memverifikasi, menolak, menentukan/mengubah urgensi, menugaskan Pengawas Lapangan, atau memperbarui status penanganan. Akses daftar laporan pada halaman arsip dibatasi hanya pada metadata indeks non-privat (nomor laporan, judul, wilayah kabupaten/kota & kecamatan, kategori, status final, tanggal, status arsip) tanpa data pribadi pelapor dan tanpa catatan internal. Super Admin tidak memiliki fungsi ekspor global seluruh detail laporan.

**Tujuan pengguna:** Menjaga konfigurasi, akun, pemetaan pengawas kecamatan, data referensi wilayah/kategori, dan administrasi arsip sistem tanpa mengambil alih pekerjaan dinas atau lapangan.

---

## 6. Ruang Lingkup Produk

### 6.1 In-Scope — Versi MVP

MVP (Minimum Viable Product) mencakup fungsi-fungsi inti berikut:

1. Cakupan wilayah **seluruh Provinsi Lampung** dengan master data berjenjang **Kabupaten/Kota** dan **Kecamatan** yang dikelola Super Admin.
2. Akses publik tanpa login untuk melihat daftar dan detail laporan yang telah melewati verifikasi (**Diverifikasi**, **Dalam Penanganan**, **Selesai**) dan tidak diarsipkan, dengan penyamaran data pribadi pelapor serta catatan internal.
3. Registrasi dan autentikasi masyarakat, autentikasi role internal, serta fitur lupa/reset kata sandi.
4. Empat role internal: Masyarakat, Pengawas Lapangan (terpetakan per Kecamatan di Provinsi Lampung), Pegawai Dinas, dan Super Admin.
5. Pembuatan laporan kerusakan infrastruktur oleh Masyarakat **tanpa kolom tingkat urgensi**, dilengkapi peta interaktif **Leaflet + OpenStreetMap** yang langsung memusat ke koordinat lokasi pengguna saat ini (seperti Google Maps) via HTML5 Geolocation API (dengan fallback titik pusat Provinsi Lampung), pemilihan titik lokasi via klik/geser pin atau input koordinat manual, deteksi otomatis Kabupaten/Kota & Kecamatan melalui **Nominatim** dengan dropdown koreksi/cadangan wajib, serta alamat/keterangan lokasi manual opsional. Halaman detail laporan juga menampilkan peta titik lokasi kejadian.
6. Pemilihan kategori infrastruktur dan jenis kerusakan secara berjenjang.
7. Unggah foto awal berformat JPEG atau WebP, **minimal 1 dan maksimal 15 foto awal** per laporan, ukuran maksimal 1 MB per foto, dengan penghapusan metadata EXIF.
8. Pembatalan laporan oleh pelapor selama status masih **Menunggu Verifikasi** (tanpa fitur edit setelah kirim).
9. **Notifikasi dalam aplikasi dan email kepada Pegawai Dinas** segera setelah laporan baru masuk dari masyarakat.
10. **Penentuan dan perubahan tingkat urgensi eksklusif oleh Pegawai Dinas** (skala: **Rendah**, **Sedang**, **Tinggi**, **Darurat**); tingkat urgensi diteruskan ke Pengawas Lapangan dan perubahan urgensi di kemudian hari wajib menyertakan alasan serta tersimpan pada histori.
11. **Penugasan 1 Pengawas Lapangan aktif per laporan oleh Pegawai Dinas** dengan **rekomendasi otomatis Pengawas Lapangan berdasarkan kecamatan lokasi laporan**, sekaligus menyediakan **opsi manual untuk mengubah/memilih Pengawas Lapangan dari kecamatan lain** dan mengalihkan penugasan bila diperlukan.
12. Pembatasan akses ruang kerja internal Pengawas Lapangan hanya pada laporan yang memiliki penugasan melekat (`ended_at IS NULL`) kepadanya.
13. Notifikasi dalam aplikasi dan email kepada Pengawas Lapangan saat mendapat penugasan baru (mencantumkan tingkat urgensi & kecamatan), saat penugasan dialihkan, atau saat laporan yang ditugaskan dibatalkan pelapor; serta notifikasi dalam aplikasi saat Pegawai Dinas mengubah urgensi laporannya.
14. Verifikasi atau penolakan laporan oleh Pengawas Lapangan dengan alasan penolakan wajib (terlihat oleh pelapor).
15. Pembaruan status, penambahan **Catatan Perkembangan** (terlihat pelapor/publik) dan **Catatan Internal** (khusus internal), serta histori aktivitas lengkap.
16. Foto penyelesaian wajib sebelum laporan dinyatakan **Selesai**: **minimal 1 dan maksimal 15 foto penyelesaian** (JPEG/WebP, maks 1 MB per foto, penghapusan EXIF), dihitung terpisah dari kuota foto awal.
17. Notifikasi dalam aplikasi dan email kepada pelapor ketika status laporan berubah, serta notifikasi dalam aplikasi ketika tingkat urgensi ditetapkan atau diubah oleh Pegawai Dinas.
18. Dashboard ringkas sesuai cakupan akses masing-masing role.
19. Pengelolaan akun, status aktif akun, role, pemetaan kecamatan Pengawas Lapangan, master wilayah Provinsi Lampung, kategori, dan konfigurasi sistem oleh Super Admin.
20. Pengarsipan (khusus status final: **Selesai**, **Ditolak**, **Dibatalkan**) dan pemulihan laporan dari arsip hanya oleh Super Admin dengan alasan wajib, tanpa penghapusan permanen.
21. Pencarian dan filter laporan (termasuk filter Kabupaten/Kota dan Kecamatan) sesuai cakupan akses masing-masing role, termasuk pengunjung publik dan masyarakat.
22. Ekspor rekapitulasi PDF dan XLSX dengan cakupan: laporan yang ditugaskan untuk Pengawas Lapangan; seluruh laporan Provinsi Lampung untuk Pegawai Dinas.
23. Laporan agregat tingkat sistem (tampilan layar) untuk Super Admin.
24. Aplikasi web dibangun secara **Docker-ready** (konfigurasi penuh via `.env`, penyimpanan persisten terstruktur, antrean/retry pengiriman email melalui Laravel Queue, serta pengujian email lokal menggunakan **Mailpit**). Proses containerisasi Docker dan Docker Compose dikerjakan secara manual oleh pemilik proyek secara terpisah dari fase pengembangan kode web inti.

### 6.2 In-Scope — Pengembangan Setelah MVP

Fitur berikut dapat ditingkatkan setelah alur inti berjalan stabil:

- Peta persebaran agregat seluruh laporan se-Provinsi Lampung (clustering marker dan filter wilayah langsung di atas peta Leaflet + OpenStreetMap).
- Validasi geofence poligon penuh batas Provinsi Lampung dan setiap kecamatan untuk akurasi deteksi otomatis yang lebih tinggi.
- Statistik, grafik tren per kabupaten/kota dan kecamatan, serta analisis historis yang lebih lengkap.
- Pengayaan template PDF/XLSX dan opsi kustomisasi kolom rekapitulasi.
- Log aktivitas administratif yang lebih luas (audit seluruh perubahan konfigurasi dan akun).
- Verifikasi email wajib saat registrasi masyarakat (jika kebijakan operasional memerlukannya).

### 6.3 Out-of-Scope — Versi Awal

Fitur berikut tidak menjadi bagian dari versi awal:

- Penggunaan sistem di luar wilayah Provinsi Lampung (multi-provinsi/nasional).
- Penugasan banyak Pengawas Lapangan secara bersamaan pada satu laporan (multi-assignee).
- Pemilihan atau perubahan tingkat urgensi oleh Masyarakat maupun Pengawas Lapangan.
- Deteksi kerusakan otomatis menggunakan AI atau computer vision.
- Pemantauan kondisi infrastruktur melalui IoT atau sensor.
- Integrasi langsung dengan sistem pemerintahan atau instansi eksternal.
- Aplikasi mobile native Android atau iOS.
- Notifikasi otomatis melalui WhatsApp atau SMS.
- Penentuan keputusan perbaikan atau alokasi anggaran secara otomatis.
- Edit isi laporan oleh pelapor setelah laporan dikirim.

### 6.4 Asumsi dan Ketentuan Teknis

- Cakupan wilayah sistem adalah **seluruh Provinsi Lampung** (terstruktur berjenjang: Kabupaten/Kota -> Kecamatan).
- Setiap Pengawas Lapangan dipetakan ke lingkup wilayah **Kecamatan di Provinsi Lampung** (bukan penomoran Pengawas 1, 2, 3).
- Setiap laporan ditangani oleh **maksimal 1 Pengawas Lapangan aktif** pada satu waktu (`ended_at IS NULL`). Jika Pegawai Dinas mengalihkan laporan ke Pengawas Lapangan kecamatan lain, penugasan lama diakhiri (`ended_at` terisi) dan penugasan baru dibuat sehingga histori tetap utuh.
- Penugasan yang tidak dialihkan/dicabut tetap melekat pada Pengawas Lapangan meskipun laporan mencapai status **Selesai** atau **Ditolak**, agar Pengawas tetap dapat melihat histori dan mengekspor laporan yang pernah ditanganinya. Penugasan berakhir hanya jika dialihkan/dicabut oleh Pegawai Dinas atau laporan dibatalkan pelapor sebelum verifikasi.
- **Hanya Pegawai Dinas** yang menentukan tingkat urgensi (saat meninjau laporan baru / menetapkan penugasan) dan mengubah tingkat urgensi (selama status belum final, dengan alasan wajib). Masyarakat tidak memilih urgensi saat melapor; Pengawas Lapangan hanya melihat/menerima urgensi yang diteruskan dari Pegawai Dinas.
- Peta interaktif menggunakan **Leaflet + OpenStreetMap** dengan perilaku *auto-center* ke lokasi pengguna saat ini (seperti Google Maps) melalui HTML5 Geolocation API dan fallback ke titik default pusat Provinsi Lampung apabila izin lokasi ditolak/tidak tersedia. Deteksi kecamatan dari koordinat lokasi dilakukan secara otomatis melalui **Nominatim (reverse geocoding)** dan **selalu menyediakan dropdown Kabupaten/Kota -> Kecamatan sebagai cadangan/koreksi manual wajib** di formulir laporan agar laporan tetap dapat dikirim meski layanan Nominatim lambat/tidak terjangkau atau titik berada di perbatasan kecamatan.
- Foto awal wajib minimal 1 dan maksimal 15 foto per laporan. Foto penyelesaian dihitung terpisah dari kuota foto awal, wajib minimal 1 dan maksimal 15 foto sebelum status **Selesai**.
- Semua foto (foto awal maupun foto penyelesaian) berukuran maksimal 1 MB per berkas, hanya menerima format JPEG atau WebP, dan metadata EXIF dihapus saat penyimpanan untuk menjaga privasi.
- Penyimpanan koordinat (`latitude`, `longitude`) tetap bersifat independen dari provider peta agar mudah beralih bila diperlukan di masa depan.
- Pengujian pengiriman email pada lingkungan lokal menggunakan **Mailpit** melalui konfigurasi SMTP pada `.env`. Pengembangan saat ini difokuskan pada aplikasi web terlebih dahulu (desain **Docker-ready**), sedangkan proses pembuatan/pengelolaan Docker & Docker Compose dikerjakan secara manual oleh pemilik proyek.
- Super Admin memperoleh akses terhadap data agregat tingkat sistem dan indeks metadata non-privat untuk operasi arsip/pemulihan laporan berstatus final, bukan hak penanganan laporan.

---

## 7. Jenis Infrastruktur, Kategori Kerusakan, Wilayah, dan Tingkat Urgensi

Sistem harus menggunakan data kategori yang dapat dikelola Super Admin.

| Kategori Infrastruktur Awal | Contoh Jenis Kerusakan |
|---|---|
| Jalan | Berlubang, retak, amblas, permukaan rusak |
| Jembatan | Struktur retak, pagar pengaman rusak, lantai jembatan rusak |
| Drainase | Tersumbat, saluran retak, saluran rusak, aliran tidak lancar |
| Trotoar | Pecah, berlubang, permukaan tidak rata |
| Penerangan Jalan Umum | Lampu mati, tiang rusak, instalasi bermasalah |
| Fasilitas Umum | Kerusakan halte atau fasilitas publik lain yang ditetapkan pengelola |

**Ketentuan pengelolaan kategori:**
- Daftar di atas adalah data awal yang direkomendasikan, bukan daftar permanen. Super Admin dapat menambah, mengubah, atau menonaktifkan kategori infrastruktur dan jenis kerusakan.
- Jenis kerusakan bergantung secara berjenjang pada kategori infrastruktur. Apabila Super Admin menonaktifkan suatu kategori infrastruktur, maka kategori tersebut beserta seluruh jenis kerusakan di bawahnya tidak lagi muncul sebagai pilihan pada formulir laporan baru, tetapi histori laporan lama tetap terjaga utuh.

### 7.1 Struktur Wilayah Provinsi Lampung dan Pembagian Pengawas Kecamatan

- Sistem menyimpan master data seluruh **Kabupaten/Kota** dan **Kecamatan** di **Provinsi Lampung** (dikelola oleh Super Admin melalui data awal/seeding wilayah administrasi Provinsi Lampung dan dapat diperbarui bila terjadi pemekaran wilayah).
- Setiap akun ber-role **Pengawas Lapangan** wajib dipetakan ke satu **Kecamatan** di Provinsi Lampung sebagai lingkup tugasnya (misalnya *Pengawas Kecamatan Kedaton*, *Pengawas Kecamatan Natar*, *Pengawas Kecamatan Metro Pusat*, dan seterusnya — bukan penamaan generik Pengawas 1, 2, 3).
- Saat Pegawai Dinas membuka laporan baru untuk ditugaskan:
  1. Jika kecamatan lokasi laporan memiliki 1 Pengawas Lapangan aktif, sistem **otomatis memilih/merekomendasikan** Pengawas Lapangan tersebut sebagai pilihan utama.
  2. Jika suatu kecamatan kebetulan memiliki lebih dari 1 Pengawas Lapangan aktif (misalnya masa transisi/serah terima), sistem menampilkan pengawas kecamatan tersebut di bagian atas daftar rekomendasi.
  3. Jika kecamatan lokasi laporan belum memiliki Pengawas Lapangan aktif (atau akunnya sedang dinonaktifkan), sistem menampilkan pemberitahuan *"Belum ada Pengawas Lapangan aktif di kecamatan ini"* dan mengarahkan Pegawai Dinas untuk memilih Pengawas Lapangan dari kecamatan lain.
  4. Dalam kondisi apa pun, Pegawai Dinas **selalu memiliki opsi untuk mengubah pilihan rekomendasi** dan menugaskan Pengawas Lapangan dari kecamatan lain (dengan pencatatan audit bahwa pilihan kecamatan diubah secara manual).

### 7.2 Tingkat Urgensi Laporan (Khusus Pegawai Dinas)

Tingkat urgensi **tidak dipilih oleh masyarakat saat melapor** dan **tidak dapat diubah oleh Pengawas Lapangan**. Tingkat urgensi ditentukan secara eksklusif oleh **Pegawai Dinas** setelah meninjau laporan baru, lalu diteruskan kepada Pengawas Lapangan yang ditugaskan:

| Kode | Label Antarmuka | Panduan Indikatif |
|---|---|---|
| `low` | Rendah | Kerusakan ringan yang tidak mengganggu fungsi utama atau keselamatan pengguna |
| `medium` | Sedang | Kerusakan mulai mengganggu kenyamanan/fungsi, perlu dijadwalkan perbaikan |
| `high` | Tinggi | Kerusakan signifikan yang menghambat aktivitas publik atau berisiko menimbulkan bahaya |
| `emergency` | Darurat | Kerusakan parah yang mengancam keselamatan jiwa/akses vital dan membutuhkan penanganan segera |

Sebelum Pegawai Dinas meninjau dan menetapkan tingkat urgensi, status urgensi laporan bernilai kosong (`NULL`) dan ditampilkan di antarmuka pelapor/dinas sebagai **"Belum Ditentukan"**.

---

## 8. Matriks Hak Akses

| Fitur | Pengunjung Publik | Masyarakat | Pengawas Lapangan | Pegawai Dinas | Super Admin |
|---|:---:|:---:|:---:|:---:|:---:|
| Melihat daftar/detail halaman publik (status Diverifikasi, Dalam Penanganan, Selesai; tidak diarsipkan) | ✓ | ✓ | ✓ (data publik saja) | ✓ (data publik saja) | ✓ (data publik saja) |
| Melihat data pribadi pelapor (nama & email) | — | Data sendiri | Laporan yang ditugaskan | Untuk koordinasi penugasan | Hanya di modul manajemen akun (tidak di arsip/agregat) |
| Melihat Catatan Perkembangan, alasan penolakan, & alasan perubahan urgensi | ✓ (laporan terpublikasi) | ✓ (laporan sendiri) | ✓ (laporan yang ditugaskan) | ✓ (daftar global) | — |
| Melihat Catatan Internal | — | — | ✓ (laporan yang ditugaskan) | ✓ (untuk koordinasi penugasan) | — |
| Registrasi akun masyarakat | ✓ | — | — | — | — |
| Login, logout, dan reset/lupa kata sandi | Reset sandi | ✓ | ✓ | ✓ | ✓ |
| Membuat laporan kerusakan (tanpa kolom urgensi; koordinat + kecamatan) | — | ✓ | — | — | — |
| Melihat dan membatalkan laporan sendiri sebelum verifikasi | — | ✓ | — | — | — |
| Melihat ruang kerja daftar/detail laporan yang ditugaskan | — | — | ✓ | — | — |
| Melihat daftar global laporan se-Provinsi Lampung | — | — | — | ✓ | — |
| Menentukan tingkat urgensi awal pada laporan baru | — | — | — | ✓ | — |
| Mengubah tingkat urgensi dengan alasan wajib (selama belum final) | — | — | — | ✓ | — |
| Menetapkan 1 Pengawas Lapangan (dari rekomendasi kecamatan atau ubah ke kecamatan lain) & mengalihkan penugasan | — | — | — | ✓ | — |
| Memverifikasi atau menolak laporan yang ditugaskan (alasan penolakan wajib) | — | — | ✓ | — | — |
| Memperbarui status, Catatan Perkembangan, & Catatan Internal | — | — | ✓ | — | — |
| Mengunggah foto penyelesaian | — | — | ✓ | — | — |
| Melihat histori laporan (status, urgensi, penugasan) | Ringkasan status & catatan perkembangan publik | Histori status, urgensi, & catatan perkembangan laporan sendiri | Histori lengkap laporan yang ditugaskan | Histori lengkap untuk koordinasi global | Histori arsip/pemulihan saja |
| Pencarian dan filter laporan (termasuk Kabupaten/Kota & Kecamatan) | ✓ (laporan publik) | ✓ (laporan sendiri) | ✓ (laporan ditugaskan) | ✓ (daftar global) | ✓ (indeks arsip laporan final) |
| Menerima notifikasi dalam aplikasi | — | Perubahan status & penetapan/perubahan urgensi | Penugasan baru, pengalihan tugas, perubahan urgensi, & pembatalan laporan | Laporan baru masuk & pengawas dinonaktifkan | — |
| Menerima notifikasi email | — | Perubahan status | Penugasan baru (termasuk urgensi), pengalihan tugas, & pembatalan laporan | Laporan baru masuk | — |
| Mengekspor PDF/XLSX laporan yang ditugaskan | — | — | ✓ | — | — |
| Mengekspor PDF/XLSX seluruh laporan se-Provinsi Lampung | — | — | — | ✓ | — |
| Melihat laporan agregat tingkat sistem | — | — | — | Ringkasan koordinasi di dashboard | ✓ (tampilan layar) |
| Melihat indeks laporan final non-privat untuk administrasi arsip | — | — | — | — | ✓ |
| Mengarsipkan (khusus status final) dan memulihkan laporan dengan alasan wajib | — | — | — | — | ✓ |
| Mengelola akun, status aktif akun, role, & pemetaan kecamatan Pengawas Lapangan | — | — | — | — | ✓ |
| Mengelola master wilayah Provinsi Lampung (Kabupaten/Kota & Kecamatan) | — | — | — | — | ✓ |
| Mengelola kategori infrastruktur & jenis kerusakan | — | — | — | — | ✓ |
| Mengelola konfigurasi sistem | — | — | — | — | ✓ |

**Prinsip otorisasi:** Pembatasan ruang kerja internal Pengawas Lapangan terhadap laporan yang ditugaskan wajib diterapkan di backend (middleware/policy/query scoping), bukan hanya menyembunyikan elemen antarmuka. Kewenangan penetapan dan perubahan urgensi wajib dibatasi khusus untuk role Pegawai Dinas di sisi server. Pemisahan payload publik, pelapor, internal, dan indeks arsip Super Admin juga wajib diterapkan pada layer respons backend (DTO/Resource).

---

## 9. Alur Bisnis Utama

### 9.1 Akses Publik

1. Pengunjung membuka RoadResQ Web tanpa login.
2. Pengunjung melihat daftar laporan yang berstatus **Diverifikasi**, **Dalam Penanganan**, atau **Selesai** dan tidak diarsipkan (`archived_at IS NULL`), serta dapat mencari dan memfilter laporan tersebut (termasuk berdasarkan Kabupaten/Kota dan Kecamatan di Provinsi Lampung).
3. Pengunjung membuka detail laporan publik.
4. Sistem menampilkan atribut publik: nomor laporan, kategori infrastruktur, jenis kerusakan, judul, deskripsi, status, tingkat urgensi yang ditetapkan dinas, Kabupaten/Kota, Kecamatan, koordinat/alamat lokasi beserta tampilan peta titik lokasi (Leaflet + OpenStreetMap), foto awal, foto penyelesaian (bila tersedia), serta riwayat status beserta **Catatan Perkembangan** publik.
5. Identitas pelapor (nama dan email), **Catatan Internal**, dan informasi penugasan internal tidak ditampilkan.
6. Laporan berstatus **Menunggu Verifikasi**, **Ditolak**, **Dibatalkan**, atau yang **diarsipkan** tidak ditampilkan pada daftar maupun detail publik.

### 9.2 Alur Pelaporan oleh Masyarakat

1. Masyarakat melakukan registrasi atau login.
2. Masyarakat membuka formulir laporan.
3. Masyarakat memilih kategori infrastruktur dan jenis kerusakan yang aktif.
4. Masyarakat mengisi judul dan deskripsi kerusakan (**tidak ada kolom pemilihan tingkat urgensi pada formulir masyarakat**).
5. Saat formulir terbuka, peta interaktif **Leaflet + OpenStreetMap** **langsung memusat ke koordinat lokasi pengguna saat ini** (seperti Google Maps) menggunakan HTML5 Geolocation API bila pengguna mengizinkan akses lokasi, atau fallback ke titik default pusat Provinsi Lampung bila izin ditolak/tidak tersedia (disertai tombol *"Lokasi Saya"* untuk memusatkan ulang). Masyarakat dapat mengklik atau menggeser pin/marker pada peta (atau mengisi input manual) untuk mengambil koordinat kejadian secara akurat.
6. Dari koordinat yang terpilih (baik lokasi saat ini maupun pin yang digeser), sistem memanggil **Nominatim (reverse geocoding)** untuk mendeteksi **Kabupaten/Kota dan Kecamatan di Provinsi Lampung** secara otomatis (serta opsional menyarankan teks alamat). Formulir tetap menampilkan dropdown berjenjang **Kabupaten/Kota -> Kecamatan** sebagai cadangan atau koreksi manual yang wajib terisi sebelum pengiriman.
7. Masyarakat dapat menambahkan alamat atau keterangan lokasi secara manual (opsional).
8. Masyarakat mengunggah **minimal 1 dan maksimal 15 foto awal** berformat JPEG atau WebP, dengan ukuran maksimal 1 MB per foto.
9. Sistem memvalidasi data, rentang koordinat, kecamatan valid di Provinsi Lampung, tipe MIME/konten file, jumlah foto awal, dan ukuran setiap foto, serta menghapus metadata EXIF foto saat penyimpanan.
10. Jika valid, sistem membuat nomor laporan unik (`report_code`) dan menyimpan laporan dengan status **Menunggu Verifikasi** dan urgensi **Belum Ditentukan** (`NULL`).
11. Sistem segera mengirimkan **notifikasi dalam aplikasi dan email kepada Pegawai Dinas** bahwa ada laporan baru masuk yang memerlukan penilaian urgensi dan penugasan.
12. Laporan belum dipublikasikan sampai lolos verifikasi.
13. Setelah dikirim, laporan tidak dapat diedit. Masyarakat dapat melihat, memfilter, dan membatalkan laporan miliknya selama status masih **Menunggu Verifikasi**.
14. Jika pelapor membatalkan laporan yang sudah terlanjur memiliki penugasan aktif, sistem otomatis mengakhiri penugasan tersebut dengan keterangan pembatalan oleh pelapor serta mengirim notifikasi dalam aplikasi dan email kepada Pengawas Lapangan terkait.

### 9.3 Peninjauan, Penentuan Urgensi, dan Penugasan oleh Pegawai Dinas

1. Pegawai Dinas menerima notifikasi (dalam aplikasi dan email) saat laporan baru masuk, lalu login dan membuka daftar laporan yang belum ditugaskan.
2. Pegawai Dinas membuka detail laporan untuk meninjau uraian kerusakan, foto awal, koordinat, serta Kabupaten/Kota dan Kecamatan lokasi.
3. Pegawai Dinas **menentukan tingkat urgensi** laporan (**Rendah**, **Sedang**, **Tinggi**, atau **Darurat**).
4. Pada panel penugasan, berdasarkan **Kecamatan lokasi laporan**, sistem **otomatis menampilkan dan merekomendasikan Pengawas Lapangan yang menaungi kecamatan tersebut** sehingga Pegawai Dinas tidak perlu mencari secara manual.
5. Pegawai Dinas dapat langsung menyetujui rekomendasi Pengawas Lapangan kecamatan tersebut, **atau memilih opsi "Ubah Pengawas Kecamatan"** untuk menugaskan Pengawas Lapangan dari kecamatan lain di Provinsi Lampung (misalnya bila lokasi berada di perbatasan kecamatan atau pengawas kecamatan asal berhalangan).
6. Pegawai Dinas menyimpan penetapan urgensi dan penugasan (1 laporan = **1 Pengawas Lapangan aktif**).
7. Sistem menyimpan tingkat urgensi pada laporan, mencatat histori penetapan urgensi awal, serta menyimpan relasi penugasan pada `Report Assignments` (termasuk pencatatan apakah menggunakan rekomendasi otomatis atau diubah manual oleh Pegawai Dinas).
8. Sistem meneruskan informasi laporan beserta **tingkat urgensi yang ditetapkan** kepada Pengawas Lapangan terpilih melalui **notifikasi dalam aplikasi dan email**, serta mengirim notifikasi dalam aplikasi kepada pelapor bahwa urgensi laporannya telah ditetapkan.
9. Selama laporan masih berstatus belum final (**Menunggu Verifikasi**, **Diverifikasi**, atau **Dalam Penanganan**) dan tidak diarsipkan, Pegawai Dinas dapat:
   - **Mengubah tingkat urgensi** dengan **alasan wajib** (tersimpan di histori urgensi, terlihat oleh pelapor dan Pengawas Lapangan, serta memicu notifikasi dalam aplikasi kepada keduanya).
   - **Mengalihkan/mengganti Pengawas Lapangan** ke Pengawas Lapangan kecamatan lain dengan alasan pengalihan; sistem otomatis mengakhiri penugasan lama (`ended_at` terisi), membuat penugasan aktif baru, dan mengirim notifikasi kepada Pengawas lama maupun Pengawas baru.
10. Penentuan/perubahan urgensi dan penugasan tidak dapat dilakukan pada laporan berstatus final (**Dibatalkan**, **Ditolak**, **Selesai**) maupun yang **diarsipkan**.
11. Penugasan yang tidak dialihkan tetap melekat pada Pengawas Lapangan meskipun laporan mencapai **Selesai** atau **Ditolak**, agar riwayat kerja dan ekspor Pengawas tetap lengkap.

### 9.4 Verifikasi dan Penanganan oleh Pengawas Lapangan

1. Pengawas Lapangan menerima notifikasi (dalam aplikasi dan email) atas penugasan baru beserta **tingkat urgensi yang telah ditetapkan oleh Pegawai Dinas**.
2. Pengawas Lapangan login dan melihat pada ruang kerja internalnya hanya laporan yang memiliki penugasan melekat (`ended_at IS NULL`) kepadanya.
3. Pengawas Lapangan memeriksa informasi, **tingkat urgensi dari Pegawai Dinas**, koordinat, kecamatan, dan foto awal laporan. Pengawas Lapangan **tidak dapat mengubah tingkat urgensi**.
4. Untuk laporan berstatus **Menunggu Verifikasi**, Pengawas Lapangan dapat memverifikasi laporan (menjadi **Diverifikasi**) atau menolaknya (menjadi **Ditolak**) dengan **alasan penolakan wajib** (alasan ini terlihat oleh pelapor).
5. Jika laporan diverifikasi, laporan otomatis memenuhi syarat tampil pada halaman publik selama tidak diarsipkan.
6. Pengawas Lapangan memperbarui status menjadi **Dalam Penanganan** ketika tindak lanjut dimulai. Pengawas dapat menambahkan **Catatan Perkembangan** (terlihat oleh pelapor dan publik) dan/atau **Catatan Internal** (hanya terlihat oleh Pengawas yang ditugaskan dan Pegawai Dinas), termasuk pembaruan progres berkala tanpa harus langsung mengubah status.
7. Sebelum status menjadi **Selesai**, Pengawas Lapangan wajib mengunggah **minimal 1 dan maksimal 15 foto penyelesaian** berformat JPEG atau WebP dengan ukuran maksimal 1 MB per foto (dihitung terpisah dari kuota 15 foto awal, dengan penghapusan metadata EXIF). Foto penyelesaian dapat diunggah pada status **Dalam Penanganan** sebelum atau bersamaan dengan perubahan status ke **Selesai**.
8. Setiap perubahan status memicu notifikasi dalam aplikasi dan email kepada pelapor (dengan menyertakan catatan perkembangan atau alasan penolakan bila ada, tanpa membocorkan catatan internal).

### 9.5 Administrasi oleh Super Admin

1. Super Admin login ke sistem.
2. Super Admin mengelola akun, status aktif akun, role, **pemetaan wilayah Kecamatan untuk setiap akun Pengawas Lapangan**, master data Kabupaten/Kota & Kecamatan Provinsi Lampung, kategori infrastruktur, jenis kerusakan, dan konfigurasi sistem.
3. Apabila Super Admin menonaktifkan akun Pengawas Lapangan (`is_active = false`), akun tersebut tidak dapat login kembali, histori penugasan lama tetap utuh, dan sistem mengirim notifikasi dalam aplikasi kepada Pegawai Dinas apabila Pengawas tersebut masih memiliki penugasan pada laporan yang belum selesai agar dapat segera dialihkan ke Pengawas lain.
4. Super Admin dapat melihat ringkasan agregat tingkat sistem se-Provinsi Lampung pada tampilan layar.
5. Super Admin membuka halaman arsip laporan yang menampilkan indeks metadata non-privat laporan berstatus final (**Selesai**, **Ditolak**, **Dibatalkan**).
6. Super Admin dapat mengarsipkan laporan berstatus final dengan **alasan wajib** tanpa menghapus data secara permanen. Laporan berstatus aktif (**Menunggu Verifikasi**, **Diverifikasi**, **Dalam Penanganan**) tidak dapat diarsipkan.
7. Super Admin dapat memulihkan laporan yang sebelumnya diarsipkan dengan **alasan wajib**.
8. Setelah dipulihkan, laporan kembali mengikuti aturan visibilitas berdasarkan status operasional terakhirnya (misalnya laporan **Selesai** kembali tampil di publik; laporan **Ditolak**/**Dibatalkan** tetap tidak tampil di publik).
9. Super Admin tidak melakukan penugasan, penentuan/perubahan urgensi, verifikasi, penolakan, atau pembaruan status penanganan.

### 9.6 Ekspor Rekapitulasi

1. Pengawas Lapangan membuka modul rekapitulasi; sistem hanya mengambil laporan yang memiliki penugasan melekat (`ended_at IS NULL`) kepadanya dan tidak diarsipkan.
2. Pegawai Dinas membuka modul rekapitulasi global; sistem mengambil seluruh laporan di wilayah Provinsi Lampung. Secara default laporan yang diarsipkan dikecualikan, dengan opsi filter *"Sertakan Laporan Diarsipkan"* bila diperlukan untuk rekapitulasi menyeluruh.
3. Pengguna memilih filter yang tersedia, seperti periode, Kabupaten/Kota, Kecamatan, kategori infrastruktur, jenis kerusakan, status, dan urgensi.
4. Sistem menyediakan ekspor PDF dan XLSX.
5. Hasil ekspor menerapkan filter dan batas hak akses role secara konsisten di sisi server.
6. Super Admin mengakses ringkasan/agregasi tingkat sistem di layar, bukan fungsi ekspor global seluruh detail laporan.

---

## 10. Persyaratan Fungsional dan Prioritas

Prioritas menggunakan klasifikasi:
- **P0 — Must Have:** wajib ada pada versi tugas/MVP.
- **P1 — Should Have:** penting untuk meningkatkan monitoring setelah alur inti stabil.
- **P2 — Could Have:** peningkatan opsional.

| ID | Persyaratan | Prioritas | Role |
|---|---|---|---|
| PR-01 | Registrasi akun masyarakat | P0 | Masyarakat |
| PR-02 | Login, logout, dan reset/lupa kata sandi | P0 | Semua role terautentikasi |
| PR-03 | Pembatasan akses berdasarkan role, kepemilikan, penugasan, dan proyeksi payload | P0 | Sistem |
| PR-04 | Halaman publik daftar dan detail laporan tanpa login (status Diverifikasi, Dalam Penanganan, Selesai; tidak diarsipkan) | P0 | Publik |
| PR-05 | Menyembunyikan data pribadi pelapor dan Catatan Internal pada tampilan publik | P0 | Sistem |
| PR-06 | Membuat laporan kerusakan dengan kode laporan unik, tanpa kolom urgensi, dan tanpa edit setelah kirim | P0 | Masyarakat |
| PR-07 | Memilih kategori infrastruktur dan jenis kerusakan secara berjenjang | P0 | Masyarakat |
| PR-08 | Peta interaktif Leaflet + OpenStreetMap (langsung memusat ke lokasi pengguna saat ini + ambil koordinat via klik/geser pin atau manual), deteksi otomatis Kabupaten/Kota & Kecamatan via Nominatim dengan dropdown koreksi/cadangan wajib, serta tampilan peta lokasi pada halaman detail laporan | P0 | Masyarakat/Sistem |
| PR-09 | Mengizinkan alamat/keterangan lokasi manual bersifat opsional | P0 | Masyarakat |
| PR-10 | Mengunggah foto awal JPEG/WebP minimal 1 dan maksimal 15 foto per laporan, maks 1 MB per foto, dengan penghapusan EXIF | P0 | Masyarakat/Sistem |
| PR-11 | Mengirim notifikasi dalam aplikasi dan email kepada Pegawai Dinas saat laporan baru masuk | P0 | Sistem |
| PR-12 | Melihat daftar dan detail laporan sendiri beserta urgensi dari dinas, catatan perkembangan, dan alasan keputusan | P0 | Masyarakat |
| PR-13 | Membatalkan laporan sendiri selama Menunggu Verifikasi (otomatis mengakhiri penugasan aktif & memberi tahu Pengawas terkait) | P0 | Masyarakat/Sistem |
| PR-14 | Pegawai Dinas menentukan tingkat urgensi (Rendah/Sedang/Tinggi/Darurat) pada laporan baru dan meneruskannya ke Pengawas Lapangan | P0 | Pegawai Dinas |
| PR-15 | Pegawai Dinas mengubah tingkat urgensi pada laporan belum final dengan alasan wajib, mencatat histori, dan mengirim notifikasi in-app ke pelapor & Pengawas | P0 | Pegawai Dinas/Sistem |
| PR-16 | Sistem otomatis merekomendasikan Pengawas Lapangan sesuai kecamatan lokasi laporan di Provinsi Lampung untuk Pegawai Dinas | P0 | Sistem |
| PR-17 | Pegawai Dinas menetapkan 1 Pengawas Lapangan aktif (menggunakan rekomendasi kecamatan atau mengubah ke pengawas kecamatan lain) serta mengalihkan penugasan dengan histori | P0 | Pegawai Dinas |
| PR-18 | Membatasi ruang kerja internal (daftar, detail, aksi, histori, ekspor) Pengawas Lapangan pada laporan yang ditugaskan kepadanya | P0 | Pengawas Lapangan/Sistem |
| PR-19 | Mengirim notifikasi dalam aplikasi dan email ke Pengawas Lapangan saat mendapat penugasan baru (beserta info urgensi & kecamatan), pengalihan tugas, atau pembatalan laporan | P0 | Sistem |
| PR-20 | Memverifikasi laporan yang ditugaskan | P0 | Pengawas Lapangan |
| PR-21 | Menolak laporan dengan alasan wajib (terlihat oleh pelapor) | P0 | Pengawas Lapangan |
| PR-22 | Memperbarui status penanganan serta menambahkan Catatan Perkembangan (publik/pelapor) dan/atau Catatan Internal (internal) | P0 | Pengawas Lapangan |
| PR-23 | Mewajibkan foto penyelesaian JPEG/WebP minimal 1 dan maksimal 15 foto (maks 1 MB/foto, hapus EXIF) sebelum status Selesai, terpisah dari kuota foto awal | P0 | Pengawas Lapangan/Sistem |
| PR-24 | Mencatat histori status, catatan, urgensi, penugasan, dan arsip secara *append-only* | P0 | Sistem |
| PR-25 | Notifikasi dalam aplikasi dan email kepada pelapor saat status berubah, serta notifikasi dalam aplikasi saat urgensi ditetapkan/diubah | P0 | Masyarakat/Sistem |
| PR-26 | Dashboard ringkas berdasarkan cakupan akses masing-masing role | P0 | Semua role |
| PR-27 | Mengelola akun pengguna, status aktif akun, role, dan pemetaan wilayah Kecamatan bagi setiap Pengawas Lapangan | P0 | Super Admin |
| PR-28 | Mengelola master data wilayah Provinsi Lampung (Kabupaten/Kota & Kecamatan) serta kategori infrastruktur dan jenis kerusakan | P0 | Super Admin |
| PR-29 | Mengarsipkan laporan berstatus final (Selesai/Ditolak/Dibatalkan) dengan alasan wajib tanpa hapus permanen | P0 | Super Admin |
| PR-30 | Memulihkan laporan dari arsip dengan alasan wajib | P0 | Super Admin |
| PR-31 | Pencarian dan filter laporan (termasuk Kabupaten/Kota & Kecamatan) sesuai cakupan akses masing-masing role | P0 | Publik/Masyarakat/Pengawas/Dinas/Super Admin |
| PR-32 | Ekspor PDF laporan yang ditugaskan | P0 | Pengawas Lapangan |
| PR-33 | Ekspor XLSX laporan yang ditugaskan | P0 | Pengawas Lapangan |
| PR-34 | Ekspor PDF seluruh laporan Provinsi Lampung | P0 | Pegawai Dinas |
| PR-35 | Ekspor XLSX seluruh laporan Provinsi Lampung | P0 | Pegawai Dinas |
| PR-36 | Laporan agregat tingkat sistem se-Provinsi Lampung (tampilan layar) | P0 | Super Admin |
| PR-37 | Peta persebaran agregat seluruh laporan se-Provinsi Lampung (clustering & filter wilayah) berbasis Leaflet + OpenStreetMap | P1 | Publik/Masyarakat/Pengawas/Dinas |
| PR-38 | Validasi geofence poligon batas Provinsi Lampung dan batas kecamatan | P1 | Sistem |
| PR-39 | Grafik statistik dan tren laporan per kabupaten/kota dan kecamatan | P1 | Pegawai Dinas/Super Admin |
| PR-40 | Log aktivitas administratif yang lebih luas | P1 | Super Admin |

Catatan: Satu laporan memiliki maksimal 1 Pengawas Lapangan aktif yang dibagi berdasarkan Kecamatan di Provinsi Lampung. Peta interaktif menggunakan Leaflet + OpenStreetMap + Nominatim sejak MVP; sumber data poligon penuh batas kecamatan untuk geofence ketat tetap dijadwalkan pada Rilis 2. Pengembangan difokuskan pada aplikasi web terlebih dahulu, sementara proses Docker dikerjakan manual oleh pemilik proyek.

---

## 11. User Stories dan Kriteria Penerimaan

### US-01 — Registrasi dan Autentikasi Masyarakat

**Sebagai** masyarakat, **saya ingin** membuat akun, masuk, dan memulihkan kata sandi agar dapat mengirim dan memantau laporan dengan aman.

Kriteria penerimaan:
- Formulir registrasi menyediakan nama, email, kata sandi (minimal 8 karakter), dan konfirmasi kata sandi.
- Sistem memvalidasi format email dan menolak email yang sudah digunakan.
- Akun yang berhasil dibuat memperoleh role **Masyarakat** dan status aktif.
- Kata sandi di-hash dengan algoritma aman (misalnya bcrypt/Argon2), tidak pernah disimpan dalam bentuk teks biasa.
- Pengguna dapat meminta tautan reset kata sandi melalui email jika lupa kata sandi.

### US-02 — Melihat Laporan Publik

**Sebagai** pengunjung, **saya ingin** melihat, mencari, dan memfilter laporan tanpa login agar dapat mengetahui kerusakan infrastruktur yang telah diverifikasi di Provinsi Lampung.

Kriteria penerimaan:
- Daftar dan detail laporan publik dapat diakses tanpa autentikasi, disertai fitur pencarian dan filter (Kabupaten/Kota, Kecamatan, kategori, status publik, urgensi, periode).
- Hanya laporan berstatus **Diverifikasi**, **Dalam Penanganan**, dan **Selesai** yang tidak diarsipkan yang ditampilkan.
- Detail publik menampilkan nomor laporan, kategori, jenis kerusakan, judul, deskripsi, status, tingkat urgensi yang ditetapkan dinas, Kabupaten/Kota, Kecamatan, koordinat/alamat beserta peta titik lokasi (Leaflet + OpenStreetMap), foto awal, foto penyelesaian (bila ada), serta riwayat status dan **Catatan Perkembangan**.
- Data pribadi pelapor (nama dan email) serta **Catatan Internal** tidak ditampilkan pada halaman maupun respons API/JSON publik.
- Laporan berstatus **Menunggu Verifikasi**, **Ditolak**, **Dibatalkan**, atau yang **diarsipkan** tidak muncul pada halaman publik dan mengembalikan respons tidak ditemukan/ditolak jika diakses langsung.

### US-03 — Membuat Laporan (Tanpa Pemilihan Urgensi)

**Sebagai** masyarakat, **saya ingin** mengirim laporan kerusakan infrastruktur dengan lokasi dan foto agar segera ditinjau oleh Dinas terkait.

Kriteria penerimaan:
- Pengguna harus login dengan role **Masyarakat** sebelum membuat laporan.
- Formulir menyediakan kategori infrastruktur aktif, jenis kerusakan aktif sesuai kategori terpilih, judul, deskripsi, lokasi, dan foto awal — **tidak ada input tingkat urgensi bagi pelapor**.
- Formulir menampilkan peta interaktif **Leaflet + OpenStreetMap** yang **langsung memusat ke lokasi pengguna saat ini** (seperti Google Maps) melalui HTML5 Geolocation API jika izin lokasi diberikan, atau fallback ke titik pusat Provinsi Lampung jika izin ditolak/tidak tersedia, disertai tombol *"Lokasi Saya"*.
- Pengguna dapat mengklik atau menggeser pin/marker di peta (atau memasukkan koordinat manual) untuk mengisi latitude (-90 s.d. 90) dan longitude (-180 s.d. 180) wajib.
- Sistem memanggil **Nominatim (reverse geocoding)** untuk mendeteksi **Kabupaten/Kota dan Kecamatan di Provinsi Lampung** secara otomatis dari koordinat terpilih; dropdown berjenjang Kabupaten/Kota -> Kecamatan tetap tersedia dan wajib terisi sebagai cadangan/koreksi manual.
- Alamat atau keterangan lokasi manual bersifat opsional.
- Foto awal wajib **minimal 1 dan maksimal 15 foto** berformat JPEG atau WebP dengan ukuran maksimal 1 MB per foto; metadata EXIF dihapus saat penyimpanan.
- Laporan berhasil tersimpan dengan nomor laporan unik (`report_code`), status **Menunggu Verifikasi**, urgensi **Belum Ditentukan** (`NULL`), belum tampil di halaman publik, dan tidak dapat diedit setelah dikirim.
- Pegawai Dinas segera menerima **notifikasi dalam aplikasi dan email** atas laporan baru tersebut.

### US-04 — Membatalkan Laporan

**Sebagai** pelapor, **saya ingin** membatalkan laporan yang belum diverifikasi apabila laporan tidak lagi perlu diproses atau terdapat kesalahan pengisian.

Kriteria penerimaan:
- Tombol pembatalan tersedia hanya untuk laporan milik pelapor yang masih berstatus **Menunggu Verifikasi**.
- Pelapor tidak dapat membatalkan laporan setelah status berubah dari **Menunggu Verifikasi**.
- Laporan yang dibatalkan tetap tersimpan sebagai histori dan tidak dihapus permanen.
- Jika laporan tersebut sudah memiliki penugasan aktif, sistem otomatis mengakhiri penugasan (`ended_at` terisi dengan keterangan pembatalan pelapor) dan mengirim notifikasi dalam aplikasi serta email kepada Pengawas Lapangan terkait.
- Laporan berstatus **Dibatalkan** tidak muncul dalam daftar publik maupun daftar kerja aktif.

### US-05 — Notifikasi Laporan Baru, Penentuan Urgensi, dan Penugasan Otomatis Berbasis Kecamatan

**Sebagai** Pegawai Dinas, **saya ingin** mendapat notifikasi saat laporan masuk, menentukan tingkat urgensi, dan langsung mendapatkan rekomendasi Pengawas Lapangan sesuai kecamatan lokasi (dengan opsi ubah ke kecamatan lain) agar distribusi tugas cepat dan tepat.

Kriteria penerimaan:
- Pegawai Dinas menerima notifikasi dalam aplikasi dan email ketika laporan baru dikirim oleh masyarakat.
- Pegawai Dinas dapat melihat daftar laporan global se-Provinsi Lampung dengan pencarian/filter (termasuk filter status belum ditugaskan, Kabupaten/Kota, dan Kecamatan).
- Saat meninjau laporan baru, Pegawai Dinas **wajib menentukan tingkat urgensi** (**Rendah**, **Sedang**, **Tinggi**, atau **Darurat**).
- Berdasarkan **Kecamatan lokasi laporan**, sistem otomatis menampilkan dan merekomendasikan **Pengawas Lapangan aktif pada kecamatan tersebut** tanpa perlu pencarian manual.
- Apabila kecamatan belum memiliki Pengawas Lapangan aktif, sistem menampilkan informasi yang jelas dan mengizinkan pemilihan Pengawas Lapangan dari kecamatan lain.
- Pegawai Dinas tetap memiliki **opsi untuk mengubah rekomendasi** dan memilih Pengawas Lapangan dari kecamatan lain di Provinsi Lampung; sistem mencatat apakah penugasan mengikuti rekomendasi atau diubah manual (`is_override_district`).
- Satu laporan hanya boleh memiliki **1 Pengawas Lapangan aktif** (`ended_at IS NULL`) pada satu waktu.
- Pengalihan/penggantian Pengawas Lapangan pada laporan belum final otomatis mengakhiri penugasan lama (`ended_at`, `ended_by`, `end_reason`) dan membuat penugasan baru dengan histori lengkap.
- Penetapan urgensi dan penugasan tidak diizinkan pada laporan berstatus final (**Selesai**, **Ditolak**, **Dibatalkan**) atau yang **diarsipkan**.
- Pengawas Lapangan terpilih menerima notifikasi dalam aplikasi dan email penugasan yang **memuat tingkat urgensi dari Pegawai Dinas** serta informasi kecamatan lokasi.

### US-06 — Mengubah Tingkat Urgensi oleh Pegawai Dinas

**Sebagai** Pegawai Dinas, **saya ingin** menyesuaikan tingkat urgensi laporan apabila terdapat pertimbangan baru agar prioritas penanganan tetap akurat.

Kriteria penerimaan:
- **Hanya Pegawai Dinas** yang dapat mengubah tingkat urgensi laporan (Masyarakat dan Pengawas Lapangan tidak memiliki akses ubah urgensi).
- Perubahan urgensi hanya diizinkan pada laporan yang sudah memiliki urgensi dan belum berstatus final (**Menunggu Verifikasi**, **Diverifikasi**, atau **Dalam Penanganan**), serta tidak boleh diubah ke nilai yang sama.
- **Alasan perubahan wajib diisi** dan ditampilkan kepada pelapor serta Pengawas Lapangan.
- Sistem menyimpan nilai urgensi lama, nilai baru, alasan, Pegawai Dinas pelaksana, dan waktu perubahan tanpa menimpa histori sebelumnya.
- Pelapor dan Pengawas Lapangan yang ditugaskan menerima notifikasi dalam aplikasi atas perubahan urgensi tersebut.

### US-07 — Melihat Laporan yang Ditugaskan (Pengawas Lapangan)

**Sebagai** Pengawas Lapangan per kecamatan, **saya ingin** melihat hanya laporan yang ditugaskan kepada saya beserta tingkat urgensi dari Pegawai Dinas pada ruang kerja internal agar fokus sesuai tanggung jawab wilayah.

Kriteria penerimaan:
- Daftar laporan pada ruang kerja internal hanya berisi laporan dengan penugasan melekat (`ended_at IS NULL`) kepada Pengawas Lapangan yang login dan tidak diarsipkan (termasuk laporan **Selesai** dan **Ditolak** yang penugasannya tidak dialihkan).
- Setiap laporan pada daftar dan detail menampilkan secara jelas **tingkat urgensi yang ditetapkan oleh Pegawai Dinas** tanpa tombol/form untuk mengubahnya.
- Pengawas Lapangan tidak dapat membuka detail internal, catatan internal, aksi penanganan, atau ekspor untuk laporan yang tidak ditugaskan kepadanya (atau yang penugasannya telah dialihkan ke petugas lain) dengan mengubah URL atau parameter request.
- Filter, pencarian, dashboard, histori, dan ekspor menerapkan pembatasan penugasan yang sama di sisi backend.
- Akses ke halaman publik umum tetap hanya menampilkan atribut publik sebagaimana pengunjung biasa.

### US-08 — Memverifikasi atau Menolak Laporan

**Sebagai** Pengawas Lapangan, **saya ingin** memeriksa laporan yang ditugaskan kepada saya agar hanya laporan yang valid yang dilanjutkan.

Kriteria penerimaan:
- Pengawas Lapangan dapat melihat detail, tingkat urgensi dari dinas, data pelapor, koordinat, kecamatan, dan foto awal laporan yang ditugaskan.
- Pengawas Lapangan dapat memverifikasi (menjadi **Diverifikasi**) atau menolak (menjadi **Ditolak**) laporan yang berstatus **Menunggu Verifikasi**.
- Penolakan wajib disertai **alasan penolakan**, dan alasan tersebut ditampilkan kepada pelapor.
- Tindakan dicatat dalam histori beserta aktor dan waktu menggunakan transaksi database.
- Laporan hanya tampil di halaman publik setelah lolos verifikasi.

### US-09 — Memperbarui Penanganan dan Menyelesaikan Laporan

**Sebagai** Pengawas Lapangan, **saya ingin** memperbarui status, mencatat perkembangan, dan mengunggah bukti penyelesaian agar tindak lanjut terdokumentasi dengan baik.

Kriteria penerimaan:
- Pengawas Lapangan hanya dapat memperbarui laporan yang ditugaskan kepadanya dan tidak diarsipkan.
- Perubahan status mengikuti transisi yang diizinkan.
- Pengawas dapat mengisi **Catatan Perkembangan** (terlihat oleh pelapor dan publik) dan/atau **Catatan Internal** (hanya terlihat oleh Pengawas yang ditugaskan dan Pegawai Dinas), baik saat mengubah status maupun sebagai pembaruan progres berkala selama **Dalam Penanganan**.
- Sistem tidak mengizinkan perubahan ke status **Selesai** apabila belum tersedia minimal 1 foto penyelesaian.
- Foto penyelesaian hanya menerima JPEG/WebP dengan ukuran maksimal 1 MB per foto, **minimal 1 dan maksimal 15 foto penyelesaian** per laporan (dihitung terpisah dari kuota 15 foto awal), dengan penghapusan metadata EXIF dan pencatatan aktor pengunggah (`uploaded_by`).

### US-10 — Notifikasi Perubahan Status dan Urgensi kepada Pelapor

**Sebagai** pelapor, **saya ingin** menerima pemberitahuan ketika urgensi ditetapkan/diubah dan status laporan berubah agar mengetahui perkembangan tanpa harus terus membuka aplikasi.

Kriteria penerimaan:
- Setiap perubahan status menghasilkan notifikasi dalam aplikasi dan email ke alamat email akun pelapor.
- Penetapan dan perubahan tingkat urgensi oleh Pegawai Dinas menghasilkan notifikasi dalam aplikasi kepada pelapor (beserta alasan bila merupakan perubahan urgensi).
- Notifikasi menyebutkan nomor laporan, judul, status/urgensi terbaru, serta catatan perkembangan atau alasan penolakan (bila ada), tanpa membocorkan **Catatan Internal**.
- Kegagalan pengiriman email tidak membatalkan transaksi utama; kegagalan dicatat pada `Email Notification Logs` untuk percobaan ulang.

### US-11 — Mengarsipkan dan Memulihkan Laporan

**Sebagai** Super Admin, **saya ingin** mengarsipkan serta memulihkan laporan berstatus final agar pengelolaan arsip dapat dilakukan tanpa menghapus data permanen.

Kriteria penerimaan:
- Hanya Super Admin yang dapat mengarsipkan dan memulihkan laporan.
- Hanya laporan berstatus final (**Selesai**, **Ditolak**, atau **Dibatalkan**) yang dapat diarsipkan; sistem menolak pengarsipan terhadap laporan yang masih aktif (**Menunggu Verifikasi**, **Diverifikasi**, **Dalam Penanganan**).
- Pengarsipan dan pemulihan **wajib menyertakan alasan** dan dicatat pada histori arsip beserta aktor dan waktu.
- Daftar laporan pada halaman arsip Super Admin hanya menampilkan metadata indeks non-privat (nomor laporan, judul, Kabupaten/Kota, Kecamatan, kategori, status, tanggal, status arsip), tanpa data pribadi pelapor dan tanpa catatan internal.
- Pengarsipan tidak menghapus record laporan, foto, atau histori secara permanen.
- Laporan yang diarsipkan tidak tampil di halaman publik dan daftar kerja aktif; pelapor masih dapat melihat laporan miliknya yang diarsipkan dalam mode hanya-baca dengan penanda "Diarsipkan".
- Laporan yang dipulihkan kembali mengikuti aturan visibilitas berdasarkan status operasional terakhirnya.
- Super Admin tidak dapat memverifikasi, menolak, menentukan/mengubah urgensi, menugaskan Pengawas Lapangan, atau memperbarui status penanganan.

### US-12 — Mengekspor Rekapitulasi

**Sebagai** pengguna internal yang berwenang, **saya ingin** mengekspor rekap laporan ke PDF atau XLSX sesuai cakupan role agar dapat membuat dokumentasi dan pelaporan dinas.

Kriteria penerimaan:
- Sistem menyediakan format PDF dan XLSX.
- Pengawas Lapangan hanya dapat mengekspor laporan yang memiliki penugasan melekat (`ended_at IS NULL`) kepadanya dan tidak diarsipkan.
- Pegawai Dinas dapat mengekspor seluruh laporan di Provinsi Lampung (default tidak menyertakan arsip, tersedia opsi filter untuk menyertakan laporan diarsipkan).
- Filter periode, Kabupaten/Kota, Kecamatan, kategori infrastruktur, jenis kerusakan, status, dan urgensi diterapkan konsisten pada hasil ekspor di sisi server.
- File hasil ekspor memuat identitas cakupan, waktu pembuatan, dan ringkasan parameter filter yang digunakan.
- Super Admin mengakses laporan agregat tingkat sistem di layar, bukan fungsi ekspor global seluruh detail laporan.

### US-13 — Mengelola Master Wilayah Lampung, Pengawas Kecamatan, Kategori, dan Akun

**Sebagai** Super Admin, **saya ingin** mengelola akun, pemetaan kecamatan Pengawas Lapangan, master wilayah Provinsi Lampung, kategori, dan konfigurasi agar sistem berjalan akurat.

Kriteria penerimaan:
- Super Admin dapat mengelola master data **Kabupaten/Kota** dan **Kecamatan** di Provinsi Lampung (dengan data awal seluruh wilayah Provinsi Lampung).
- Super Admin dapat membuat akun internal, mengubah role, menonaktifkan akun (`is_active = false`), dan **menetapkan wilayah Kecamatan** untuk setiap akun **Pengawas Lapangan**.
- Jika akun Pengawas Lapangan dinonaktifkan saat masih memiliki penugasan pada laporan yang belum selesai, sistem mengirim notifikasi dalam aplikasi kepada Pegawai Dinas agar penugasan segera dialihkan.
- Super Admin dapat menambah, memperbarui, dan menonaktifkan kategori infrastruktur maupun jenis kerusakan tanpa menghapus histori laporan lama; menonaktifkan kategori infrastruktur otomatis menyembunyikan kategori tersebut beserta seluruh jenis kerusakan di bawahnya pada formulir laporan baru.
- Super Admin tidak memperoleh hak operasional untuk menentukan urgensi, menugaskan, atau menangani laporan.

### US-14 — Melihat Rekap Agregat Sistem

**Sebagai** Super Admin, **saya ingin** melihat laporan agregat tingkat sistem se-Provinsi Lampung agar dapat memantau ringkasan penggunaan dan kondisi data tanpa melakukan penanganan laporan.

Kriteria penerimaan:
- Ringkasan menyajikan agregasi jumlah laporan berdasarkan Kabupaten/Kota, Kecamatan, status, kategori infrastruktur, tingkat urgensi, periode, serta jumlah laporan diarsipkan secara terpisah.
- Tampilan agregat tidak menampilkan data pribadi pelapor, catatan internal, maupun fungsi verifikasi, penugasan, penetapan urgensi, atau pembaruan status.
- Akses ke data tingkat baris hanya terbatas pada indeks metadata non-privat pada modul arsip/pemulihan.

---

## 12. Aturan Bisnis dan Siklus Status

### 12.1 Status Laporan

Status operasional utama yang digunakan:

| Status | Penjelasan | Tampil di Publik? | Status Final? |
|---|---|---|:---:|
| Menunggu Verifikasi | Laporan baru diterima sistem, menunggu penilaian urgensi & penugasan Pegawai Dinas serta pemeriksaan Pengawas Lapangan | Tidak | Tidak |
| Diverifikasi | Laporan dinyatakan valid oleh Pengawas Lapangan dan siap ditindaklanjuti | Ya (jika tidak diarsipkan) | Tidak |
| Dalam Penanganan | Proses tindak lanjut sedang berlangsung | Ya (jika tidak diarsipkan) | Tidak |
| Selesai | Penanganan selesai dan telah dilengkapi minimal 1 foto penyelesaian | Ya (jika tidak diarsipkan) | Ya |
| Ditolak | Laporan tidak valid atau tidak dapat diproses, disertai alasan wajib | Tidak | Ya |
| Dibatalkan | Laporan dibatalkan oleh pelapor sebelum diverifikasi | Tidak | Ya |

Pengarsipan bukan status operasional. Pengarsipan disimpan sebagai atribut/metadata terpisah (`archived_at`, `archived_by`) beserta histori arsip, sehingga status operasional terakhir dan histori penanganan tetap terpelihara.

### 12.2 Transisi Status

Alur utama:

`Menunggu Verifikasi -> Diverifikasi -> Dalam Penanganan -> Selesai`

Alur penolakan:

`Menunggu Verifikasi -> Ditolak`

Alur pembatalan oleh pelapor:

`Menunggu Verifikasi -> Dibatalkan`

Ketentuan transisi:
- Hanya pelapor yang dapat membatalkan laporan miliknya selama status **Menunggu Verifikasi**.
- Pengawas Lapangan hanya dapat melakukan verifikasi, penolakan, dan perubahan status pada laporan yang memiliki penugasan melekat (`ended_at IS NULL`) kepadanya (dan tingkat urgensi sudah ditetapkan oleh Pegawai Dinas).
- Status final (**Selesai**, **Ditolak**, **Dibatalkan**) bersifat terminal: tidak ada transisi status lanjutan, tidak ada perubahan urgensi, dan tidak ada penugasan/pengalihan pengawas.
- Perubahan menjadi **Selesai** mensyaratkan minimal 1 foto penyelesaian (maksimal 15 foto penyelesaian).
- Pegawai Dinas menentukan/mengubah urgensi dan mengatur/mengalihkan penugasan hanya pada status belum final (**Menunggu Verifikasi**, **Diverifikasi**, **Dalam Penanganan**), tetapi tidak melakukan transisi status penanganan.
- Super Admin hanya dapat mengarsipkan laporan berstatus final (**Selesai**, **Ditolak**, **Dibatalkan**) dan tidak melakukan transisi status operasional.
- Laporan berstatus **Dibatalkan** atau yang **diarsipkan** tidak termasuk daftar kerja aktif.

### 12.3 Aturan Bisnis Lain

- Sistem mencakup **seluruh wilayah Provinsi Lampung** yang terstruktur atas Kabupaten/Kota dan Kecamatan.
- Setiap laporan memiliki identitas unik (`id` internal dan `report_code` yang mudah dibaca publik).
- Koordinat latitude dan longitude wajib tersedia melalui peta interaktif **Leaflet + OpenStreetMap** (langsung memusat ke lokasi pengguna saat ini dengan fallback pusat Provinsi Lampung, klik/geser pin, atau input manual); Kabupaten/Kota dan Kecamatan di Provinsi Lampung dideteksi otomatis melalui **Nominatim** dan dilengkapi dropdown koreksi/cadangan wajib; alamat/keterangan lokasi manual bersifat opsional.
- Penyimpanan koordinat (`latitude`, `longitude`) tetap bersifat netral/independen dari provider peta agar mudah dikelola di masa depan.
- **Pelapor tidak memilih tingkat urgensi.** Tingkat urgensi hanya memiliki 4 nilai valid (**Rendah**/`low`, **Sedang**/`medium`, **Tinggi**/`high`, **Darurat**/`emergency`) dan **hanya boleh ditentukan serta diubah oleh Pegawai Dinas**.
- Laporan baru dari masyarakat segera memicu **notifikasi dalam aplikasi dan email kepada Pegawai Dinas**.
- Pengawas Lapangan dibagi berdasarkan lingkup **Kecamatan di Provinsi Lampung** (bukan penomoran Pengawas 1, 2, 3).
- Setiap laporan ditangani oleh **maksimal 1 Pengawas Lapangan aktif** (`ended_at IS NULL`) pada satu waktu. Sistem otomatis merekomendasikan Pengawas Lapangan sesuai kecamatan lokasi laporan kepada Pegawai Dinas, namun Pegawai Dinas selalu dapat mengubah pilihan ke Pengawas Lapangan kecamatan lain.
- Penugasan yang tidak dialihkan tetap melekat pada Pengawas Lapangan setelah laporan **Selesai** atau **Ditolak** agar riwayat dan ekspor tetap dapat diakses.
- Jika pelapor membatalkan laporan yang sudah ditugaskan, penugasan aktif otomatis diakhiri dan Pengawas Lapangan terkait menerima notifikasi dalam aplikasi serta email.
- Foto awal hanya menerima JPEG dan WebP, **minimal 1 dan maksimal 15 foto awal** per laporan, ukuran maksimal 1 MB per foto.
- Foto penyelesaian hanya menerima JPEG dan WebP, **minimal 1 dan maksimal 15 foto penyelesaian** per laporan, ukuran maksimal 1 MB per foto, dihitung terpisah dari kuota foto awal.
- Metadata EXIF pada seluruh foto yang diunggah dihapus saat penyimpanan.
- Setelah dikirim, laporan tidak dapat diedit oleh pelapor; perbaikan sebelum verifikasi dilakukan dengan membatalkan laporan lalu membuat laporan baru.
- Pembatasan ruang kerja internal Pengawas Lapangan berlaku di sisi server untuk daftar, detail, pencarian, filter, dashboard, histori, dan ekspor.
- Penolakan oleh Pengawas Lapangan wajib memiliki alasan dan alasan tersebut ditampilkan kepada pelapor.
- Perubahan urgensi oleh Pegawai Dinas (setelah penetapan awal) wajib disertai alasan yang ditampilkan kepada pelapor dan Pengawas Lapangan, dicatat dalam histori tanpa menimpa data lama, dan memicu notifikasi dalam aplikasi kepada keduanya.
- Catatan Pengawas Lapangan dipisahkan secara tegas menjadi **Catatan Perkembangan** (terlihat pelapor dan publik pada laporan terpublikasi) dan **Catatan Internal** (hanya terlihat Pengawas yang ditugaskan dan Pegawai Dinas).
- Setiap perubahan status menghasilkan notifikasi dalam aplikasi dan email kepada pelapor.
- Histori status, catatan, urgensi, penugasan, pengarsipan, dan pemulihan bersifat *append-only* (tidak boleh ditimpa).
- Pengarsipan bukan penghapusan permanen. Hanya Super Admin yang dapat mengarsipkan laporan berstatus final dan memulihkannya, keduanya dengan **alasan wajib**.
- Laporan publik hanya mencakup status **Diverifikasi**, **Dalam Penanganan**, dan **Selesai** dengan `archived_at IS NULL`, tanpa data pribadi pelapor (nama/email) maupun Catatan Internal.
- Ekspor PDF dan XLSX merupakan kebutuhan wajib: Pengawas Lapangan mengekspor laporan yang ditugaskan kepadanya; Pegawai Dinas mengekspor seluruh laporan Provinsi Lampung; Super Admin mengakses agregasi tingkat sistem di layar.

---

## 13. Persyaratan Data Tingkat Tinggi

Entitas data yang direncanakan:

| Entitas | Tujuan | Atribut Utama (indikatif) |
|---|---|---|
| Regencies | Master Kabupaten/Kota di Provinsi Lampung | `id, code, name, is_active` |
| Districts | Master Kecamatan di Provinsi Lampung | `id, regency_id, code, name, boundary_geo (opsional/Rilis 2), is_active` |
| Users | Akun pengguna & pemetaan kecamatan pengawas | `id, name, email, email_verified_at, password_hash, role, district_id (wajib untuk Pengawas Lapangan), is_active, created_at` |
| Password Reset Tokens | Token pemulihan kata sandi | `email, token_hash, created_at` |
| Infrastructure Categories | Referensi kategori infrastruktur | `id, name, description, is_active` |
| Damage Categories | Referensi jenis kerusakan berjenjang | `id, infrastructure_category_id, name, description, is_active` |
| Reports | Data utama laporan | `id, report_code, reporter_id, regency_id, district_id, district_detection_source (auto/manual), infrastructure_category_id, damage_category_id, title, description, urgency (nullable sampai ditetapkan Pegawai Dinas), status, address, latitude, longitude, archived_at, archived_by, created_at` |
| Report Images | Dokumentasi laporan (awal & penyelesaian) | `id, report_id, uploaded_by, image_type (initial/completion), file_path, mime_type, file_size, uploaded_at` |
| Report Assignments | Penugasan aktif tunggal & histori pengalihan pengawas | `id, report_id, field_supervisor_id, recommended_supervisor_id, is_override_district, assigned_by_dinas_id, assigned_at, ended_at, ended_by, end_reason, assignment_note` |
| Report Status Histories | Riwayat status dan catatan progres berkala | `id, report_id, actor_id, old_status, new_status, public_note, internal_note, created_at` |
| Report Priority Histories | Riwayat penetapan & perubahan urgensi oleh Pegawai Dinas | `id, report_id, actor_id, old_urgency (nullable untuk penetapan awal), new_urgency, reason, created_at` |
| Report Archive Histories | Riwayat arsip dan pemulihan | `id, report_id, actor_id, action (archive/restore), reason (wajib), created_at` |
| Notifications | Notifikasi dalam aplikasi (semua role relevan) | `id, user_id, report_id, type, title, message, read_at, created_at` |
| Email Notification Logs | Catatan pengiriman & percobaan ulang email | `id, user_id, report_id, event_type (new_report_submitted/status_changed/assignment_created/assignment_reassigned/report_cancelled/password_reset), delivery_status, retry_count, error_message, sent_at` |
| System Configuration | Konfigurasi sistem & wilayah | `id, key, value, updated_by, updated_at` |

Atribut di atas merupakan rancangan tingkat tinggi, belum menjadi skema database final. Detail tipe data, constraint, indeks, relasi, dan kebijakan retensi ditetapkan pada tahap ERD dan perancangan database.

*Catatan `Report Status Histories`:* Kolom `public_note` menyimpan Catatan Perkembangan (atau alasan penolakan saat transisi ke `Ditolak`), sedangkan `internal_note` menyimpan Catatan Internal. Untuk pembaruan progres berkala tanpa perubahan status (misalnya saat masih `Dalam Penanganan`), `old_status` dan `new_status` dapat bernilai sama (atau dipisahkan ke tabel aktivitas khusus saat perancangan ERD final).

### 13.1 Relasi dan Ketentuan Penugasan Berbasis Kecamatan

- Provinsi Lampung terdiri dari banyak `Regencies` (Kabupaten/Kota), dan satu `Regency` memiliki banyak `Districts` (Kecamatan).
- Satu akun **Pengawas Lapangan** dipetakan ke satu `district_id` (`Districts`).
- Satu pengguna masyarakat dapat membuat banyak laporan; setiap laporan merujuk ke satu `regency_id` dan satu `district_id` di Provinsi Lampung.
- Satu kategori infrastruktur memiliki banyak jenis kerusakan dan dapat digunakan oleh banyak laporan.
- Satu laporan dapat memiliki 1–15 foto awal dan (saat selesai) 1–15 foto penyelesaian.
- Riwayat penugasan dan pengalihan disimpan pada tabel `Report Assignments` dengan aturan **maksimal 1 penugasan aktif (`ended_at IS NULL`) per `report_id`** (ditegakkan melalui *unique partial index* di PostgreSQL).
- `assigned_by_dinas_id` harus merujuk kepada akun dengan role **Pegawai Dinas**; `field_supervisor_id` harus merujuk kepada akun dengan role **Pengawas Lapangan** yang aktif saat penugasan dibuat.
- `recommended_supervisor_id` dan `is_override_district` mencatat apakah Pegawai Dinas menyetujui rekomendasi otomatis pengawas kecamatan lokasi atau mengubahnya ke pengawas kecamatan lain.
- Penugasan yang tidak dialihkan tetap memiliki `ended_at = NULL` meskipun laporan mencapai status **Selesai** atau **Ditolak**. `ended_at` diisi hanya ketika penugasan dialihkan oleh Pegawai Dinas atau laporan dibatalkan pelapor sebelum verifikasi.

### 13.2 Aturan Data Foto

- `image_type = initial` untuk foto awal: **minimal 1 dan maksimal 15 foto** per laporan.
- `image_type = completion` untuk foto penyelesaian: **minimal 1 dan maksimal 15 foto** per laporan, dihitung terpisah dari kuota foto awal, dan minimal 1 wajib tersedia sebelum status **Selesai**.
- Semua foto harus berformat JPEG atau WebP dan berukuran maksimal 1 MB per file.
- Validasi tipe wajib memeriksa MIME/konten file (bukan hanya ekstensi), dan metadata EXIF wajib dihapus saat pemrosesan/penyimpanan file.
- Setiap foto mencatat `uploaded_by` untuk keperluan audit (pelapor untuk foto awal, Pengawas Lapangan pelaksana untuk foto penyelesaian).

### 13.3 Klasifikasi Visibilitas Data (Publik, Pelapor, Internal, dan Arsip)

Pemisahan atribut wajib diterapkan pada query/DTO/Resource backend sebagai berikut:

| Kategori Data | Atribut yang Termasuk | Siapa yang Boleh Mengakses |
|---|---|---|
| **Data Publik** | `report_code`, kategori infrastruktur, jenis kerusakan, judul, deskripsi, status (hanya Diverifikasi/Dalam Penanganan/Selesai & belum diarsipkan), urgensi terkini dari dinas, Kabupaten/Kota, Kecamatan, koordinat, alamat opsional, foto awal, foto penyelesaian, riwayat status & `public_note` | Semua pihak (termasuk Pengunjung Publik tanpa login) |
| **Data Khusus Pelapor** | Seluruh atribut laporannya sendiri (termasuk pada status Menunggu Verifikasi/Ditolak/Dibatalkan/Diarsipkan), urgensi terkini (atau "Belum Ditentukan"), `public_note`, alasan penolakan, riwayat & alasan perubahan urgensi, serta data pribadinya sendiri | Pelapor pemilik laporan |
| **Data Internal Operasional** | Identitas pelapor (`name`, `email`), `internal_note`, detail penugasan (`Report Assignments` termasuk status override kecamatan), aktor pelaksana (`uploaded_by`, `actor_id`), dan seluruh histori lengkap | Pengawas Lapangan (hanya laporan yang ditugaskan) & Pegawai Dinas (global se-Provinsi Lampung) |
| **Indeks Administrasi Arsip** | `report_code`, judul, Kabupaten/Kota, Kecamatan, kategori infrastruktur, jenis kerusakan, status final, `created_at`, `archived_at`, dan riwayat arsip/pemulihan (`Report Archive Histories`) — **tanpa** nama/email pelapor dan **tanpa** `internal_note` | Super Admin (khusus modul arsip/pemulihan) |

### 13.4 Konfigurasi Wilayah Provinsi Lampung

- Master data seluruh Kabupaten/Kota dan Kecamatan di Provinsi Lampung disediakan sebagai data referensi utama sistem dan dapat dikelola oleh Super Admin.
- Validasi rentang koordinat latitude/longitude serta keberadaan `district_id` aktif di Provinsi Lampung wajib diterapkan pada MVP.
- Deteksi otomatis kecamatan dari koordinat lokasi menggunakan **Nominatim (reverse geocoding)** yang terintegrasi dengan peta **Leaflet + OpenStreetMap** (dengan debounce/pembatasan frekuensi request sesuai kebijakan penggunaan Nominatim), serta fallback dropdown Kabupaten/Kota -> Kecamatan yang selalu tersedia agar tidak menghambat pelaporan.
- Validasi geofence poligon penuh batas Provinsi Lampung dan setiap kecamatan diaktifkan pada Rilis 2 setelah data poligon resmi ditetapkan.

---

## 14. Persyaratan Antarmuka dan Halaman

### Halaman Publik
- Landing page (menampilkan identitas cakupan Provinsi Lampung).
- Daftar laporan publik (hanya status Diverifikasi, Dalam Penanganan, Selesai; tidak diarsipkan) dilengkapi pencarian dan filter (Kabupaten/Kota, Kecamatan, kategori, status, urgensi, periode).
- Detail laporan publik tanpa login (menampilkan peta titik lokasi Leaflet + OpenStreetMap, dengan data pribadi pelapor dan Catatan Internal disembunyikan).
- Registrasi masyarakat, login, dan lupa/reset kata sandi.

### Area Masyarakat
- Dashboard masyarakat (ringkasan jumlah laporan saya per status dan notifikasi terbaru).
- Formulir laporan baru **tanpa input urgensi** (kategori berjenjang, peta interaktif **Leaflet + OpenStreetMap** yang langsung memusat ke lokasi pengguna saat ini + tombol *"Lokasi Saya"* + klik/geser pin/input koordinat manual, deteksi otomatis Kabupaten/Kota & Kecamatan via **Nominatim** + dropdown koreksi/cadangan wajib, alamat opsional, unggah 1–15 foto awal).
- Daftar laporan saya dengan pencarian dan filter.
- Detail laporan (termasuk peta titik lokasi Leaflet + OpenStreetMap), tingkat urgensi dari dinas (atau "Belum Ditentukan"), riwayat status/urgensi, Catatan Perkembangan, alasan penolakan/perubahan urgensi, serta tombol pembatalan (selama Menunggu Verifikasi).
- Pusat notifikasi dalam aplikasi.
- Profil dan ubah kata sandi.

### Area Pegawai Dinas
- Dashboard koordinasi penugasan se-Provinsi Lampung (ringkasan jumlah laporan baru belum ditugaskan/belum dinilai urgensinya, jumlah per status & urgensi, sebaran per Kabupaten/Kota, dan peringatan pengawas nonaktif).
- Pusat notifikasi dalam aplikasi (notifikasi segera saat laporan baru masuk & peringatan pengawas nonaktif).
- Daftar global laporan dengan pencarian dan filter (Kabupaten/Kota, Kecamatan, status, urgensi, status penugasan, serta opsi sertakan arsip).
- Detail laporan untuk tinjauan dan koordinasi (termasuk peta titik lokasi Leaflet + OpenStreetMap, foto awal, koordinat/kecamatan, Catatan Internal, dan histori lengkap — tanpa tombol verifikasi/ubah status penanganan).
- Panel **Penentuan Urgensi & Penugasan Pengawas Lapangan**:
  - Pilihan 4 tingkat urgensi (**Rendah**, **Sedang**, **Tinggi**, **Darurat**).
  - **Rekomendasi otomatis Pengawas Lapangan** berdasarkan Kecamatan lokasi laporan.
  - **Tombol/opsi "Ubah Pengawas Kecamatan"** untuk memilih Pengawas Lapangan dari kecamatan lain di Provinsi Lampung (dengan pencarian berdasarkan Kabupaten/Kota & Kecamatan).
- Form **Ubah Urgensi** (dengan alasan wajib) dan **Alihkan Pengawas Lapangan** (dengan alasan pengalihan) selama laporan belum berstatus final.
- Rekapitulasi global dan ekspor PDF/XLSX seluruh laporan Provinsi Lampung.
- Profil dan ubah kata sandi.

### Area Pengawas Lapangan
- Dashboard penugasan wilayah (menampilkan identitas Kecamatan tugasnya, ringkasan jumlah laporan ditugaskan per status & **tingkat urgensi dari dinas**).
- Daftar laporan yang ditugaskan (`ended_at IS NULL`, tidak diarsipkan) dengan pencarian dan filter (status, urgensi, kategori, periode).
- Detail laporan (menampilkan **tingkat urgensi dari Pegawai Dinas** sebagai informasi baca-saja, peta titik lokasi Leaflet + OpenStreetMap, koordinat, kecamatan, foto awal), serta aksi verifikasi/penolakan (alasan wajib).
- Form pembaruan status, **Catatan Perkembangan**, dan **Catatan Internal**.
- Unggah 1–15 foto penyelesaian.
- Histori status, catatan, dan urgensi.
- Pusat notifikasi dalam aplikasi (penugasan baru lengkap dengan urgensi, pengalihan tugas, perubahan urgensi oleh dinas, & pembatalan laporan).
- Rekapitulasi dan ekspor PDF/XLSX berdasarkan laporan yang ditugaskan.
- Profil (menampilkan wilayah Kecamatan tugasnya) dan ubah kata sandi.

### Area Super Admin
- Dashboard administrasi sistem dan laporan agregat tingkat sistem se-Provinsi Lampung (jumlah laporan berdasarkan Kabupaten/Kota, Kecamatan, status, kategori, urgensi, periode, serta ringkasan jumlah arsip secara terpisah).
- Manajemen pengguna, status aktif akun, role, serta **pemetaan wilayah Kecamatan untuk setiap Pengawas Lapangan**.
- Manajemen master data wilayah Provinsi Lampung (**Kabupaten/Kota** dan **Kecamatan**).
- Manajemen kategori infrastruktur dan jenis kerusakan.
- Konfigurasi sistem.
- Halaman indeks arsip laporan (khusus laporan berstatus final, metadata non-privat) dengan pencarian dan filter.
- Fungsi pengarsipan dan pemulihan laporan dengan alasan wajib serta histori arsip.
- Monitoring log pengiriman email (`Email Notification Logs`) dan pemicu percobaan ulang (*retry*) untuk email yang gagal.
- Profil dan ubah kata sandi.

Antarmuka harus responsif dan menggunakan istilah status serta urgensi yang konsisten. Halaman ruang kerja Pengawas Lapangan tidak boleh menampilkan laporan yang tidak ditugaskan dan tidak menyediakan form ubah urgensi. Super Admin tidak menyediakan fungsi operasional penentuan urgensi, penugasan, verifikasi, atau penanganan laporan.

---

## 15. Persyaratan Nonfungsional

| ID | Aspek | Persyaratan |
|---|---|---|
| NFR-01 | Usability | Antarmuka mudah dipahami, pelapor tidak dibebani penentuan urgensi teknis, dan Pegawai Dinas terbantu rekomendasi otomatis Pengawas Kecamatan |
| NFR-02 | Performance | Daftar dan dashboard menggunakan pagination atau mekanisme pemuatan data yang sesuai ketika data bertambah |
| NFR-03 | Security | Kata sandi di-hash, sesi terlindungi (CSRF/XSS/SQLi), dan akses dibatasi berdasarkan autentikasi serta role |
| NFR-04 | Authorization | Backend menerapkan pembatasan role, kepemilikan laporan, kewenangan eksklusif urgensi Pegawai Dinas, dan penugasan Pengawas Lapangan pada seluruh endpoint |
| NFR-05 | Validation | Input teks, nilai urgensi, koordinat, validitas Kabupaten/Kota & Kecamatan Provinsi Lampung, jumlah foto, tipe MIME foto, dan ukuran berkas divalidasi di sisi server |
| NFR-06 | File Safety | Foto awal 1–15 dan foto penyelesaian 1–15 (terpisah); semua foto JPEG/WebP maks 1 MB/file dengan penghapusan metadata EXIF |
| NFR-07 | Public Data Protection | Endpoint publik hanya mengembalikan laporan berstatus Diverifikasi/Dalam Penanganan/Selesai yang tidak diarsipkan dan hanya atribut publik |
| NFR-08 | Reliability | Operasi penting (penugasan/pengalihan pengawas tunggal, verifikasi, perubahan status, perubahan urgensi) menggunakan transaksi database dan constraint integritas |
| NFR-09 | Compatibility | Berjalan pada browser modern (Chrome, Firefox, Edge, Safari versi terbaru) |
| NFR-10 | Responsive UI | Halaman inti dapat digunakan pada desktop dan smartphone |
| NFR-11 | Maintainability | Kode dan modul aplikasi memiliki pemisahan tanggung jawab yang jelas (Controller, Service, Policy, DTO/Resource) |
| NFR-12 | Docker-Readiness | Pengembangan fase awal difokuskan pada aplikasi web lokal dengan arsitektur Docker-ready (konfigurasi penuh via `.env`, tanpa path spesifik OS) agar siap di-containerize secara manual oleh pemilik proyek |
| NFR-13 | Persistence | Database, foto, histori, penugasan, arsip, dan notifikasi menggunakan penyimpanan persisten |
| NFR-14 | Configuration | Kredensial, SMTP email, layanan reverse geocoding/peta, dan konfigurasi layanan menggunakan environment variables, bukan hard-coded |
| NFR-15 | Backup | Prosedur backup dan pemulihan database serta file unggahan perlu disiapkan |
| NFR-16 | Email Delivery | Pengiriman email dijalankan secara asinkron (queue) agar kegagalan email tidak membatalkan transaksi utama; kegagalan dicatat untuk percobaan ulang |
| NFR-17 | Auditability | Penetapan/perubahan urgensi, penugasan (termasuk override kecamatan), pengalihan tugas, perubahan status, catatan, pembatalan, unggah foto, pengarsipan, dan pemulihan harus dapat ditelusuri beserta aktornya |
| NFR-18 | Export Authorization | Query ekspor Pengawas Lapangan dibatasi pada laporan yang ditugaskan; ekspor global hanya untuk Pegawai Dinas |
| NFR-19 | Single Active Assignee | Database dan aplikasi menjamin maksimal 1 Pengawas Lapangan aktif (`ended_at IS NULL`) per laporan pada satu waktu |

### 15.1 Persyaratan Lokasi, Wilayah Lampung, dan Peta

- Setiap laporan wajib memiliki latitude dan longitude yang valid serta `regency_id` dan `district_id` yang aktif di Provinsi Lampung.
- Formulir pelaporan menggunakan peta interaktif **Leaflet + OpenStreetMap** yang **langsung memusat ke lokasi pengguna saat ini (seperti Google Maps)** melalui HTML5 Geolocation API apabila izin lokasi diberikan, atau fallback ke titik pusat Provinsi Lampung (misalnya Kota Bandar Lampung) jika izin ditolak/tidak tersedia, disertai tombol *"Lokasi Saya"*.
- Pelapor dapat mengklik atau menggeser marker/pin pada peta (atau mengisi input koordinat manual) untuk mengambil koordinat kejadian.
- Deteksi otomatis Kabupaten/Kota dan Kecamatan menggunakan **Nominatim (reverse geocoding)** dengan *debounce* request dan header `User-Agent` sesuai kebijakan penggunaan Nominatim, serta **dropdown koreksi/cadangan Kabupaten/Kota -> Kecamatan yang wajib terisi**.
- Halaman detail laporan menampilkan peta titik lokasi berbasis Leaflet + OpenStreetMap.
- Alamat atau keterangan lokasi manual bersifat opsional.
- Penyimpanan koordinat tetap bersifat netral terhadap provider peta. Peta persebaran agregat seluruh laporan dan validasi geofence poligon penuh batas kecamatan dijadwalkan pada Rilis 2.

### 15.2 Persyaratan Notifikasi

- **Laporan baru masuk** dari Masyarakat membuat **notifikasi dalam aplikasi dan email kepada Pegawai Dinas**.
- **Penugasan baru** membuat **notifikasi dalam aplikasi dan email kepada Pengawas Lapangan** terpilih (mencantumkan nomor laporan, kecamatan lokasi, dan **tingkat urgensi dari Pegawai Dinas**).
- **Pengalihan penugasan** membuat notifikasi dalam aplikasi dan email kepada Pengawas Lapangan lama (pemberitahuan pengalihan) dan Pengawas Lapangan baru (penugasan baru beserta urgensi).
- **Pembatalan laporan yang sudah ditugaskan** membuat notifikasi dalam aplikasi dan email kepada Pengawas Lapangan terkait.
- **Penetapan/perubahan urgensi oleh Pegawai Dinas** membuat notifikasi dalam aplikasi kepada **Pelapor** (dan kepada **Pengawas Lapangan** yang ditugaskan bila merupakan perubahan urgensi).
- **Perubahan status oleh Pengawas Lapangan** membuat **notifikasi dalam aplikasi dan email kepada Pelapor**.
- **Penonaktifan akun Pengawas Lapangan** yang masih memiliki penugasan belum selesai membuat notifikasi dalam aplikasi kepada Pegawai Dinas.
- Notifikasi aplikasi disimpan sehingga dapat dilihat kembali oleh penerima dan ditandai sudah dibaca.
- Email tidak boleh memuat Catatan Internal atau data pribadi yang tidak diperlukan.
- Kegagalan pengiriman email dicatat pada `Email Notification Logs` dan dapat dicoba ulang tanpa membatalkan transaksi utama.

### 15.3 Persyaratan Ekspor

- Format wajib: PDF dan Excel (XLSX).
- Pengawas Lapangan hanya dapat mengekspor laporan dengan penugasan melekat (`ended_at IS NULL`) kepadanya dan tidak diarsipkan.
- Pegawai Dinas dapat mengekspor seluruh laporan di wilayah Provinsi Lampung (default tidak termasuk arsip, dengan opsi filter menyertakan arsip).
- Super Admin mengakses laporan agregat tingkat sistem di layar; akses ini tidak mencakup ekspor global seluruh detail laporan.
- Filter yang diterapkan pada layar (termasuk Kabupaten/Kota dan Kecamatan) harus diterapkan konsisten pada hasil ekspor di sisi server.

---

## 16. Teknologi dan Arsitektur yang Direkomendasikan

Teknologi awal yang direkomendasikan:

| Komponen | Teknologi |
|---|---|
| Backend | Laravel |
| Frontend | Blade, Tailwind CSS, JavaScript |
| Database | PostgreSQL |
| Antrean Email (Queue) | Laravel Queue (Database driver menggunakan PostgreSQL — tanpa broker tambahan) |
| Peta & Reverse Geocoding | **Leaflet + OpenStreetMap + Nominatim** (auto-center lokasi pengguna via HTML5 Geolocation API) |
| Email Pengembangan Lokal | **Mailpit** (SMTP lokal melalui `.env`, dengan web UI penangkap email) |
| Web server / reverse proxy | Nginx (untuk deployment produksi/Docker) atau built-in server saat pengembangan lokal |
| Container & Orkestrasi | Docker & Docker Compose (**Docker-ready**; proses containerisasi dikerjakan manual oleh pemilik proyek setelah pengembangan web) |
| Penyimpanan gambar | Storage lokal terstruktur (siap dipetakan ke persistent volume atau object storage pada pengembangan lanjutan) |

### 16.1 Strategi Pengembangan Web dan Kesiapan Docker (Manual)

Pengembangan fase saat ini **difokuskan pada pembangunan aplikasi web inti terlebih dahulu** di lingkungan lokal agar seluruh alur bisnis, otorisasi, peta Leaflet + OpenStreetMap + Nominatim, antrean email, dan ekspor berjalan stabil. Aplikasi tetap dirancang **Docker-ready** (seluruh kredensial database, SMTP Mailpit/produksi, dan konfigurasi layanan dibaca dari `.env`, tanpa hard-code path OS).

Ketika pemilik proyek melanjutkan proses containerisasi **Docker dan Docker Compose secara manual**, komposisi container yang direkomendasikan adalah:

1. **Nginx:** menerima HTTP request dan meneruskannya ke aplikasi Laravel.
2. **Laravel Application (PHP-FPM):** menjalankan business logic, autentikasi, validasi, otorisasi, rekomendasi pengawas kecamatan, dan akses data.
3. **Laravel Queue Worker:** container ringan dari image aplikasi yang sama untuk memproses antrean pengiriman email secara asinkron dan percobaan ulang otomatis tanpa memperlambat HTTP request (menggunakan PostgreSQL sebagai queue driver, sehingga tidak memerlukan Redis/RabbitMQ pada MVP). Super Admin juga dapat memicu percobaan ulang manual dari log email yang gagal.
4. **PostgreSQL:** menyimpan data aplikasi, master wilayah Provinsi Lampung, histori, serta tabel antrean job.
5. **Mailpit:** container SMTP lokal dan web UI untuk menangkap serta memverifikasi email notifikasi (ke Pegawai Dinas, Pengawas Lapangan, dan Pelapor) selama pengembangan/pengujian lokal tanpa membutuhkan akun SMTP eksternal.
6. **Persistent volumes:** menjaga database PostgreSQL dan file unggahan tetap tersedia setelah container dihentikan atau dibuat ulang.

Container tambahan seperti scheduler terpisah atau layanan cache (Redis) dapat dipertimbangkan pada pengembangan lanjutan bila volume trafik meningkat.

---

## 17. Risiko dan Mitigasi

| Risiko | Dampak | Mitigasi |
|---|---|---|
| Deteksi otomatis kecamatan via Nominatim gagal, terkena batas frekuensi request, izin GPS ditolak, atau titik berada di perbatasan kecamatan | Peta tidak ke lokasi pengguna atau kecamatan tidak terdeteksi/keliru | Terapkan fallback peta ke titik pusat Provinsi Lampung jika GPS ditolak, gunakan *debounce* & *User-Agent* pada Nominatim, sediakan dropdown berjenjang Kabupaten/Kota -> Kecamatan sebagai cadangan/koreksi wajib di form laporan, serta opsi ubah Pengawas Kecamatan di halaman Pegawai Dinas |
| Suatu kecamatan di Provinsi Lampung belum memiliki Pengawas Lapangan aktif | Rekomendasi otomatis kosong saat Pegawai Dinas menugaskan laporan | Tampilkan status kosong secara jelas dan selalu sediakan opsi memilih Pengawas Lapangan dari kecamatan lain/terdekat |
| Laporan baru menumpuk karena Pegawai Dinas tidak mengetahui laporan masuk | Penentuan urgensi dan penugasan terlambat | Kirim notifikasi dalam aplikasi dan email segera ke Pegawai Dinas saat laporan baru masuk, dan tampilkan counter laporan belum ditugaskan di dashboard |
| Foto melebihi batas ukuran/jumlah atau mengandung metadata EXIF sensitif | Unggah gagal, penyimpanan penuh, atau kebocoran info perangkat pelapor | Validasi JPEG/WebP, 1–15 foto awal, 1–15 foto penyelesaian terpisah, maks 1 MB/foto di frontend & backend, serta penghapusan EXIF saat simpan |
| Foto penyelesaian tidak tersedia | Laporan ditutup tanpa bukti | Blokir perubahan ke Selesai sampai minimal 1 foto penyelesaian tersimpan |
| Pengawas Lapangan mencoba mengubah urgensi atau mengakses laporan kecamatan lain | Pelanggaran pembatasan peran dan wilayah | Terapkan otorisasi backend ketat: urgensi hanya Pegawai Dinas, dan ruang kerja internal Pengawas dibatasi pada `ended_at IS NULL` miliknya |
| Urgensi diubah tanpa dasar atau pada laporan sudah selesai | Prioritas tidak transparan dan histori rancu | Wajibkan alasan (terlihat pelapor & Pengawas), simpan histori lengkap, kirim notifikasi, dan blokir perubahan urgensi pada status final |
| Publik atau pelapor melihat data pribadi / Catatan Internal | Pelanggaran privasi atau kebocoran komunikasi internal | Pisahkan `public_note` dan `internal_note`, terapkan projection/DTO ketat per role, dan uji kebocoran field privat |
| Laporan belum diverifikasi, ditolak, dibatalkan, atau arsip tampil ke publik | Informasi publik tidak valid | Batasi endpoint publik ketat pada status Diverifikasi/Dalam Penanganan/Selesai dengan `archived_at IS NULL` |
| Laporan yang masih berjalan diarsipkan sehingga mengganggu penanganan | Penanganan terputus di tengah jalan | Batasi fitur pengarsipan hanya pada laporan berstatus final (Selesai, Ditolak, Dibatalkan) dengan alasan wajib |
| Email gagal dikirim atau memperlambat request | Pengguna tidak mendapat kabar atau halaman timeout | Jalankan pengiriman email melalui Laravel Queue Worker (database driver), catat `Email Notification Logs`, dan sediakan mekanisme retry |
| Ekspor membocorkan laporan petugas lain | Kebocoran data | Terapkan filter penugasan di query ekspor sisi server; hanya Pegawai Dinas boleh ekspor global |
| Data hilang saat pemeliharaan atau saat berpindah ke Docker | Riwayat dan dokumentasi hilang | Pisahkan file unggahan pada direktori storage terstruktur, siapkan prosedur backup, dan gunakan persistent volume saat containerisasi Docker |
| Cakupan fitur terlalu luas | Penyelesaian MVP terlambat | Fokuskan fase awal pada pengembangan aplikasi web P0 (termasuk peta Leaflet + OSM + Nominatim), tunda peta persebaran agregat & geofence poligon ke Rilis 2, dan kerjakan containerisasi Docker secara terpisah oleh pemilik proyek |

---

## 18. Rencana Rilis

### Rilis 1 — MVP Wajib Tugas

Fokus: alur inti pelaporan se-Provinsi Lampung, notifikasi laporan baru ke Pegawai Dinas, penetapan urgensi eksklusif oleh Pegawai Dinas, rekomendasi otomatis Pengawas Lapangan per kecamatan (dengan opsi ubah kecamatan), penanganan, transparansi publik, arsip final, dan rekapitulasi.

- Master data wilayah **Provinsi Lampung** (Kabupaten/Kota dan Kecamatan) serta pemetaan Pengawas Lapangan per Kecamatan.
- Autentikasi (registrasi masyarakat, login, logout, lupa/reset kata sandi) dan empat role internal.
- Halaman daftar/detail laporan publik tanpa login (status Diverifikasi, Dalam Penanganan, Selesai; tidak diarsipkan) dengan pencarian/filter termasuk Kabupaten/Kota dan Kecamatan.
- Master kategori infrastruktur dan jenis kerusakan berjenjang.
- Pembuatan laporan oleh Masyarakat **tanpa kolom urgensi**, dengan kode laporan unik, peta interaktif **Leaflet + OpenStreetMap** yang langsung memusat ke lokasi pengguna saat ini (fallback pusat Provinsi Lampung) + ambil koordinat via pin/manual, deteksi otomatis Kabupaten/Kota & Kecamatan via **Nominatim** + dropdown koreksi/cadangan wajib, alamat opsional, dan 1–15 foto awal (JPEG/WebP, maks 1 MB, hapus EXIF), serta tampilan peta titik lokasi pada halaman detail laporan.
- Pembatalan laporan oleh pelapor sebelum verifikasi (otomatis mengakhiri penugasan aktif & memberi tahu Pengawas terkait).
- **Notifikasi in-app dan email untuk Pegawai Dinas** saat laporan baru masuk.
- Penentuan tingkat urgensi (4 level) dan **perubahan urgensi** (dengan alasan wajib + notif in-app ke pelapor & Pengawas) **eksklusif oleh Pegawai Dinas**.
- **Rekomendasi otomatis Pengawas Lapangan sesuai kecamatan lokasi** pada halaman Pegawai Dinas, **opsi ubah ke Pengawas Kecamatan lain**, penugasan tunggal aktif (1 laporan = 1 Pengawas aktif), serta pengalihan penugasan dengan histori.
- Notifikasi in-app dan email kepada Pengawas Lapangan saat mendapat penugasan baru (beserta tingkat urgensi & kecamatan), pengalihan tugas, atau pembatalan laporan.
- Pembatasan akses ruang kerja internal Pengawas Lapangan berdasarkan penugasan melekat (`ended_at IS NULL`).
- Verifikasi, penolakan (alasan wajib terlihat pelapor), pembaruan status, serta pemisahan Catatan Perkembangan dan Catatan Internal oleh Pengawas Lapangan.
- Foto penyelesaian wajib (1–15 foto, terpisah dari foto awal, JPEG/WebP, maks 1 MB, hapus EXIF) sebelum status Selesai.
- Histori status, catatan, urgensi, penugasan, dan arsip secara *append-only*.
- Notifikasi in-app dan email kepada pelapor saat status berubah, serta notif in-app saat urgensi ditetapkan/diubah.
- Pengarsipan (khusus status final) dan pemulihan laporan oleh Super Admin dengan alasan wajib, tanpa penghapusan permanen.
- Pencarian dan filter sesuai cakupan masing-masing role.
- Rekapitulasi PDF/XLSX untuk Pengawas Lapangan (laporan ditugaskan) dan Pegawai Dinas (global Provinsi Lampung).
- Laporan agregat tingkat sistem se-Provinsi Lampung (tampilan layar) untuk Super Admin.
- Aplikasi web berjalan stabil di lingkungan lokal (termasuk antrean email Laravel Queue & pengujian email lokal via **Mailpit**) dengan arsitektur **Docker-ready** (proses Docker & Docker Compose dikerjakan manual oleh pemilik proyek).

### Rilis 2 — Monitoring dan Visualisasi

- Peta persebaran agregat seluruh laporan se-Provinsi Lampung (clustering & filter wilayah) berbasis Leaflet + OpenStreetMap.
- Validasi geofence poligon penuh batas Provinsi Lampung dan batas kecamatan.
- Grafik statistik dan tren laporan per kabupaten/kota dan kecamatan.
- Penyempurnaan template dan opsi kolom rekapitulasi PDF/XLSX.
- Log aktivitas administratif yang lebih lengkap.

### Rilis 3 — Peningkatan Lanjutan

- Analisis tren kerusakan lanjutan dan prioritas pemeliharaan berbasis histori wilayah.
- Integrasi eksternal atau fitur cerdas setelah kebutuhan dan sumber data tersedia.

---

## 19. Definition of Done

Suatu fitur dianggap selesai apabila:

1. Kebutuhan dan perilakunya sesuai dengan user story serta kriteria penerimaan.
2. Validasi input, transaksi database, dan penanganan kondisi gagal telah dibuat.
3. Hak akses, kewenangan eksklusif urgensi Pegawai Dinas, dan pemisahan data (publik, pelapor, internal, indeks arsip) diuji sesuai matriks role.
4. Rekomendasi otomatis Pengawas Kecamatan dan opsi ubah ke pengawas kecamatan lain berfungsi dan tercatat pada histori penugasan.
5. Data berhasil disimpan dan dibaca sesuai kebutuhan tanpa kebocoran data lintas pengguna.
6. Tampilan responsif dan dapat digunakan pada desktop maupun smartphone.
7. Pengujian fitur utama lulus.
8. Perubahan kode, skema, dan konfigurasi terdokumentasi.
9. Fitur dapat dijalankan dengan stabil di lingkungan pengembangan web lokal (termasuk pengujian email via Mailpit) dan siap untuk containerisasi Docker manual oleh pemilik proyek.

---

## 20. Keputusan Produk dan Hal yang Masih Perlu Dikonfirmasi

Keputusan berikut telah ditetapkan dan menjadi dasar PRD versi 1.3:

| No. | Area | Keputusan |
|---|---|---|
| 1 | Wilayah cakupan | **Seluruh Provinsi Lampung** (terstruktur berjenjang atas seluruh Kabupaten/Kota dan Kecamatan yang dikelola sebagai master data) |
| 2 | Role internal | Masyarakat, Pengawas Lapangan (berbasis wilayah Kecamatan di Provinsi Lampung), Pegawai Dinas, dan Super Admin |
| 3 | Notifikasi laporan baru | Setiap laporan baru dari Masyarakat memicu **notifikasi dalam aplikasi dan email kepada Pegawai Dinas** |
| 4 | Penentuan & perubahan urgensi | **Eksklusif oleh Pegawai Dinas** (4 tingkat: **Rendah**, **Sedang**, **Tinggi**, **Darurat**). Pelapor tidak memilih urgensi; Pengawas Lapangan hanya menerima & melihat urgensi yang diteruskan dari dinas. Perubahan urgensi setelah penetapan awal wajib alasan & tercatat di histori |
| 5 | Pembagian Pengawas & model penugasan | Pengawas Lapangan dibagi **per Kecamatan di Provinsi Lampung** (bukan Pengawas 1, 2, 3). **1 laporan = 1 Pengawas Lapangan aktif** pada satu waktu |
| 6 | Rekomendasi & ubah pengawas kecamatan | Sistem otomatis merekomendasikan Pengawas Lapangan sesuai kecamatan lokasi laporan kepada Pegawai Dinas, dengan **opsi manual untuk mengubah ke Pengawas Lapangan kecamatan lain** (dan pengalihan penugasan tercatat di histori) |
| 7 | Peta, lokasi, & deteksi kecamatan | Peta interaktif **Leaflet + OpenStreetMap** (langsung memusat ke lokasi pengguna saat ini seperti Google Maps via Geolocation API, fallback pusat Provinsi Lampung, klik/geser pin untuk koordinat, + peta titik di halaman detail); deteksi otomatis Kabupaten/Kota & Kecamatan via **Nominatim** dengan **dropdown koreksi/cadangan wajib**; alamat manual opsional |
| 8 | Visibilitas Pengawas Lapangan | Ruang kerja internal ketat hanya pada laporan yang ditugaskan (`ended_at IS NULL`, tetap melekat setelah Selesai/Ditolak bila tidak dialihkan); halaman publik tetap terbuka untuk semua dengan data publik saja |
| 9 | Foto | Foto awal wajib **1–15 foto**; foto penyelesaian wajib **1–15 foto** (terpisah dari kuota foto awal); semua foto maks 1 MB/file, format JPEG/WebP, metadata EXIF dihapus |
| 10 | Catatan penanganan | Dipisah antara **Catatan Perkembangan** (terlihat pelapor & publik) dan **Catatan Internal** (khusus Pengawas ditugaskan & Pegawai Dinas); alasan penolakan & alasan perubahan urgensi terlihat pelapor |
| 11 | Akses Super Admin | Mengelola sistem, master wilayah Lampung, pemetaan pengawas kecamatan, indeks arsip non-privat (khusus status final), dan laporan agregat sistem di layar; tidak menangani proses operasional |
| 12 | Publikasi | Laporan tampil publik tanpa login pada status **Diverifikasi**, **Dalam Penanganan**, dan **Selesai** selama tidak diarsipkan (termasuk foto awal, foto penyelesaian, dan Catatan Perkembangan) |
| 13 | Pembatalan & pengarsipan | Pelapor tidak dapat mengedit laporan, hanya dapat membatalkan selama Menunggu Verifikasi; Super Admin hanya dapat mengarsipkan status final (**Selesai**, **Ditolak**, **Dibatalkan**) dan memulihkannya dengan **alasan wajib**; tanpa hard delete |
| 14 | Notifikasi | Pegawai Dinas: in-app + email (laporan baru), in-app (pengawas nonaktif). Pengawas: in-app + email (penugasan baru beserta urgensi, pengalihan, pembatalan), in-app (perubahan urgensi). Pelapor: in-app + email (perubahan status), in-app (penetapan/perubahan urgensi) |
| 15 | Ekspor Pengawas Lapangan | PDF dan XLSX untuk laporan yang ditugaskan kepadanya (tidak diarsipkan) |
| 16 | Ekspor Pegawai Dinas | PDF dan XLSX seluruh laporan Provinsi Lampung (default non-arsip, dengan opsi filter sertakan arsip) |
| 17 | Laporan Super Admin | Laporan agregat tingkat sistem se-Provinsi Lampung di layar (bukan ekspor global detail laporan) |
| 18 | Email pengembangan lokal | Menggunakan **Mailpit** (SMTP lokal melalui `.env`, dengan container Mailpit saat proses Docker) |
| 19 | Fokus pengembangan & Docker | Fokus awal pada pengembangan aplikasi web inti terlebih dahulu dengan arsitektur **Docker-ready**; proses containerisasi Docker & Docker Compose dikerjakan secara manual oleh pemilik proyek |

### 20.1 Hal Teknis yang Masih Bersifat Keputusan Desain Lanjutan

Item berikut secara sengaja disiapkan untuk ditetapkan pada tahap desain rinci atau Rilis 2:

1. **Sumber data poligon batas kecamatan Provinsi Lampung (Rilis 2):** format (misalnya GeoJSON/PostGIS) dan sumber data spasial resmi batas kecamatan Provinsi Lampung ditetapkan sebelum mengaktifkan validasi geofence penuh pada Rilis 2.
2. **Kolom rinci template PDF/XLSX:** tata letak kop surat, susunan kolom detail, dan format ringkasan pada berkas PDF/XLSX ditetapkan pada tahap desain dokumen laporan, dengan pembatasan akses per role tetap wajib.

---

## 21. Referensi Dokumen

- Dokumen PRD RoadResQ Web versi 1.2 sebagai dasar penyempurnaan.
- Proposal proyek RoadResQ sebelumnya, khususnya bagian latar belakang, batasan sistem, kebutuhan fungsional, target pengguna, perancangan sistem, dan implementasi.
- Dokumen SRS RoadResQ Web versi awal yang disusun sebagai dasar kebutuhan perangkat lunak.

---

**Akhir Dokumen PRD RoadResQ Web — Draft 1.3**
