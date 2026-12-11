<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Object;

/**
 * String representing the object's type. Objects of the same type share the same value.
 *
 * Used by:
 * - sigma.sigma_api_query.Object
 */
enum ApiQueryEnum: string
{
    case SigmasigmaApiQuery = 'sigma.sigma_api_query';
}
