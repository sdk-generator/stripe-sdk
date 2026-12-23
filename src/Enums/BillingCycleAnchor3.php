<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum BillingCycleAnchor3: string
{
    case ResumeAt = 'resume_at';
    case Unchanged = 'unchanged';
}
