<?php

namespace App\Models;

use App\Enums\ReportCardStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'student_enrollment_id',
    'academic_year_id',
    'status',
    'homeroom_notes',
    'approved_by_user_id',
    'locked_at',
    'published_at',
    'dapodik_exported_at',
    'pdf_path',
])]
class ReportCard extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ReportCardStatus::class,
            'locked_at' => 'datetime',
            'published_at' => 'datetime',
            'dapodik_exported_at' => 'datetime',
        ];
    }

    public function studentEnrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }
}
