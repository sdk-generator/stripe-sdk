<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * The network used for the ReceivedDebit.
 *
 * Used by:
 * - treasury.received_debit.Network
 */
enum ReceivedDebitEnum: string
{
    case Ach = 'ach';
    case Card = 'card';
    case Stripe = 'stripe';
}
