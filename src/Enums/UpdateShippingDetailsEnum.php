<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Determines which entity is allowed to update the shipping details.
 *
 * Default is `client_only`. Stripe Checkout client will automatically update the shipping details. If set to `server_only`, only your server is allowed to update the shipping details.
 *
 * This parameter is only supported when `ui_mode=elements`.
 *
 * Used by:
 * - payment_pages_checkout_session_permissions.Update_shipping_details
 * - V1.Checkout.Sessions.Post.Permissions.Update_shipping_details
 */
enum UpdateShippingDetailsEnum: string
{
    case ClientOnly = 'client_only';
    case ServerOnly = 'server_only';
}
