<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Billing\CreditBalanceSummary\Get\Query;

enum FilterType: string
{
    case ApplicabilityScope = 'applicability_scope';
    case CreditGrant = 'credit_grant';
}
