<?php

declare(strict_types=1);

namespace StripeSDK\Enums\TermsOfService;

/**
 * If `accepted`, the customer in this Checkout Session has agreed to the merchant's terms of service.
 *
 * Used by:
 * - payment_pages_checkout_session_consent.Terms_of_service
 */
enum SessionConsentEnum: string
{
    case Accepted = 'accepted';
}
