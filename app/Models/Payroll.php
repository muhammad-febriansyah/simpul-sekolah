<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'school_unit_id',
    'employee_id',
    'period_month',
    'present_days',
    'late_days',
    'leave_days',
    'alpha_days',
    'base_salary',
    'allowances',
    'deductions',
    'net_salary',
    'status',
    'slip_pdf_path',
])]
class Payroll extends Model
{
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'present_days' => 'integer',
            'late_days' => 'integer',
            'leave_days' => 'integer',
            'alpha_days' => 'integer',
            'base_salary' => 'integer',
            'allowances' => 'integer',
            'deductions' => 'integer',
            'net_salary' => 'integer',
        ];
    }

    public function schoolUnit(): BelongsTo
    {
        return $this->belongsTo(SchoolUnit::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
