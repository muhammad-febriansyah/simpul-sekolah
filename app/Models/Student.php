<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'foundation_id',
    'current_unit_id',
    'user_id',
    'nis_yayasan',
    'nisn',
    'full_name',
    'nickname',
    'gender',
    'birth_place',
    'birth_date',
    'photo',
    'photo_publish_consent',
    'status',
])]
class Student extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'photo_publish_consent' => 'boolean',
        ];
    }

    public function foundation(): BelongsTo
    {
        return $this->belongsTo(Foundation::class);
    }

    public function currentUnit(): BelongsTo
    {
        return $this->belongsTo(SchoolUnit::class, 'current_unit_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(ParentProfile::class, 'student_parent', 'student_id', 'parent_id')
            ->withPivot(['relationship', 'is_primary_billing'])
            ->withTimestamps();
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(StudentEnrollment::class);
    }

    public function attendances(): MorphMany
    {
        return $this->morphMany(Attendance::class, 'attendable');
    }

    public function qrTokens(): MorphMany
    {
        return $this->morphMany(QrToken::class, 'owner');
    }

    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function pickupAuthorizations(): HasMany
    {
        return $this->hasMany(PickupAuthorization::class);
    }

    public function pickupLogs(): HasMany
    {
        return $this->hasMany(PickupLog::class);
    }

    public function dailyReports(): HasMany
    {
        return $this->hasMany(DailyReport::class);
    }

    public function healthRecords(): HasMany
    {
        return $this->hasMany(StudentHealthRecord::class);
    }

    public function counselingNotes(): HasMany
    {
        return $this->hasMany(CounselingNote::class);
    }

    public function disciplinePoints(): HasMany
    {
        return $this->hasMany(DisciplinePoint::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
