<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The delivery company that shipped a card.
 *
 * Used by:
 * - issuing_card_shipping.Carrier
 */
enum CarrierEnum: string
{
    case Correos = 'correos';
    case Dhl = 'dhl';
    case Fedex = 'fedex';
    case RoyalMail = 'royal_mail';
    case Usps = 'usps';
}
