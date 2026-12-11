<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Origin of the refund
 *
 * Used by:
 * - V1.Charges.ByCharge.Refunds.Post.Origin
 * - V1.Refunds.Post.Origin
 */
enum OriginEnum: string
{
    case CustomerBalance = 'customer_balance';
}
