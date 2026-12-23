<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum DisputeEnhancedEligibilityVisaCompellingEvidence3Status: string
{
    case NotQualified = 'not_qualified';
    case Qualified = 'qualified';
    case RequiresAction = 'requires_action';
}
