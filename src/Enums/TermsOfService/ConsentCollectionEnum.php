<?php

declare(strict_types=1);

namespace StripeSDK\Enums\TermsOfService;

/**
 * If set to `required`, it requires cutomers to accept the terms of service before being able to pay. If set to `none`, customers won't be shown a checkbox to accept the terms of service.
 *
 * Used by:
 * - payment_links_resource_consent_collection.Terms_of_service
 * - payment_pages_checkout_session_consent_collection.Terms_of_service
 * - V1.Checkout.Sessions.Post.Consent_collection.Terms_of_service
 * - V1.PaymentLinks.Post.Consent_collection.Terms_of_service
 * - V1.PaymentLinks.ByPaymentLink.Post.Consent_collection.Terms_of_service
 */
enum ConsentCollectionEnum: string
{
    case None = 'none';
    case Required = 'required';
}
