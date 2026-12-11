<?php

declare(strict_types=1);

namespace StripeSDK\Enums\ValidateLocation;

/**
 * Used by:
 * - V1.Customers.ByCustomer.Post.Tax.Validate_location
 */
enum CustomerTaxEnum: string
{
    case Auto = 'auto';
    case Deferred = 'deferred';
    case Immediately = 'immediately';
}
