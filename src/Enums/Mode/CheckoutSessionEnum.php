<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Mode;

/**
 * The mode of the Checkout Session.
 *
 * Used by:
 * - checkout.session.Mode
 * - V1.Checkout.Sessions.Post.Mode
 */
enum CheckoutSessionEnum: string
{
    case Payment = 'payment';
    case Setup = 'setup';
    case Subscription = 'subscription';
}
