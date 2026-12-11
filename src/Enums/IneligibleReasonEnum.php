<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Reason the card is ineligible for Apple Pay
 *
 * Used by:
 * - issuing_card_apple_pay.Ineligible_reason
 * - issuing_card_google_pay.Ineligible_reason
 */
enum IneligibleReasonEnum: string
{
    case MissingAgreement = 'missing_agreement';
    case MissingCardholderContact = 'missing_cardholder_contact';
    case UnsupportedRegion = 'unsupported_region';
}
