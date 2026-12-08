# 04 — Design System & Arsitektur Komponen React (shadcn/ui)
**Referensi Visual:** Kerapian struktur form, card, radius, dan shadow ala **BuildWithAngga** dipadukan dengan identitas warna resmi **SimpulSekolah**.  
**Stack Frontend:** React 19 + Inertia.js v2 + TypeScript + Tailwind CSS + shadcn/ui + Laravel Wayfinder.

---

## 1. Visual Tokens (Warna, Radius, Shadow & Tipografi)

### 1.1 Palet Warna Brand SimpulSekolah
| Token | Hex | Penggunaan Utama |
| :--- | :--- | :--- |
| **Simpul Blue (Primary)** | `#1E5AA8` | Tombol aksi utama, simpul pusat, link aktif, indikator fokus input. |
| **Simpul Green (Success)** | `#2E9E6B` | Status hadir/lunas, toast sukses, aksen kata "Sekolah", badge positif. |
| **Simpul Orange (Warning)** | `#F5A623` | Status terlambat/menunggu persetujuan, toast peringatan, aksen perhatian. |
| **Simpul Navy (Dark Surface)** | `#12294A` | Sidebar/header mode gelap, teks judul utama ber-kontras tinggi. |
| **Canvas Background** | `#F7F9FC` | Latar belakang utama area konten agar card putih tampil kontras dan bersih. |
| **Card Surface** | `#FFFFFF` | Latar belakang card, modal, form container, dan tabel. |
| **Subtle Border** | `#E5EAF2` | Garis tepi card dan input (`1px solid #E5EAF2`) yang halus dan tidak berat. |

### 1.2 Border Radius & Elevation (Gaya Rapi BuildWithAngga)
- **Card Container & Modal:** `rounded-2xl` (`16px`) dengan padding lega (`p-6` atau `p-7`), border `border-slate-200/80`, dan shadow lembut: `shadow-[0_4px_20px_-2px_rgba(18,41,74,0.05)]`.
- **Form Input, Select & DatePicker:** `rounded-xl` (`12px`), tinggi konsisten `h-11` (`44px`), latar `bg-white`, border `border-slate-200`, saat fokus berubah menjadi `border-[#1E5AA8] ring-4 ring-[#1E5AA8]/10`.
- **Button:** `rounded-xl` (`12px`), tinggi `h-11` untuk aksi utama form dan `h-9 rounded-lg` untuk aksi baris tabel.
- **Badge & Pill:** `rounded-full` dengan warna latar lembut (`bg-emerald-50 text-emerald-700`, `bg-amber-50 text-amber-700`, `bg-rose-50 text-rose-700`).
- **Tipografi:** `Plus Jakarta Sans` (utama untuk heading & UI) dipadukan dengan `tabular-nums` untuk seluruh angka nominal Rupiah, jam scan QR, dan statistik dasbor.

---

## 2. Struktur Folder Frontend (`resources/js/`)

Menyesuaikan langsung dengan struktur Laravel 13 React Starter Kit:

```text
resources/js/
├── actions/                  # Auto-generated Wayfinder (Controller actions)
├── routes/                   # Auto-generated Wayfinder (Named routes)
├── wayfinder/                # Core Wayfinder
├── types/
│   ├── index.d.ts            # Shared props (auth, flash, sidebar)
│   └── simpul.d.ts           # SchoolUnit, Student, Attendance, Invoice, RoleScope
├── lib/
│   ├── utils.ts              # cn() bawaan shadcn/ui
│   ├── formatters.ts         # formatRupiah, parseRupiah, formatTanggalID, formatPhoneID
│   └── toast.ts              # Wrapper Sonner (toastSuccess, toastWarning, toastError)
├── hooks/
│   ├── use-active-unit.ts    # Baca unit jenjang aktif & role switcher
│   └── use-qr-scanner.ts     # Handle webcam + USB keyboard-wedge scanner & cooldown
├── layouts/
│   ├── app-layout.tsx        # Dashboard utama (Sidebar dinamis per role & jenjang)
│   ├── kiosk-layout.tsx      # Fullscreen Layar Scan QR (tanpa sidebar, lock PIN)
│   └── portal-layout.tsx     # Layout mobile-first Portal Orang Tua & Siswa
├── components/
│   ├── ui/                   # Komponen murni shadcn/ui
│   └── simpul/               # Komponen standar wajib SimpulSekolah:
│       ├── page-header.tsx       # Breadcrumb + Title + Description + Action Slot
│       ├── form-field.tsx        # Label + tanda * merah jika required + pesan error Inertia
│       ├── currency-input.tsx    # Input Rupiah otomatis (Rp 500.000 -> integer 500000)
│       ├── date-picker.tsx       # Popover + Calendar locale Indonesia
│       ├── data-table.tsx        # TanStack Table + shadcn/ui + filter & pagination
│       ├── user-avatar.tsx       # Handle users.avatar nullable -> fallback inisial
│       └── unit-badge.tsx        # Badge jenjang (PG, TK, SD, SMP, SMA)
└── pages/
    ├── dashboard/
    ├── kiosk/
    ├── master/
    ├── academic/
    ├── paud/
    ├── spmb/
    └── finance/
```

---

## 3. Aturan Standar Wajib Tiap Halaman & Form

### 3.1 Header Halaman Wajib (`<PageHeader />`)
Setiap halaman di dalam `pages/` **wajib** merender komponen `<PageHeader />` di bagian paling atas yang memuat:
1. **Breadcrumb:** Hierarki navigasi menggunakan komponen `Breadcrumb` dari shadcn/ui + `<Link>` Wayfinder (contoh: `Beranda > Keuangan > Tagihan SPP`).
2. **Page Title:** Judul halaman (`text-2xl font-bold tracking-tight text-slate-900`).
3. **Page Description:** Penjelasan singkat fungsi halaman (`text-sm text-slate-500`).
4. **Action Slot (Opsional):** Tombol aksi utama di sisi kanan (mis. `+ Buat Tagihan Massal`).

### 3.2 Standar Form & Tanda Wajib (`*` Merah)
Setiap input di dalam form menggunakan pembungkus `<FormField label="..." required error={errors.field}>`:
- Jika prop `required={true}`, label otomatis menampilkan asterisk merah: `<span className="ml-1 text-red-500 font-semibold">*</span>`.
- Validasi error dari Inertia (`useForm().errors`) langsung ditampilkan di bawah input dengan teks merah `text-xs text-red-600` dan border input berubah merah.

### 3.3 Smart Inputs (Mempermudah Pengisian Data)
- **`<CurrencyInput />` (Rupiah Otomatis):** Saat user mengetik `1500000`, tampilan otomatis terformat menjadi `Rp 1.500.000` (dengan `tabular-nums`), sedangkan nilai yang dikirim ke Inertia `form.data` tetap bilangan bulat `1500000` agar sesuai dengan kolom `unsignedBigInteger` MySQL.
- **`<DatePicker />` (Tanggal Indonesia):** Menggunakan `Popover` + `Calendar` shadcn/ui dengan format tampilan `08 Desember 2026` (`dd MMMM yyyy` locale `id`) dan nilai backend `YYYY-MM-DD`.
- **`<PhoneInput />`:** Prefiks `+62` / `08` otomatis membersihkan spasi/tanda hubung agar siap dikirim ke API WhatsApp.
- **`<UserAvatar />` (Avatar Nullable):** Menerima prop `user={{ name, avatar }}`. Jika `avatar` berisi path, tampilkan `<AvatarImage src={`/storage/${user.avatar}`} />`; jika `null`, tampilkan `<AvatarFallback>` berisi 2 huruf inisial nama dengan warna konsisten.

---

## 4. Matriks Komponen `shadcn/ui` yang Digunakan

| Kategori UI | Komponen `shadcn/ui` | Penerapan di SimpulSekolah |
| :--- | :--- | :--- |
| **Navigasi & Struktur** | `Breadcrumb`, `Sidebar`, `Tabs`, `Separator`, `DropdownMenu` | Breadcrumb wajib tiap page, navigasi sidebar dinamis per role, *Child Switcher* Orang Tua, dan tab per jenjang. |
| **Layout & Kontainer** | `Card`, `Dialog`, `Sheet`, `ScrollArea`, `Accordion` | Card form/statistik ala BuildWithAngga, modal approval izin/rapor, drawer detail siswa di mobile, dan log scan QR. |
| **Form & Input Pintar** | `Input`, `Label`, `Textarea`, `Select`, `Combobox` (`Popover` + `Command`), `Calendar`, `Checkbox`, `Switch`, `RadioGroup` | Form master data, pencarian siswa/kelas cepat (`Combobox`), `DatePicker`, toggle modul PAUD/BK, dan persetujuan izin publikasi foto. |
| **Tabel & Data** | `Table` + `@tanstack/react-table`, `Pagination`, `Badge`, `Avatar`, `Skeleton`, `Progress` | `DataTable` server-side (siswa, tagihan SPP, rekap absensi, nilai), badge status hadir/lunas, `<UserAvatar />` nullable, dan loading skeleton. |
| **Notifikasi & Feedback** | `Sonner`, `Alert`, `AlertDialog`, `Tooltip` | Toast notifikasi global, peringatan tunggakan/cutoff, konfirmasi sebelum *Lock E-Rapor* atau *Revoke QR*, dan tooltip ikon aksi. |

---

## 5. Konfigurasi Sonner Toast (Green, Orange, Danger)

Seluruh notifikasi pop-up distandardisasi melalui helper `resources/js/lib/toast.ts` menggunakan **Sonner** (`position="top-right"`, `richColors`):

```ts
// resources/js/lib/toast.ts
import { toast } from 'sonner';

export const notify = {
  // Green (#2E9E6B) — Simpan data, scan QR berhasil, pembayaran lunas, rapor disetujui
  success: (title: string, description?: string) =>
    toast.success(title, {
      description,
      className: 'border-emerald-200 bg-emerald-50 text-emerald-950',
    }),

  // Orange (#F5A623) — Terlambat scan QR, masa cooldown scan, data belum lengkap
  warning: (title: string, description?: string) =>
    toast.warning(title, {
      description,
      className: 'border-amber-200 bg-amber-50 text-amber-950',
    }),

  // Danger (Red) — Token QR tidak valid/revoked, gagal validasi form, gagal pembayaran
  error: (title: string, description?: string) =>
    toast.error(title, {
      description,
      className: 'border-rose-200 bg-rose-50 text-rose-950',
    }),
};
```
