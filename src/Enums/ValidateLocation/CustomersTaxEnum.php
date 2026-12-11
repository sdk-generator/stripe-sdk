<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ValidateLocation;

/**
 * Used by:
 * - V1.Customers.Post.Tax.Validate_location
 */
enum CustomersTaxEnum: string
{
    case Deferred = 'deferred';
    case Immediately = 'immediately';
}
