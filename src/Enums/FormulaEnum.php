<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Specifies how events are aggregated.
 *
 * Used by:
 * - billing_meter_resource_aggregation_settings.Formula
 * - V1.Billing.Meters.Post.Default_aggregation.Formula
 */
enum FormulaEnum: string
{
    case Count = 'count';
    case Last = 'last';
    case Sum = 'sum';
}
