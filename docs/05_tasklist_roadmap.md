# 05 — Tasklist & Roadmap Implementasi
**Stack:** Laravel 13 (Fortify + Wayfinder + MySQL) + React 19 + Inertia.js v2 + TypeScript + shadcn/ui

---

## Fase 0 — Setup Environment, Database & Design System Foundation

### Backend & Konfigurasi Proyek
- [ ] Perbarui `.env`: `APP_NAME="SimpulSekolah"`, `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`, `FILESYSTEM_DISK=public`.
- [ ] Jalankan `php artisan storage:link` untuk mendukung penyimpanan `users.avatar` (nullable), foto profil siswa, lampiran surat izin, dan dokumentasi PAUD.
- [ ] Instal paket pendukung Laravel 13: `spatie/laravel-permission` dan `spatie/laravel-activitylog`.
- [ ] Generate tipe routing Wayfinder (`php artisan wayfinder:generate`) dan pastikan tidak ada error di `config/app.php`.

### Frontend Foundation (`resources/js/`)
- [ ] Instal komponen inti `shadcn/ui`: `breadcrumb`, `card`, `button`, `input`, `label`, `textarea`, `select`, `popover`, `command`, `calendar`, `table`, `badge`, `avatar`, `dialog`, `sheet`, `tabs`, `switch`, `checkbox`, `sonner`, `skeleton`, `alert`, `alert-dialog`, `tooltip`.
- [ ] Instal paket pendukung frontend: `@tanstack/react-table`, `lucide-react`, `date-fns`, `html5-qrcode`, `recharts`.
- [ ] Buat helper `resources/js/lib/formatters.ts` (`formatRupiah`, `parseRupiah`, `formatTanggalID`, `formatPhoneID`) dan `resources/js/lib/toast.ts` (Sonner Green / Orange / Danger).
- [ ] Bangun komponen standar wajib di `resources/js/components/simpul/`:
  - [ ] `<PageHeader />` (Breadcrumb + Title + Description + Action Slot)
  - [ ] `<FormField />` (Label + tanda `*` merah otomatis jika `required` + pesan error Inertia)
  - [ ] `<CurrencyInput />` (Format Rupiah otomatis -> integer)
  - [ ] `<DatePicker />` (Locale Indonesia)
  - [ ] `<DataTable />` (TanStack Table + pencarian, filter jenjang, dan paginasi)
  - [ ] `<UserAvatar />` (Handle `users.avatar` nullable dengan fallback inisial nama)
  - [ ] `<UnitBadge />` (Badge PG, TK, SD, SMP, SMA)
- [ ] Definisikan TypeScript interfaces di `resources/js/types/simpul.d.ts` dan bagikan konteks `activeRole`, `activeUnit`, serta `accessibleUnits` melalui `HandleInertiaRequests`.

---

## Fase 1 — Core MVP (Master Data, RBAC, Absensi QR, Penilaian & Portal Orang Tua)

### 1.1 Database Migrations, Models & Seeders
- [ ] Buat migrasi `foundations`, `school_units`, `academic_years`, `classrooms`, `subjects`, `schedules`.
- [ ] Perbarui migrasi `users` (tambahkan `foundation_id`, `phone`, `avatar` nullable, `kiosk_pin_hash`, `is_active`, `last_login_at`, `softDeletes`) dan buat `user_role_scopes`.
- [ ] Buat migrasi `students`, `parents`, `student_parent`, `student_enrollments`, `employees`.
- [ ] Buat migrasi `qr_tokens`, `attendances`, `leave_requests`, `pickup_authorizations`, `pickup_logs`.
- [ ] Buat migrasi `assessment_templates`, `grades`, `report_cards`.
- [ ] Buat `DatabaseSeeder` lengkap untuk 1 Yayasan dengan 5 Unit Jenjang (PG, TK, SD, SMP, SMA) beserta akun demo tiap role dan token QR siap uji.

### 1.2 Autentikasi Multi-Role & Manajemen Master Data
- [ ] Kustomisasi Fortify `LoginResponse` agar user dengan role tunggal `petugas_kiosk` langsung diarahkan ke `/kiosk`, sedangkan user multi-role dapat berpindah konteks unit/role di header.
- [ ] Buat halaman CRUD Master Data (Tahun Ajaran, Unit Jenjang + Pengaturan Jam/Toggle Modul, Rombel/Kelas, Mata Pelajaran, Manajemen User + upload/hapus avatar).
- [ ] Implementasikan generator & manajemen `qr_tokens` (cetak kartu QR siswa/pegawai, *revoke* & terbitkan ulang token jika kartu hilang).

### 1.3 Modul Absensi QR Kiosk & Izin
- [ ] Buat layout khusus `kiosk-layout.tsx` (fullscreen, tanpa sidebar, tombol keluar dilindungi PIN).
- [ ] Bangun halaman `pages/kiosk/index.tsx` dengan dukungan webcam & *USB barcode scanner*, deteksi sesi (`Masuk`/`Pulang`/`Otomatis`), masa *cooldown*, audio *beep*, kartu konfirmasi foto besar, dan fallback *Input Manual*.
- [ ] Buat endpoint `POST /kiosk/scan` untuk memproses token QR Siswa, Pegawai, maupun Penjemput Sah PG/TK.
- [ ] Buat halaman Absensi Kelas untuk Guru (otomatis menarik status hadir dari scan gerbang) dan halaman Pengajuan & Persetujuan Izin/Sakit.
- [ ] Buat Laravel Scheduled Command (`app:mark-daily-alpha`) untuk menandai siswa tanpa scan & tanpa izin yang disetujui sebagai `alpha` setelah jam *cutoff*.
- [ ] Integrasikan Laravel Queue untuk mengirim notifikasi Web & WhatsApp ke Orang Tua saat scan QR masuk/pulang atau saat siswa ditandai tidak hadir.

### 1.4 Penilaian Dinamis & E-Rapor
- [ ] Buat konfigurasi `assessment_templates` per jenjang (Naratif PAUD vs Deskriptif/Angka SD–SMA).
- [ ] Bangun halaman input nilai Guru yang merender kolom secara dinamis sesuai template jenjang.
- [ ] Bangun alur persetujuan berjenjang (`draft` -> `submitted_homeroom` -> `approved_principal` -> `published`) lengkap dengan fitur *Lock Nilai* oleh Kepala Sekolah dan generator PDF Rapor.

### 1.5 Portal Orang Tua (Multi-Anak)
- [ ] Bangun layout `portal-layout.tsx` dengan *Child Switcher* di bagian atas.
- [ ] Buat halaman Ringkasan Anak, Riwayat Kehadiran, Pengajuan Izin/Sakit, dan Unduh E-Rapor yang otomatis menyesuaikan jenjang anak aktif.

---

## Fase 2 — SPMB Online & Keuangan Terpadu

- [ ] **Modul SPMB:** Form pendaftaran publik per jenjang, unggah berkas persyaratan, dashboard seleksi Panitia/TU, penerbitan tagihan daftar ulang, dan aksi 1-klik konversi pendaftar menjadi `students` aktif + tautan `parents`.
- [ ] **Modul Keuangan:** Manajemen `fee_components` per jenjang, generator tagihan massal (`invoices` + `invoice_items`) menggunakan `<CurrencyInput />`, serta daftar tunggakan.
- [ ] **Payment Gateway & Kuitansi:** Integrasi Midtrans/Duitku + endpoint *webhook* untuk pelunasan otomatis, penerbitan kuitansi PDF, dan notifikasi WA ke Orang Tua.
- [ ] **Dashboard Eksekutif:** Dashboard Kepala Sekolah (per unit) dan Dashboard Konsolidasi Yayasan ( lintas unit: jumlah siswa, pemasukan, tunggakan, grafik realisasi).

---

## Fase 3 — Kepegawaian, KBM Lanjutan (LMS) & BK

- [ ] **Kepegawaian & Penggajian:** Rekap absensi QR pegawai bulanan, pengajuan & persetujuan cuti pegawai, generator `payrolls` oleh Bendahara, dan unduh slip gaji digital PDF.
- [ ] **KBM & Portal Mandiri Siswa:** Jurnal mengajar guru, unggah materi & penugasan (LMS), serta Portal Siswa untuk jenjang SMP/SMA (dan SD kelas tinggi opsional).
- [ ] **Modul BK (SMP/SMA):** Halaman catatan konseling terenkripsi (`encrypted_notes`) dengan isolasi hak akses ketat role `guru_bk` serta pencatatan `discipline_points`.

---

## Fase 4 — Modul Khusus PG/TK, Layanan Pendukung & Ekspor Nasional

- [ ] **Modul Khusus PAUD (PG/TK):** Form input *Daily Report* (makan, tidur, toilet, mood, foto dengan pengecekan `photo_publish_consent`), manajemen daftar penjemput sah (`pickup_authorizations`), dan rekam kesehatan/alergi/antropometri (`student_health_records`).
- [ ] **Layanan Pendukung:** Modul mutasi & persuratan TU, sirkulasi Perpustakaan, inventaris & tiket perbaikan Sarpras, serta portal Alumni (*Tracer Study*) dan Komite Sekolah.
- [ ] **Ekspor Format Nasional:** Generator ekspor data siswa, rombel, dan nilai akhir ke format template **Dapodik** dan **e-Rapor Kemendikdasmen** untuk jenjang SD, SMP, dan SMA.
