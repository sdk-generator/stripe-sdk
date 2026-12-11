<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Set when `type` is `balance`.
 *
 * Used by:
 * - treasury_shared_resource_initiating_payment_method_details_initiating_payment_method_details.Balance
 */
enum BalanceEnum: string
{
    case Payments = 'payments';
}
