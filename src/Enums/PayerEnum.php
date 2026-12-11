<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * A value indicating the responsible payer of a bundle of Stripe fees for pricing-control eligible products on this account. Learn more about [fee behavior on connected accounts](https://docs.stripe.com/connect/direct-charges-fee-payer-behavior).
 *
 * Used by:
 * - account_unification_account_controller_fees.Payer
 */
enum PayerEnum: string
{
    case Account = 'account';
    case Application = 'application';
    case ApplicationCustom = 'application_custom';
    case ApplicationExpress = 'application_express';
}
