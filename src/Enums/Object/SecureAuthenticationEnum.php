<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - three_d_secure.authentication.Object
 */
enum SecureAuthenticationEnum: string
{
    case ThreeDSecureauthentication = 'three_d_secure.authentication';
}
