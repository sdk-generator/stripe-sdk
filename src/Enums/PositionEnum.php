<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Determines the position and visibility of the payment method reuse agreement in the UI. When set to `auto`, Stripe's defaults will be used.
 *
 * When set to `hidden`, the payment method reuse agreement text will always be hidden in the UI.
 *
 * Used by:
 * - payment_links_resource_payment_method_reuse_agreement.Position
 * - payment_pages_checkout_session_payment_method_reuse_agreement.Position
 * - V1.Checkout.Sessions.Post.Consent_collection.Payment_method_reuse_agreement.Position
 * - V1.PaymentLinks.Post.Consent_collection.Payment_method_reuse_agreement.Position
 * - V1.PaymentLinks.ByPaymentLink.Post.Consent_collection.Payment_method_reuse_agreement.Position
 */
enum PositionEnum: string
{
    case Auto = 'auto';
    case Hidden = 'hidden';
}
