<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - bank_account.Available_payout_methodsItem
 * - card.Available_payout_methodsItem
 * - V1.Payouts.Post.Method
 */
enum MethodEnum: string
{
    case Instant = 'instant';
    case Standard = 'standard';
}
