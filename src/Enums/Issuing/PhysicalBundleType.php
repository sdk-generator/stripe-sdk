<?php
declare(strict_types=1);

namespace StripeSDK\Enums\Issuing;

enum PhysicalBundleType: string
{
    case Custom = 'custom';
    case Standard = 'standard';
}
