<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - identity.verification_session.Object
 */
enum VerificationSessionEnum: string
{
    case IdentityverificationSession = 'identity.verification_session';
}
