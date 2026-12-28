<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaypalSellerProtectionStatus: string
{
    case Eligible = 'eligible';
    case NotEligible = 'not_eligible';
    case PartiallyEligible = 'partially_eligible';
}
