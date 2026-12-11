<?php

declare(strict_types=1);

namespace StripeSDK\Enums\VerificationMethod;

/**
 * Bank account verification method. The default value is `automatic`.
 *
 * Used by:
 * - checkout_us_bank_account_payment_method_options.Verification_method
 * - V1.Checkout.Sessions.Post.Payment_method_options.Us_bank_account.Verification_method
 */
enum AccountPaymentMethodOptionsEnum: string
{
    case Automatic = 'automatic';
    case Instant = 'instant';
}
