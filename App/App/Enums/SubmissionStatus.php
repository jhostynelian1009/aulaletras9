<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case SUBMITTED = 'submitted';
    case GRADED = 'graded';
}
