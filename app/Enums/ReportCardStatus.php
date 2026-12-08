<?php

namespace App\Enums;

enum ReportCardStatus: string
{
    case Draft = 'draft';
    case SubmittedHomeroom = 'submitted_homeroom';
    case ApprovedPrincipal = 'approved_principal';
    case Published = 'published';
}
