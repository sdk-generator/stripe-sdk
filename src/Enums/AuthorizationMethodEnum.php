<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * How the card details were provided.
 *
 * Used by:
 * - issuing.authorization.Authorization_method
 * - V1.TestHelpers.Issuing.Authorizations.Post.Authorization_method
 */
enum AuthorizationMethodEnum: string
{
    case Chip = 'chip';
    case Contactless = 'contactless';
    case KeyedIn = 'keyed_in';
    case Online = 'online';
    case Swipe = 'swipe';
}
