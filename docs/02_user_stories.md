# 02 — User Stories & Acceptance Criteria
**Produk:** SimpulSekolah

---

## Fase 1: Fondasi, RBAC, Absensi QR, Penilaian & Portal Orang Tua

### US-01 — Manajemen User Multi-Role & Avatar Opsional
- **Sebagai** Admin IT / Tata Usaha,
- **Saya ingin** mengelola akun pengguna dengan dukungan multi-role, cakupan unit jenjang, dan foto avatar opsional,
- **Agar** satu akun dapat digunakan lintas peran tanpa duplikasi data.
- **Acceptance Criteria:**
  - Form tambah/edit user dapat disimpan tanpa mengunggah foto (`users.avatar = null`); UI otomatis menampilkan inisial nama pengguna dengan warna latar belakang SimpulSekolah.
  - Satu user dapat memiliki lebih dari satu kombinasi `(role_id, school_unit_id)`.
  - Pengguna dengan role tingkat unit hanya melihat data sesuai `school_unit_id` miliknya, sedangkan Yayasan/Superadmin dapat melihat lintas unit.

### US-02 — Layar Scan Absensi QR (Mode Kiosk)
- **Sebagai** Petugas Gerbang / Admin Piket,
- **Saya ingin** membuka Layar Scan QR mode layar penuh untuk memindai kartu siswa, pegawai, atau penjemput secara cepat,
- **Agar** kehadiran harian tercatat real-time tanpa antrean panjang.
- **Acceptance Criteria:**
  - Mendukung input dari *USB/Bluetooth 2D Scanner* (*keyboard wedge*) maupun kamera perangkat.
  - Sistem otomatis mengenali pemilik token QR (Siswa, Pegawai, atau Penjemput Sah PG/TK).
  - Layar menampilkan foto profil besar, nama, kelas/jabatan, stempel waktu, badge status (*Tepat Waktu* / *Terlambat* / *Pulang*), dan suara *beep* berbeda, lalu otomatis reset dalam 2–3 detik.
  - Scan ulang kartu yang sama dalam masa *cooldown* (3–5 menit) ditolak dengan pesan informatif tanpa menggandakan data.
  - Keluar dari mode kiosk wajib memasukkan PIN petugas (`kiosk_pin_hash`).

### US-03 — Notifikasi Real-Time & Portal Multi-Anak Orang Tua
- **Sebagai** Orang Tua yang memiliki anak di jenjang berbeda (mis. TK dan SMA),
- **Saya ingin** memantau kehadiran, nilai, laporan harian, dan tagihan semua anak dari satu akun,
- **Agar** informasi sekolah mudah dipantau kapan saja.
- **Acceptance Criteria:**
  - Tersedia *Child Switcher* di bagian atas portal Orang Tua.
  - Saat berpindah anak, menu navigasi dan widget dasbor otomatis beradaptasi mengikuti jenjang anak yang dipilih (mis. menampilkan *Daily Report* & Verifikasi Penjemput saat memilih anak TK, dan menampilkan Nilai Mapel & Poin Disiplin saat memilih anak SMA).
  - Saat anak memindai QR di gerbang atau ditandai tidak hadir, notifikasi WhatsApp & Web terkirim otomatis ke Orang Tua.

### US-04 — Pengajuan & Persetujuan Izin / Sakit
- **Sebagai** Orang Tua (atau Siswa SMP/SMA),
- **Saya ingin** mengajukan izin/sakit beserta lampiran surat keterangan,
- **Agar** Wali Kelas dapat menyetujuinya dan status absensi terbarui otomatis.
- **Acceptance Criteria:**
  - Form izin mewajibkan pemilihan jenis (`izin`/`sakit`), rentang tanggal, alasan, dan lampiran opsional.
  - Saat Wali Kelas menyetujui pengajuan, status pada tabel `attendances` untuk tanggal terkait otomatis terisi `izin` atau `sakit` tanpa input ulang oleh guru.
  - Jika siswa tetap datang dan melakukan scan QR pada tanggal izin, status otomatis diperbarui menjadi `hadir` dengan catatan audit log.

### US-05 — Penilaian Dinamis Lintas Jenjang & E-Rapor
- **Sebagai** Guru Mapel / Guru Kelas / Guru PAUD,
- **Saya ingin** menginput penilaian sesuai format jenjang dan mengirimkannya untuk validasi berjenjang,
- **Agar** penerbitan rapor akurat dan sesuai standar tiap jenjang.
- **Acceptance Criteria:**
  - Form input nilai merender komponen berdasarkan `assessment_templates` jenjang aktif (naratif + media untuk PG/TK; angka + deskripsi capaian kompetensi untuk SD–SMA).
  - Alur status rapor berjalan berurutan: `draft` -> `submitted_homeroom` (dicek Wali Kelas) -> `approved_principal` (disetujui & dikunci Kepala Sekolah) -> `published`.
  - Nilai yang sudah dikunci (`locked_at != null`) tidak dapat diubah lagi oleh guru.

### US-06 — Persetujuan & Monitoring Kepala Sekolah
- **Sebagai** Kepala Sekolah,
- **Saya ingin** memantau kehadiran harian, progres pengisian nilai guru, dan menyetujui e-rapor unit saya,
- **Agar** kualitas layanan akademik terkendali sebelum rapor dibagikan.
- **Acceptance Criteria:**
  - Dasbor menampilkan ringkasan kehadiran siswa & guru hari ini, daftar kelas yang belum lengkap nilainya, dan tombol *Approve & Lock* rapor per kelas.

---

## Fase 2: SPMB Online & Keuangan Terpadu

### US-07 — Pendaftaran SPMB Online & Konversi Siswa Aktif
- **Sebagai** Calon Siswa / Orang Tua Pendaftar,
- **Saya ingin** mendaftar online, mengunggah berkas, memantau status seleksi, dan melakukan daftar ulang,
- **Agar** proses penerimaan siswa baru transparan tanpa antre di sekolah.
- **Acceptance Criteria:**
  - Pendaftar mengisi formulir sesuai jenjang tujuan dan mengunggah dokumen persyaratan.
  - Setelah dinyatakan lulus oleh Panitia/TU dan melunasi tagihan daftar ulang, 1 klik aksi dari TU mengonversi data pendaftar menjadi `students` aktif dan menautkannya ke profil `parents`.

### US-08 — Tagihan SPP/Non-SPP & Pembayaran Otomatis
- **Sebagai** Bendahara,
- **Saya ingin** menerbitkan tagihan massal sesuai komponen biaya jenjang dan menerima rekonsiliasi pembayaran online otomatis,
- **Agar** pencatatan kas dan tunggakan selalu akurat.
- **Acceptance Criteria:**
  - Seluruh input nominal biaya menggunakan format Rupiah (`Rp 500.000`) dan tersimpan sebagai bilangan bulat di database.
  - Saat Orang Tua membayar melalui *payment gateway*, *webhook* mengubah status invoice menjadi `paid`, menerbitkan kuitansi PDF, dan memperbarui angka kas secara langsung.

### US-09 — Dashboard Konsolidasi Yayasan
- **Sebagai** Pengurus Yayasan,
- **Saya ingin** melihat ringkasan jumlah siswa, pendapatan, tunggakan, dan beban gaji lintas seluruh unit jenjang,
- **Agar** pengambilan keputusan strategis dan persetujuan anggaran berbasis data real-time.
- **Acceptance Criteria:**
  - Tersedia filter tampilan **Semua Unit** maupun per **Unit Jenjang (PG/TK/SD/SMP/SMA)**.
  - Pengajuan anggaran besar dari unit masuk ke antrean persetujuan Yayasan.

---

## Fase 3 & 4: Kepegawaian, LMS, BK & Modul Khusus Jenjang

### US-10 — Absensi Pegawai ke Penggajian & Slip Gaji Digital
- **Sebagai** Kepegawaian (HR) & Bendahara,
- **Saya ingin** menarik rekap kehadiran QR dan cuti pegawai langsung ke perhitungan gaji bulanan,
- **Agar** proses penggajian cepat dan slip gaji dapat diunduh pegawai di akun masing-masing.
- **Acceptance Criteria:**
  - Jumlah hadir, terlambat, izin/cuti, dan alpha pegawai terhitung otomatis per periode gaji.
  - Setelah disetujui, slip gaji PDF otomatis tersedia di portal masing-masing guru/pegawai.

### US-11 — Catatan Konseling Rahasia (BK) & Poin Disiplin
- **Sebagai** Guru BK (SMP/SMA),
- **Saya ingin** mencatat hasil konseling siswa secara rahasia serta mengelola poin disiplin,
- **Agar** pendampingan siswa berjalan aman tanpa kebocoran privasi.
- **Acceptance Criteria:**
  - Tabel/halaman `counseling_notes` hanya dapat diakses oleh role `guru_bk` pada unit terkait (terisolasi dari Guru Mapel, TU, maupun Orang Tua).

### US-12 — Laporan Harian PAUD & Verifikasi Penjemput
- **Sebagai** Guru PAUD (PG/TK),
- **Saya ingin** mengisi laporan aktivitas harian anak (makan, tidur, toilet, mood, foto) dan memverifikasi penjemput saat pulang,
- **Agar** orang tua merasa tenang dan keamanan anak terjamin.
- **Acceptance Criteria:**
  - Foto kegiatan hanya dapat dibagikan/ditampilkan sesuai flag `photo_publish_consent` pada profil siswa.
  - Saat penjemputan, petugas/guru memindai QR penjemput atau mencocokkan foto penjemput terdaftar sebelum mencatat log serah-terima.
