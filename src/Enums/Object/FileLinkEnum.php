<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - file_link.Object
 */
enum FileLinkEnum: string
{
    case FileLink = 'file_link';
}
