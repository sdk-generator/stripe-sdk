<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - customer_session.Object
 */
enum CustomerSessionEnum: string
{
    case CustomerSession = 'customer_session';
}
