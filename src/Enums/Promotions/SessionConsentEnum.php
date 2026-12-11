<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Promotions;

/**
 * If `opt_in`, the customer consents to receiving promotional communications
 * from the merchant about this Checkout Session.
 *
 * Used by:
 * - payment_pages_checkout_session_consent.Promotions
 */
enum SessionConsentEnum: string
{
    case OptIn = 'opt_in';
    case OptOut = 'opt_out';
}
