<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CaptureMethod;

/**
 * Controls when the funds will be captured from the customer's account.
 *
 * Used by:
 * - payment_method_options_card_present.Capture_method
 * - V1.PaymentIntents.Post.Payment_method_options.Card_present.Capture_method
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_options.Card_present.Capture_method
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_options.Card_present.Capture_method
 */
enum CardPresentEnum: string
{
    case Manual = 'manual';
    case ManualPreferred = 'manual_preferred';
}
