<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Describes whether Checkout should display Link. Defaults to `auto`.
 *
 * Used by:
 * - checkout_link_wallet_options.Display
 * - V1.Checkout.Sessions.Post.Customer_update.Address
 * - V1.Checkout.Sessions.Post.Customer_update.Name
 * - V1.Checkout.Sessions.Post.Customer_update.Shipping
 * - V1.Checkout.Sessions.Post.Wallet_options.Link.Display
 */
enum DisplayEnum: string
{
    case Auto = 'auto';
    case Never_ = 'never';
}
