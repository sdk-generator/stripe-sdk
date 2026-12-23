<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\PhysicalBundles\Get;

enum QueryType: string
{
    case Custom = 'custom';
    case Standard = 'standard';
}
