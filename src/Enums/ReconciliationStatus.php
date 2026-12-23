<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ReconciliationStatus: string
{
    case Completed = 'completed';
    case InProgress = 'in_progress';
    case NotApplicable = 'not_applicable';
}
