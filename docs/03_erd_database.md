# 03 — Entity Relationship Diagram (ERD) & Skema Database MySQL
**Database:** MySQL (`DB_DATABASE=simpul_sekolah`) — Laravel 13 Migrations

---

## 1. Diagram Relasi Entitas (Mermaid)

```mermaid
erDiagram
    foundations ||--o{ school_units : has
    school_units ||--o{ academic_years : has
    school_units ||--o{ classrooms : has
    school_units ||--o{ subjects : has
    school_units ||--o{ fee_components : defines
    school_units ||--o{ assessment_templates : configures

    users ||--o{ user_role_scopes : assigned
    roles ||--o{ user_role_scopes : grants
    school_units ||--o{ user_role_scopes : scopes
    users ||--o| students : "optional_account"
    users ||--o| parents : "profile"
    users ||--o| employees : "profile"
    users ||--o{ qr_tokens : owns
    users ||--o{ activity_logs : triggers

    parents }o--o{ students : "student_parent"
    students ||--o{ student_enrollments : "lifetime_history"
    academic_years ||--o{ student_enrollments : period
    classrooms ||--o{ student_enrollments : placed_in
    employees ||--o{ classrooms : homeroom_teacher

    students ||--o{ attendances : records
    employees ||--o{ attendances : records
    students ||--o{ leave_requests : submits
    students ||--o{ pickup_authorizations : allows
    pickup_authorizations ||--o{ pickup_logs : verified_by
    students ||--o{ daily_reports : "paud_daily"
    students ||--o{ student_health_records : health_info

    student_enrollments ||--o{ grades : receives
    subjects ||--o{ grades : for_subject
    student_enrollments ||--o{ report_cards : generates
    students ||--o{ counseling_notes : "bk_confidential"
    students ||--o{ discipline_points : tracks

    school_units ||--o{ spmb_registrations : receives
    students ||--o{ invoices : billed
    invoices ||--o{ invoice_items : contains
    fee_components ||--o{ invoice_items : references
    invoices ||--o{ payments : paid_by
    employees ||--o{ payrolls : receives

    users {
        bigint id PK
        bigint foundation_id FK
        string name
        string email UK
        string phone nullable
        string password
        string avatar nullable "Path foto storage/public, nullable (fallback inisial)"
        string kiosk_pin_hash nullable
        boolean is_active
        timestamp last_login_at nullable
    }
```

---

## 2. Detail Skema Tabel per Modul

### 2.1 Tenant, Master Data & Konfigurasi Jenjang

#### `foundations`
- `id` (PK), `name` (string), `code` (string unique), `logo` (string nullable), `address` (text nullable), `phone` (string nullable), `timestamps`

#### `school_units`
- `id` (PK), `foundation_id` (FK -> `foundations`), `name` (string, mis. "SD Islam Simpul Bangsa"), `level` (enum: `playgroup`, `tk`, `sd`, `smp`, `sma`), `npsn` (string nullable), `address` (text nullable), `settings` (JSON: `check_in_time`, `late_tolerance_minutes`, `check_out_time`, `alpha_cutoff_time`, `enable_daily_report`, `enable_pickup_verification`, `enable_bk`, `allow_student_login`), `is_active` (boolean default true), `timestamps`

#### `academic_years`
- `id` (PK), `school_unit_id` (FK -> `school_units`), `name` (string, mis. "2026/2027"), `semester` (enum: `ganjil`, `genap`), `start_date` (date), `end_date` (date), `is_active` (boolean default false), `timestamps`

#### `classrooms`
- `id` (PK), `school_unit_id` (FK), `academic_year_id` (FK), `homeroom_teacher_id` (FK -> `employees` nullable), `grade_level` (string, mis. "PG-A", "TK-B", "1", "7", "10-IPA-1"), `name` (string), `capacity` (unsignedSmallInteger default 30), `timestamps`

#### `subjects`
- `id` (PK), `school_unit_id` (FK), `code` (string), `name` (string), `category` (enum: `wajib`, `peminatan`, `muatan_lokal`, `pengembangan_diri`), `is_active` (boolean default true), `timestamps`

#### `schedules`
- `id` (PK), `classroom_id` (FK), `subject_id` (FK nullable — nullable untuk kegiatan harian PG/TK), `teacher_id` (FK -> `employees` nullable), `day_of_week` (tinyInteger 1–7), `start_time` (time), `end_time` (time), `activity_title` (string nullable), `room_name` (string nullable), `timestamps`

---

### 2.2 Autentikasi, User (`avatar` Nullable) & Multi-Role RBAC

#### `users`
- `id` (PK)
- `foundation_id` (FK -> `foundations` nullable)
- `name` (string)
- `email` (string unique)
- `phone` (string nullable, index — untuk integrasi notifikasi WhatsApp)
- `password` (string)
- `avatar` (string nullable — path relatif di disk `public`, mis. `avatars/usr_01.webp`; jika `null`, frontend merender komponen `<UserAvatar />` berisi inisial nama)
- `kiosk_pin_hash` (string nullable — PIN 6 digit untuk keluar dari Layar Scan QR atau akses input manual darurat)
- `is_active` (boolean default true)
- `last_login_at` (timestamp nullable)
- `remember_token`, `timestamps`, `softDeletes`

#### `roles` & `permissions` (Spatie Laravel Permission)
- Tabel standar Spatie (`roles`, `permissions`, `model_has_permissions`, `role_has_permissions`).

#### `user_role_scopes`
- `id` (PK)
- `user_id` (FK -> `users` cascadeOnDelete)
- `role_id` (FK -> `roles` cascadeOnDelete)
- `school_unit_id` (FK -> `school_units` nullable — `null` berarti akses tingkat Yayasan/Superadmin lintas unit)
- `is_default` (boolean default false — menentukan konteks awal saat user login)
- `timestamps`
- *Unique constraint:* `(user_id, role_id, school_unit_id)`

---

### 2.3 Identitas Siswa Seumur Hidup, Orang Tua & Pegawai

#### `students`
- `id` (PK)
- `foundation_id` (FK -> `foundations`)
- `current_unit_id` (FK -> `school_units`)
- `user_id` (FK -> `users` nullable — terisi hanya untuk jenjang SMP/SMA atau SD kelas tinggi yang diizinkan login)
- `nis_yayasan` (string unique — identitas permanen lintas jenjang dalam yayasan)
- `nisn` (string nullable, index)
- `full_name` (string)
- `nickname` (string nullable)
- `gender` (enum: `L`, `P`)
- `birth_place` (string), `birth_date` (date)
- `photo` (string nullable — foto profil resmi untuk verifikasi Layar Scan QR & kartu pelajar)
- `photo_publish_consent` (boolean default false — izin publikasi foto kegiatan dari orang tua)
- `status` (enum: `active`, `graduated`, `transferred`, `withdrawn`)
- `timestamps`, `softDeletes`

#### `parents`
- `id` (PK), `user_id` (FK -> `users` unique), `nik` (string nullable), `occupation` (string nullable), `address` (text nullable), `emergency_phone` (string nullable), `timestamps`

#### `student_parent` (Pivot)
- `id` (PK), `student_id` (FK -> `students`), `parent_id` (FK -> `parents`), `relationship` (enum: `ayah`, `ibu`, `wali`), `is_primary_billing` (boolean default true), `timestamps`

#### `student_enrollments`
- `id` (PK), `student_id` (FK -> `students`), `school_unit_id` (FK -> `school_units`), `academic_year_id` (FK -> `academic_years`), `classroom_id` (FK -> `classrooms`), `roll_number` (unsignedSmallInteger nullable), `status` (enum: `active`, `promoted`, `retained`, `graduated`, `transferred`), `enrolled_at` (date), `timestamps`

#### `employees`
- `id` (PK), `foundation_id` (FK), `school_unit_id` (FK nullable — null jika staf yayasan), `user_id` (FK -> `users` unique), `nip` (string unique), `position` (string), `employment_type` (enum: `tetap`, `kontrak`, `honorer`), `base_salary` (unsignedBigInteger default 0), `join_date` (date), `timestamps`, `softDeletes`

---

### 2.4 Absensi QR Kiosk, Izin & Modul Khusus PAUD (PG/TK)

#### `qr_tokens`
- `id` (PK)
- `token` (string(64) unique — string acak terenkripsi/UUID yang di-encode ke QR Code)
- `owner_type` (string — polymorphic: `App\Models\Student`, `App\Models\Employee`, `App\Models\PickupAuthorization`)
- `owner_id` (unsignedBigInteger)
- `label` (string nullable, mis. "Kartu Pelajar Utama")
- `expires_at` (timestamp nullable)
- `revoked_at` (timestamp nullable — diisi jika kartu hilang/diganti)
- `timestamps`
- *Index:* `(owner_type, owner_id)`

#### `attendances`
- `id` (PK)
- `school_unit_id` (FK -> `school_units`)
- `academic_year_id` (FK -> `academic_years`)
- `attendable_type` (string — `App\Models\Student` atau `App\Models\Employee`)
- `attendable_id` (unsignedBigInteger)
- `date` (date)
- `check_in_at` (timestamp nullable)
- `check_out_at` (timestamp nullable)
- `status` (enum: `hadir`, `terlambat`, `izin`, `sakit`, `alpha`)
- `late_minutes` (unsignedSmallInteger default 0)
- `source` (enum: `qr_kiosk`, `manual_kiosk`, `class_teacher`, `leave_sync`, `auto_cutoff`)
- `scanned_by_user_id` (FK -> `users` nullable)
- `notes` (string nullable)
- `timestamps`
- *Unique constraint:* `(attendable_type, attendable_id, date)`

#### `leave_requests`
- `id` (PK), `student_id` (FK -> `students`), `submitted_by_user_id` (FK -> `users`), `type` (enum: `izin`, `sakit`), `start_date` (date), `end_date` (date), `reason` (text), `attachment_path` (string nullable), `status` (enum: `pending`, `approved`, `rejected`), `reviewed_by_user_id` (FK -> `users` nullable), `reviewed_at` (timestamp nullable), `timestamps`

#### `pickup_authorizations` & `pickup_logs` (Khusus PG/TK)
- `pickup_authorizations`: `id`, `student_id` (FK), `name` (string), `relationship` (string), `phone` (string), `photo_path` (string), `is_active` (boolean), `timestamps`
- `pickup_logs`: `id`, `student_id` (FK), `pickup_authorization_id` (FK nullable), `picked_up_at` (timestamp), `verified_by_user_id` (FK -> `users`), `verification_method` (enum: `qr_scan`, `photo_match`), `notes` (string nullable), `timestamps`

#### `daily_reports` & `student_health_records` (Khusus PG/TK)
- `daily_reports`: `id`, `student_id` (FK), `teacher_id` (FK -> `employees`), `report_date` (date), `activities` (JSON: `meal`, `nap`, `toilet`, `mood`, `highlight`), `photos` (JSON array path foto), `published_at` (timestamp nullable), `timestamps`
- `student_health_records`: `id`, `student_id` (FK), `allergies` (text nullable), `immunizations` (JSON nullable), `height_cm` (decimal 5,2 nullable), `weight_kg` (decimal 5,2 nullable), `recorded_at` (date), `timestamps`

---

### 2.5 Penilaian Fleksibel, E-Rapor & Konseling (BK)

#### `assessment_templates`
- `id` (PK), `school_unit_id` (FK), `academic_year_id` (FK), `name` (string), `type` (enum: `narrative_paud`, `descriptive_numeric`, `subject_numeric`), `schema` (JSON: bobot tugas/UH/UTS/UAS atau aspek perkembangan PAUD), `is_active` (boolean), `timestamps`

#### `grades`
- `id` (PK), `student_enrollment_id` (FK), `subject_id` (FK nullable), `assessment_template_id` (FK), `numeric_score` (decimal 5,2 nullable), `predicate` (string nullable), `narrative_description` (text nullable), `media_attachments` (JSON nullable), `graded_by_user_id` (FK -> `users`), `timestamps`

#### `report_cards`
- `id` (PK), `student_enrollment_id` (FK), `academic_year_id` (FK), `status` (enum: `draft`, `submitted_homeroom`, `approved_principal`, `published`), `homeroom_notes` (text nullable), `approved_by_user_id` (FK -> `users` nullable), `locked_at` (timestamp nullable), `published_at` (timestamp nullable), `dapodik_exported_at` (timestamp nullable), `pdf_path` (string nullable), `timestamps`

#### `counseling_notes` & `discipline_points` (SMP/SMA)
- `counseling_notes`: `id`, `student_id` (FK), `counselor_id` (FK -> `employees`), `session_date` (date), `category` (string), `encrypted_notes` (text — terenkripsi via Laravel Crypt), `follow_up` (text nullable), `timestamps`
- `discipline_points`: `id`, `student_id` (FK), `recorded_by_user_id` (FK -> `users`), `type` (enum: `violation`, `achievement`), `points` (integer), `description` (string), `occurred_at` (date), `timestamps`

---

### 2.6 SPMB Online, Keuangan & Penggajian

#### `spmb_registrations`
- `id` (PK), `school_unit_id` (FK), `academic_year_id` (FK), `registration_number` (string unique), `applicant_name` (string), `parent_name` (string), `parent_phone` (string), `parent_email` (string), `pathway` (enum: `reguler`, `prestasi`, `afirmasi`, `pindahan`), `documents` (JSON), `status` (enum: `submitted`, `verified`, `accepted`, `rejected`, `enrolled`), `converted_student_id` (FK -> `students` nullable), `timestamps`

#### `fee_components`, `invoices`, `invoice_items`, `payments`
- `fee_components`: `id`, `school_unit_id` (FK), `name` (string), `billing_cycle` (enum: `monthly`, `once`, `daily`), `default_amount` (unsignedBigInteger), `is_active` (boolean), `timestamps`
- `invoices`: `id`, `school_unit_id` (FK), `student_id` (FK), `invoice_number` (string unique), `billing_period` (string, mis. "2026-12"), `total_amount` (unsignedBigInteger), `paid_amount` (unsignedBigInteger default 0), `due_date` (date), `status` (enum: `unpaid`, `partial`, `paid`, `overdue`, `cancelled`), `timestamps`
- `invoice_items`: `id`, `invoice_id` (FK), `fee_component_id` (FK), `description` (string), `amount` (unsignedBigInteger), `timestamps`
- `payments`: `id`, `invoice_id` (FK), `payment_number` (string unique), `gateway` (string, mis. `midtrans`, `duitku`, `manual_cash`), `external_id` (string nullable), `payment_method` (string nullable), `amount` (unsignedBigInteger), `paid_at` (timestamp nullable), `receipt_pdf_path` (string nullable), `payload_json` (JSON nullable), `timestamps`

#### `payrolls`
- `id` (PK), `school_unit_id` (FK), `employee_id` (FK), `period_month` (string, mis. "2026-12"), `present_days` (unsignedTinyInteger), `late_days` (unsignedTinyInteger), `leave_days` (unsignedTinyInteger), `alpha_days` (unsignedTinyInteger), `base_salary` (unsignedBigInteger), `allowances` (unsignedBigInteger default 0), `deductions` (unsignedBigInteger default 0), `net_salary` (unsignedBigInteger), `status` (enum: `draft`, `approved`, `paid`), `slip_pdf_path` (string nullable), `timestamps`
