<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Tax\Registrations\Post\CountryOptions;

enum CaType: string
{
    case ProvinceStandard = 'province_standard';
    case Simplified = 'simplified';
    case Standard = 'standard';
}
