<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The price type that credit grants can apply to. We currently only support the `metered` price type. This refers to prices that have a [Billing Meter](https://docs.stripe.com/api/billing/meter) attached to them. Cannot be used in combination with `prices`.
 *
 * Used by:
 * - billing_credit_grants_resource_scope.Price_type
 * - V1.Billing.CreditBalanceSummary.Get.Query.Filter.Applicability_scope.Price_type
 * - V1.Billing.CreditGrants.Post.Applicability_config.Scope.Price_type
 */
enum PriceTypeEnum: string
{
    case Metered = 'metered';
}
