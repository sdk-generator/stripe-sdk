<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * The rails used to reverse the funds.
 *
 * Used by:
 * - treasury.credit_reversal.Network
 */
enum CreditReversalEnum: string
{
    case Ach = 'ach';
    case Stripe = 'stripe';
}
