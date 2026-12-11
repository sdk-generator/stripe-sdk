<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CaptureMethod;

/**
 * Controls when the funds will be captured from the customer's account.
 *
 * Used by:
 * - payment_intent.Capture_method
 * - payment_links_resource_payment_intent_data.Capture_method
 * - V1.Checkout.Sessions.Post.Payment_intent_data.Capture_method
 * - V1.PaymentIntents.Post.Capture_method
 * - V1.PaymentIntents.ByIntent.Post.Capture_method
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Capture_method
 * - V1.PaymentLinks.Post.Payment_intent_data.Capture_method
 */
enum PaymentIntentEnum: string
{
    case Automatic = 'automatic';
    case AutomaticAsync = 'automatic_async';
    case Manual = 'manual';
}
