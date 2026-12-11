<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Network;

/**
 * The rails used to send the funds.
 *
 * Used by:
 * - treasury.received_credit.Network
 */
enum ReceivedCreditEnum: string
{
    case Ach = 'ach';
    case Card = 'card';
    case Rtp = 'rtp';
    case Stripe = 'stripe';
    case UsDomesticWire = 'us_domestic_wire';
}
