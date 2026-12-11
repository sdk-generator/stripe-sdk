<?php

declare(strict_types=1);

namespace StripeSDK\Enums\CaptureMethod;

/**
 * Controls when the funds will be captured from the customer's account.
 *
 * Used by:
 * - payment_intent_type_specific_payment_method_options_client.Capture_method
 */
enum OptionsClientEnum: string
{
    case AutomaticDelayed = 'automatic_delayed';
    case Manual = 'manual';
    case ManualPreferred = 'manual_preferred';
}
