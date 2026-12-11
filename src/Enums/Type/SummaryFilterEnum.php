<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * Used by:
 * - V1.Billing.CreditBalanceSummary.Get.Query.Filter.Type
 */
enum SummaryFilterEnum: string
{
    case ApplicabilityScope = 'applicability_scope';
    case CreditGrant = 'credit_grant';
}
