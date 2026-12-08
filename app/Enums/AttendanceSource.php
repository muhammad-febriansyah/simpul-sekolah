<?php

namespace App\Enums;

enum AttendanceSource: string
{
    case QrKiosk = 'qr_kiosk';
    case ManualKiosk = 'manual_kiosk';
    case ClassTeacher = 'class_teacher';
    case LeaveSync = 'leave_sync';
    case AutoCutoff = 'auto_cutoff';
}
