<?php

namespace Database\Seeders;

use App\Enums\AssessmentTemplateType;
use App\Enums\InvoiceStatus;
use App\Enums\SchoolLevel;
use App\Models\AcademicYear;
use App\Models\AssessmentTemplate;
use App\Models\Classroom;
use App\Models\Employee;
use App\Models\FeeComponent;
use App\Models\Foundation;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\ParentProfile;
use App\Models\PickupAuthorization;
use App\Models\QrToken;
use App\Models\SchoolUnit;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Subject;
use App\Models\User;
use App\Models\UserRoleScope;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DemoSchoolSeeder extends Seeder
{
    public function run(): void
    {
        $foundation = Foundation::firstOrCreate(
            ['code' => 'YYS-SB01'],
            [
                'name' => 'Yayasan Pendidikan Simpul Bangsa',
                'address' => 'Jl. Pendidikan No. 1, Jakarta Selatan',
                'phone' => '0217654321',
            ],
        );

        $unitDefinitions = [
            [
                'level' => SchoolLevel::Playgroup,
                'name' => 'PG Simpul Bangsa',
                'npsn' => '20190001',
                'grade' => 'PG-A',
                'class_name' => 'PG Bintang Kecil',
                'spp' => 450000,
                'template_type' => AssessmentTemplateType::NarrativePaud,
                'settings' => [
                    'check_in_time' => '08:00',
                    'late_tolerance_minutes' => 15,
                    'check_out_time' => '11:00',
                    'alpha_cutoff_time' => '09:30',
                    'enable_daily_report' => true,
                    'enable_pickup_verification' => true,
                    'enable_bk' => false,
                    'allow_student_login' => false,
                ],
            ],
            [
                'level' => SchoolLevel::Tk,
                'name' => 'TK Simpul Bangsa',
                'npsn' => '20190002',
                'grade' => 'TK-B',
                'class_name' => 'TK-B Ceria',
                'spp' => 500000,
                'template_type' => AssessmentTemplateType::NarrativePaud,
                'settings' => [
                    'check_in_time' => '07:30',
                    'late_tolerance_minutes' => 15,
                    'check_out_time' => '11:30',
                    'alpha_cutoff_time' => '09:00',
                    'enable_daily_report' => true,
                    'enable_pickup_verification' => true,
                    'enable_bk' => false,
                    'allow_student_login' => false,
                ],
            ],
            [
                'level' => SchoolLevel::Sd,
                'name' => 'SD Islam Simpul Bangsa',
                'npsn' => '20190003',
                'grade' => '4',
                'class_name' => '4A Al-Farabi',
                'spp' => 650000,
                'template_type' => AssessmentTemplateType::DescriptiveNumeric,
                'settings' => [
                    'check_in_time' => '07:00',
                    'late_tolerance_minutes' => 15,
                    'check_out_time' => '13:30',
                    'alpha_cutoff_time' => '08:30',
                    'enable_daily_report' => false,
                    'enable_pickup_verification' => false,
                    'enable_bk' => false,
                    'allow_student_login' => false,
                ],
            ],
            [
                'level' => SchoolLevel::Smp,
                'name' => 'SMP Simpul Bangsa',
                'npsn' => '20190004',
                'grade' => '7',
                'class_name' => '7A Ibnu Sina',
                'spp' => 800000,
                'template_type' => AssessmentTemplateType::SubjectNumeric,
                'settings' => [
                    'check_in_time' => '07:00',
                    'late_tolerance_minutes' => 10,
                    'check_out_time' => '14:30',
                    'alpha_cutoff_time' => '08:30',
                    'enable_daily_report' => false,
                    'enable_pickup_verification' => false,
                    'enable_bk' => true,
                    'allow_student_login' => true,
                ],
            ],
            [
                'level' => SchoolLevel::Sma,
                'name' => 'SMA Simpul Bangsa',
                'npsn' => '20190005',
                'grade' => '10-IPA-1',
                'class_name' => '10 IPA 1',
                'spp' => 950000,
                'template_type' => AssessmentTemplateType::SubjectNumeric,
                'settings' => [
                    'check_in_time' => '07:00',
                    'late_tolerance_minutes' => 10,
                    'check_out_time' => '15:00',
                    'alpha_cutoff_time' => '08:30',
                    'enable_daily_report' => false,
                    'enable_pickup_verification' => false,
                    'enable_bk' => true,
                    'allow_student_login' => true,
                ],
            ],
        ];

        $units = [];
        $academicYears = [];
        $classrooms = [];
        $sppComponents = [];

        foreach ($unitDefinitions as $def) {
            $unit = SchoolUnit::firstOrCreate(
                ['foundation_id' => $foundation->id, 'level' => $def['level']->value],
                [
                    'name' => $def['name'],
                    'npsn' => $def['npsn'],
                    'address' => $foundation->address,
                    'settings' => $def['settings'],
                    'is_active' => true,
                ],
            );

            $academicYear = AcademicYear::firstOrCreate(
                ['school_unit_id' => $unit->id, 'name' => '2026/2027', 'semester' => 'ganjil'],
                [
                    'start_date' => '2026-07-13',
                    'end_date' => '2026-12-18',
                    'is_active' => true,
                ],
            );

            $classroom = Classroom::firstOrCreate(
                [
                    'school_unit_id' => $unit->id,
                    'academic_year_id' => $academicYear->id,
                    'name' => $def['class_name'],
                ],
                [
                    'grade_level' => $def['grade'],
                    'capacity' => 28,
                ],
            );

            AssessmentTemplate::firstOrCreate(
                [
                    'school_unit_id' => $unit->id,
                    'academic_year_id' => $academicYear->id,
                    'name' => 'Template Penilaian '.$def['level']->shortLabel().' 2026/2027',
                ],
                [
                    'type' => $def['template_type'],
                    'schema' => $def['template_type'] === AssessmentTemplateType::NarrativePaud
                        ? ['aspects' => ['Nilai Agama & Budi Pekerti', 'Jati Diri', 'Literasi & STEAM']]
                        : ['weights' => ['tugas' => 20, 'uh' => 30, 'uts' => 20, 'uas' => 30]],
                    'is_active' => true,
                ],
            );

            $sppComponent = FeeComponent::firstOrCreate(
                ['school_unit_id' => $unit->id, 'name' => 'SPP Bulanan'],
                [
                    'billing_cycle' => 'monthly',
                    'default_amount' => $def['spp'],
                    'is_active' => true,
                ],
            );

            if (in_array($def['level'], [SchoolLevel::Sd, SchoolLevel::Smp, SchoolLevel::Sma], true)) {
                foreach ([
                    ['code' => 'MTK', 'name' => 'Matematika', 'category' => 'wajib'],
                    ['code' => 'BIN', 'name' => 'Bahasa Indonesia', 'category' => 'wajib'],
                    ['code' => 'BIG', 'name' => 'Bahasa Inggris', 'category' => 'wajib'],
                ] as $subj) {
                    Subject::firstOrCreate(
                        ['school_unit_id' => $unit->id, 'code' => $subj['code']],
                        ['name' => $subj['name'], 'category' => $subj['category'], 'is_active' => true],
                    );
                }
            }

            $key = $def['level']->value;
            $units[$key] = $unit;
            $academicYears[$key] = $academicYear;
            $classrooms[$key] = $classroom;
            $sppComponents[$key] = $sppComponent;
        }

        // 1. Superadmin & Yayasan (lintas unit)
        $superadmin = $this->createUserWithScope($foundation, 'Superadmin Simpul', 'superadmin@simpulsekolah.test', '081100000001', 'superadmin', null);
        $this->createUserWithScope($foundation, 'Ketua Yayasan', 'yayasan@simpulsekolah.test', '081100000002', 'yayasan', null);

        // 2. Kepala Sekolah SD, TU, Bendahara, Kiosk
        $this->createUserWithScope($foundation, 'Kepala Sekolah SD', 'kepsek.sd@simpulsekolah.test', '081100000003', 'kepala_sekolah', $units['sd']);
        $this->createUserWithScope($foundation, 'Staff TU SD', 'tu@simpulsekolah.test', '081100000004', 'tu', $units['sd']);
        $this->createUserWithScope($foundation, 'Bendahara Sekolah', 'bendahara@simpulsekolah.test', '081100000005', 'bendahara', $units['sd']);

        $kioskUser = $this->createUserWithScope($foundation, 'Petugas Gerbang Kiosk', 'kiosk@simpulsekolah.test', '081100000006', 'petugas_kiosk', $units['sd']);
        $kioskUser->update(['kiosk_pin_hash' => Hash::make('123456')]);

        // 3. Guru SD (Multi-role: guru_kelas + wali_kelas)
        $guruSdUser = $this->createUserWithScope($foundation, 'Budi Santoso, S.Pd.', 'guru.sd@simpulsekolah.test', '081100000007', 'guru_kelas', $units['sd']);
        $this->attachRoleScope($guruSdUser, 'wali_kelas', $units['sd'], false);
        $guruSdEmployee = Employee::firstOrCreate(
            ['user_id' => $guruSdUser->id],
            [
                'foundation_id' => $foundation->id,
                'school_unit_id' => $units['sd']->id,
                'nip' => '19880101202001',
                'position' => 'Guru Kelas 4A',
                'employment_type' => 'tetap',
                'base_salary' => 5500000,
                'join_date' => '2020-07-01',
            ],
        );
        $classrooms['sd']->update(['homeroom_teacher_id' => $guruSdEmployee->id]);
        $this->ensureQrToken($guruSdEmployee, 'Kartu Pegawai Guru SD');

        // 4. Guru PAUD (TK) & Guru BK (SMA)
        $guruPaudUser = $this->createUserWithScope($foundation, 'Siti Aminah, S.Pd.AUD', 'guru.paud@simpulsekolah.test', '081100000008', 'guru_paud', $units['tk']);
        $guruPaudEmployee = Employee::firstOrCreate(
            ['user_id' => $guruPaudUser->id],
            [
                'foundation_id' => $foundation->id,
                'school_unit_id' => $units['tk']->id,
                'nip' => '19920512202101',
                'position' => 'Guru TK-B',
                'employment_type' => 'tetap',
                'base_salary' => 4500000,
                'join_date' => '2021-07-01',
            ],
        );
        $classrooms['tk']->update(['homeroom_teacher_id' => $guruPaudEmployee->id]);
        $this->ensureQrToken($guruPaudEmployee, 'Kartu Pegawai Guru TK');

        $guruBkUser = $this->createUserWithScope($foundation, 'Dra. Ratna Dewi', 'guru.bk@simpulsekolah.test', '081100000009', 'guru_bk', $units['sma']);
        Employee::firstOrCreate(
            ['user_id' => $guruBkUser->id],
            [
                'foundation_id' => $foundation->id,
                'school_unit_id' => $units['sma']->id,
                'nip' => '19850915201901',
                'position' => 'Guru BK SMA',
                'employment_type' => 'tetap',
                'base_salary' => 6000000,
                'join_date' => '2019-07-01',
            ],
        );

        // 5. Orang Tua Multi-Anak (anak di TK dan SMA)
        $parentUser = $this->createUserWithScope($foundation, 'Ahmad Hidayat', 'ortu@simpulsekolah.test', '081234567890', 'orang_tua', $units['tk']);
        $this->attachRoleScope($parentUser, 'orang_tua', $units['sma'], false);

        $parentProfile = ParentProfile::firstOrCreate(
            ['user_id' => $parentUser->id],
            [
                'nik' => '3174011205850001',
                'occupation' => 'Pegawai Swasta',
                'address' => 'Jl. Kemang Raya No. 12, Jakarta Selatan',
                'emergency_phone' => '081234567891',
            ],
        );

        // Anak 1: TK (tanpa akun user siswa)
        $studentTk = Student::firstOrCreate(
            ['nis_yayasan' => 'SB-2026-0001'],
            [
                'foundation_id' => $foundation->id,
                'current_unit_id' => $units['tk']->id,
                'user_id' => null,
                'full_name' => 'Aisyah Putri Hidayat',
                'nickname' => 'Aisyah',
                'gender' => 'P',
                'birth_place' => 'Jakarta',
                'birth_date' => '2021-04-12',
                'photo_publish_consent' => true,
                'status' => 'active',
            ],
        );
        $studentTk->parents()->syncWithoutDetaching([
            $parentProfile->id => ['relationship' => 'ayah', 'is_primary_billing' => true],
        ]);
        StudentEnrollment::firstOrCreate(
            [
                'student_id' => $studentTk->id,
                'academic_year_id' => $academicYears['tk']->id,
            ],
            [
                'school_unit_id' => $units['tk']->id,
                'classroom_id' => $classrooms['tk']->id,
                'roll_number' => 1,
                'status' => 'active',
                'enrolled_at' => '2026-07-13',
            ],
        );
        $this->ensureQrToken($studentTk, 'Kartu Pelajar TK');

        $pickupAuth = PickupAuthorization::firstOrCreate(
            ['student_id' => $studentTk->id, 'name' => 'Ahmad Hidayat'],
            [
                'relationship' => 'Ayah',
                'phone' => '081234567890',
                'photo_path' => 'pickups/default-ayah.webp',
                'is_active' => true,
            ],
        );
        $this->ensureQrToken($pickupAuth, 'QR Penjemput Sah TK');

        // Anak 2: SMA (dengan akun user siswa mandiri)
        $studentSmaUser = $this->createUserWithScope($foundation, 'Raka Pratama Hidayat', 'siswa.sma@simpulsekolah.test', '081299990001', 'siswa', $units['sma']);
        $studentSma = Student::firstOrCreate(
            ['nis_yayasan' => 'SB-2026-0002'],
            [
                'foundation_id' => $foundation->id,
                'current_unit_id' => $units['sma']->id,
                'user_id' => $studentSmaUser->id,
                'nisn' => '0109876543',
                'full_name' => 'Raka Pratama Hidayat',
                'nickname' => 'Raka',
                'gender' => 'L',
                'birth_place' => 'Jakarta',
                'birth_date' => '2010-08-20',
                'photo_publish_consent' => true,
                'status' => 'active',
            ],
        );
        $studentSma->parents()->syncWithoutDetaching([
            $parentProfile->id => ['relationship' => 'ayah', 'is_primary_billing' => true],
        ]);
        StudentEnrollment::firstOrCreate(
            [
                'student_id' => $studentSma->id,
                'academic_year_id' => $academicYears['sma']->id,
            ],
            [
                'school_unit_id' => $units['sma']->id,
                'classroom_id' => $classrooms['sma']->id,
                'roll_number' => 1,
                'status' => 'active',
                'enrolled_at' => '2026-07-13',
            ],
        );
        $this->ensureQrToken($studentSma, 'Kartu Pelajar SMA');

        // Sample Invoice SPP untuk siswa SMA
        $invoice = Invoice::firstOrCreate(
            ['invoice_number' => 'INV-SMA-202612-0001'],
            [
                'school_unit_id' => $units['sma']->id,
                'student_id' => $studentSma->id,
                'billing_period' => '2026-12',
                'total_amount' => 950000,
                'paid_amount' => 0,
                'due_date' => '2026-12-20',
                'status' => InvoiceStatus::Unpaid,
            ],
        );

        InvoiceItem::firstOrCreate(
            [
                'invoice_id' => $invoice->id,
                'fee_component_id' => $sppComponents['sma']->id,
            ],
            [
                'description' => 'SPP Bulanan Desember 2026',
                'amount' => 950000,
            ],
        );

        // Keep reference so static analysis does not flag unused
        unset($superadmin);
    }

    private function createUserWithScope(
        Foundation $foundation,
        string $name,
        string $email,
        string $phone,
        string $roleName,
        ?SchoolUnit $unit,
    ): User {
        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'foundation_id' => $foundation->id,
                'name' => $name,
                'phone' => $phone,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'avatar' => null,
                'is_active' => true,
            ],
        );

        $this->attachRoleScope($user, $roleName, $unit, true);

        return $user;
    }

    private function attachRoleScope(User $user, string $roleName, ?SchoolUnit $unit, bool $isDefault): void
    {
        $role = Role::where('name', $roleName)->firstOrFail();

        if (! $user->hasRole($role)) {
            $user->assignRole($role);
        }

        UserRoleScope::firstOrCreate(
            [
                'user_id' => $user->id,
                'role_id' => $role->id,
                'school_unit_id' => $unit?->id,
            ],
            [
                'is_default' => $isDefault,
            ],
        );
    }

    private function ensureQrToken(Student|Employee|PickupAuthorization $owner, string $label): void
    {
        if ($owner->qrTokens()->exists()) {
            return;
        }

        QrToken::create([
            'token' => Str::random(40),
            'owner_type' => $owner::class,
            'owner_id' => $owner->id,
            'label' => $label,
        ]);
    }
}
