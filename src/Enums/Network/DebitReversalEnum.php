<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * The rails used to reverse the funds.
 *
 * Used by:
 * - treasury.debit_reversal.Network
 */
enum DebitReversalEnum: string
{
    case Ach = 'ach';
    case Card = 'card';
}
