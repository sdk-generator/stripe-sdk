<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - account_link.Object
 */
enum AccountLinkEnum: string
{
    case AccountLink = 'account_link';
}
