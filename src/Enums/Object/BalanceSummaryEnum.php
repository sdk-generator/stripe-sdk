<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - billing.credit_balance_summary.Object
 */
enum BalanceSummaryEnum: string
{
    case BillingcreditBalanceSummary = 'billing.credit_balance_summary';
}
