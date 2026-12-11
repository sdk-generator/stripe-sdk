<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * This parameter applies to `ui_mode: embedded_page`. Learn more about the [redirect behavior](https://docs.stripe.com/payments/checkout/custom-success-page?payment-ui=embedded-form) of embedded sessions. Defaults to `always`.
 *
 * Used by:
 * - checkout.session.Redirect_on_completion
 * - V1.Checkout.Sessions.Post.Redirect_on_completion
 */
enum RedirectOnCompletionEnum: string
{
    case Always = 'always';
    case IfRequired = 'if_required';
    case Never_ = 'never';
}
