<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Where the user is coming from. This informs the optimizations that are applied to the session.
 *
 * Used by:
 * - checkout.session.Origin_context
 * - V1.Checkout.Sessions.Post.Origin_context
 */
enum OriginContextEnum: string
{
    case MobileApp = 'mobile_app';
    case Web = 'web';
}
