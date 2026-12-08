<?php

use App\Enums\SchoolLevel;
use App\Models\CounselingNote;
use App\Models\Employee;
use App\Models\Foundation;
use App\Models\Invoice;
use App\Models\QrToken;
use App\Models\SchoolUnit;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

it('seeds foundation, five school units, roles, multi-role scopes, multi-child parent, and qr tokens', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Foundation::count())->toBe(1)
        ->and(SchoolUnit::count())->toBe(5)
        ->and(Role::count())->toBe(20);

    $levels = SchoolUnit::pluck('level')->map(fn (SchoolLevel $level) => $level->value)->all();
    expect($levels)->toEqualCanonicalizing(['playgroup', 'tk', 'sd', 'smp', 'sma']);

    $guruSd = User::where('email', 'guru.sd@simpulsekolah.test')->firstOrFail();
    expect($guruSd->avatar)->toBeNull()
        ->and($guruSd->roleScopes()->count())->toBe(2);

    $parent = User::where('email', 'ortu@simpulsekolah.test')->firstOrFail();
    $children = $parent->parentProfile->students()->with('currentUnit')->get();
    expect($children)->toHaveCount(2)
        ->and($children->pluck('currentUnit.level')->map->value->all())->toEqualCanonicalizing(['tk', 'sma']);

    expect(QrToken::count())->toBeGreaterThanOrEqual(5)
        ->and(Invoice::count())->toBe(1);
});

it('encrypts counseling notes in database and decrypts them transparently', function () {
    $foundation = Foundation::factory()->create();
    $unit = SchoolUnit::factory()->create(['foundation_id' => $foundation->id, 'level' => SchoolLevel::Sma]);
    $counselor = Employee::factory()->create(['foundation_id' => $foundation->id, 'school_unit_id' => $unit->id]);
    $student = Student::factory()->create(['foundation_id' => $foundation->id, 'current_unit_id' => $unit->id]);

    $secretText = 'Siswa mengalami kecemasan ujian dan perlu pendampingan berkala.';

    $note = CounselingNote::create([
        'student_id' => $student->id,
        'counselor_id' => $counselor->id,
        'session_date' => '2026-12-08',
        'category' => 'Akademik',
        'encrypted_notes' => $secretText,
        'follow_up' => 'Sesi lanjutan minggu depan',
    ]);

    $rawValue = DB::table('counseling_notes')->where('id', $note->id)->value('encrypted_notes');

    expect($rawValue)->not->toBe($secretText)
        ->and($note->fresh()->encrypted_notes)->toBe($secretText);
});

it('validates qr token revocation and expiration state', function () {
    $validToken = QrToken::factory()->create([
        'expires_at' => now()->addDay(),
        'revoked_at' => null,
    ]);

    $revokedToken = QrToken::factory()->create([
        'revoked_at' => now()->subMinute(),
    ]);

    $expiredToken = QrToken::factory()->create([
        'expires_at' => now()->subMinute(),
    ]);

    expect($validToken->isValid())->toBeTrue()
        ->and($revokedToken->isValid())->toBeFalse()
        ->and($expiredToken->isValid())->toBeFalse();
});
