# 01 — Product Goals & Product Requirements Document (PRD)
**Produk:** SimpulSekolah — *Satu portal, semua terhubung*  
**Cakupan Jenjang:** Playgroup (PG), TK, SD, SMP, SMA (Multi-Tenant Yayasan & Sekolah Tunggal)  
**Target Tech Stack:** Laravel 13 (Fortify + Wayfinder), React 19, Inertia.js v2, TypeScript, Tailwind CSS, shadcn/ui, MySQL

---

## 1. Product & Technical Goals

| Kategori | Tujuan Utama (*Goal*) | Indikator Keberhasilan (*Key Metrics*) |
| :--- | :--- | :--- |
| **Operasional Sekolah** | Memangkas pekerjaan administrasi manual lintas 5 pilar peran dalam satu portal terpadu. | Waktu rekap absensi harian & pembuatan tagihan SPP turun >70%; validasi e-rapor berjalan 100% digital. |
| **Kecepatan & Akurasi Absensi** | Menghilangkan antrean gerbang dan titip absen melalui Layar Scan QR Kiosk. | Kecepatan scan <1,5 detik per kartu; notifikasi WA/Web sampai ke orang tua <10 detik pasca-scan. |
| **Transparansi & Cashflow** | Menyatukan pembayaran online dengan konsolidasi kas unit dan yayasan secara *real-time*. | Rekonsiliasi pembayaran SPP otomatis >95% via *payment gateway*; laporan tunggakan yayasan *up-to-date* setiap saat. |
| **Kontinuitas Data** | Menerapkan **Satu Identitas Siswa Seumur Hidup** dari Playgroup hingga lulus SMA/Alumni. | 0 duplikasi profil siswa saat transisi antar-jenjang dalam satu yayasan. |
| **Skalabilitas & UX** | Membangun antarmuka bersih, cepat, *mobile-friendly*, dan siap *multi-tenant*. | Skor *form completion error* minimal berkat smart input; isolasi data antar-tenant dan data sensitif anak/BK 100% terjaga. |

---

## 2. Arsitektur & Struktur Proyek (Laravel 13 Starter Kit)

Sistem dibangun di atas fondasi **Laravel 13 React Starter Kit** dengan pemanfaatan paket inti:
- **Autentikasi & Keamanan:** Laravel Fortify (login, reset password, redirect berbasis role aktif, PIN Kiosk).
- **Routing Type-Safe:** Laravel Wayfinder (`resources/js/actions/`, `resources/js/routes/`, `resources/js/wayfinder/`).
- **Multi-Tenant & RBAC:** Isolasi berbasis `foundation_id` dan `school_unit_id` (`user_role_scopes`), mendukung 1 user memegang banyak role (mis. Guru Mapel + Wali Kelas + Orang Tua).
- **70% Inti Seragam + 30% Adaptif Jenjang:** Master data, RBAC, absensi dasar, tagihan, kepegawaian, dan dashboard yayasan bersifat seragam; penilaian, akses akun siswa, *daily report*, dan jenis biaya menyesuaikan profil jenjang.

---

## 3. Pemetaan Peran (RBAC) & Adaptasi Jenjang

### 3.1 Kelompok Role Sistem
1. **Yayasan & Pimpinan:** `yayasan`, `kepala_sekolah`, `waka_kurikulum`
2. **Guru:** `guru_mapel`, `guru_kelas`, `guru_paud`, `wali_kelas`, `guru_bk`
3. **Pegawai:** `tu`, `bendahara`, `kepegawaian`, `perpustakaan`, `sarpras`, `petugas_kiosk`
4. **Siswa:** `siswa` (PG/TK tanpa akun; SD kelas tinggi opsional terbatas; SMP & SMA akun penuh)
5. **Orang Tua:** `orang_tua` (1 akun mendukung multi-anak lintas jenjang via *child switcher*)
6. **Pendukung:** `superadmin`, `pendaftar_spmb`, `alumni`, `komite_sekolah`

### 3.2 Matriks Perbedaan per Jenjang

| Aspek | Playgroup & TK | SD | SMP | SMA |
| :--- | :--- | :--- | :--- | :--- |
| **Akun Siswa** | Tidak ada (diwakili Orang Tua) | Kelas rendah: Orang Tua; Kelas tinggi: opsional terbatas | Akun siswa aktif + pantauan Orang Tua | Akun siswa mandiri + pantauan Orang Tua |
| **Penilaian** | Naratif + foto/video (tanpa angka) | Deskriptif + angka (guru kelas) | Angka + deskripsi capaian per mapel | Sama + mapel pilihan / peminatan |
| **Jadwal** | Kegiatan harian sederhana | Jadwal kelas tetap | Per mapel & guru | Kompleks + kelas pilihan |
| **Fitur Khusus** | *Daily Report* (makan, tidur, toilet, mood, foto), verifikasi penjemput (QR/foto), alergi/imunisasi, izin publikasi foto | Ekskul, projek kelas | BK rahasia, OSIS, ekskul, poin disiplin | Persiapan kuliah, e-rapor seleksi PTN, kelulusan & alumni |
| **Keuangan** | Biaya harian, katering, antar-jemput, SPP | SPP bulanan, seragam, buku | SPP, kegiatan | SPP, kegiatan, biaya kelulusan |

---

## 4. Ruang Lingkup Fungsional per Fase

1. **Fase 1 — Fondasi, RBAC, Absensi QR, Penilaian & Portal Orang Tua (Core MVP):**
   - Master data (Yayasan, Unit Jenjang, Tahun Ajaran, Kelas, Mapel, Ruang) & Profil Jenjang fleksibel.
   - Manajemen User (`avatar` *nullable*) & Multi-Role Scoped RBAC.
   - **Layar Scan QR Kiosk** (Siswa & Pegawai, mode Masuk/Pulang/Otomatis, *cooldown*, input manual darurat, verifikasi penjemput PG/TK) + sinkronisasi Absensi Kelas + alur pengajuan & persetujuan Izin/Sakit.
   - Penilaian dinamis per jenjang & alur E-Rapor (*Guru -> Wali Kelas -> Kepsek -> Terbit*).
   - Portal Orang Tua (*multi-anak switcher*) & notifikasi Web/Email/WA.
2. **Fase 2 — SPMB Online & Keuangan Terpadu:**
   - Pendaftaran SPMB online, unggah berkas, seleksi panitia/TU, daftar ulang otomatis mengonversi pendaftar menjadi siswa aktif.
   - Komponen biaya per jenjang, tagihan massal, pembayaran online otomatis (*webhook*), kuitansi PDF, Dashboard Keuangan Kepsek & Yayasan.
3. **Fase 3 — Kepegawaian, KBM Lanjutan (LMS) & BK:**
   - Absensi pegawai QR terhubung cuti, rekap bulanan, penggajian Bendahara, slip gaji digital.
   - Jurnal mengajar, perangkat ajar, materi & tugas (LMS), Portal Mandiri Siswa.
   - Modul BK (catatan konseling terenkripsi/terisolasi + poin disiplin SMP/SMA).
4. **Fase 4 — Modul Khusus Jenjang & Pelengkap:**
   - *Daily Report* PAUD lengkap, rekam kesehatan/alergi/imunisasi, Perpustakaan, Sarpras, Alumni (*Tracer Study*), Komite Sekolah, dan ekspor format Dapodik/e-Rapor.

---

## 5. Non-Functional Requirements (NFR) & Konfigurasi Dasar

- **Privasi Data Anak & BK:** Enkripsi pada catatan konseling BK dan data medis anak; *audit log* wajib mencatat perubahan nilai, penghapusan tagihan, akses BK, dan penerbitan rapor; kontrol *opt-in* izin publikasi foto anak PAUD.
- **Keamanan QR Code:** QR menggunakan token acak unik (`qr_tokens.token`), bukan NIS/ID mentah; mendukung *revoke & regenerate* instan; *cooldown* scan 3–5 menit.
- **Konfigurasi Environment Laravel 13:**
  - `APP_NAME="SimpulSekolah"`
  - `APP_TIMEZONE=Asia/Jakarta` (sinkron dengan jam masuk, keterlambatan, dan *cutoff* Alpha)
  - `APP_LOCALE=id` dan `APP_FAKER_LOCALE=id_ID`
  - `FILESYSTEM_DISK=public` (dengan `php artisan storage:link` untuk avatar, surat izin, dan dokumentasi PAUD).
- **Standar UI/UX Wajib:** Setiap halaman memiliki **Breadcrumb, Page Title, dan Page Description**; setiap input wajib memiliki tanda `*` merah dan format pintar (Rupiah, tanggal Indonesia, nomor telepon).
