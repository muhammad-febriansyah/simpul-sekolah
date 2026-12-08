<?php

namespace App\Enums;

enum AssessmentTemplateType: string
{
    case NarrativePaud = 'narrative_paud';
    case DescriptiveNumeric = 'descriptive_numeric';
    case SubjectNumeric = 'subject_numeric';
}
