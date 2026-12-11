<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of this amount. We currently only support `monetary` billing credits.
 *
 * Used by:
 * - billing_credit_grants_resource_amount.Type
 * - V1.Billing.CreditGrants.Post.Amount.Type
 */
enum ResourceAmountEnum: string
{
    case Monetary = 'monetary';
}
