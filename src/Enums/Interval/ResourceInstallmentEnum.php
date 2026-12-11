<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Interval;

/**
 * The unit of time for `interval_count`.
 *
 * Used by:
 * - three_d_secure_standalone_resource_installment.Interval
 * - three_d_secure_standalone_resource_recurring.Interval
 * - V1.ThreeDSecure.Authentications.Post.Future_usage.Installment.Interval
 * - V1.ThreeDSecure.Authentications.Post.Future_usage.Recurring.Interval
 */
enum ResourceInstallmentEnum: string
{
    case Day = 'day';
}
