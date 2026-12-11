<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Promotions;

/**
 * If set to `auto`, enables the collection of customer consent for promotional communications.
 *
 * Used by:
 * - payment_links_resource_consent_collection.Promotions
 * - payment_pages_checkout_session_consent_collection.Promotions
 * - V1.Checkout.Sessions.Post.Consent_collection.Promotions
 * - V1.PaymentLinks.Post.Consent_collection.Promotions
 * - V1.PaymentLinks.ByPaymentLink.Post.Consent_collection.Promotions
 */
enum ConsentCollectionEnum: string
{
    case Auto = 'auto';
    case None = 'none';
}
