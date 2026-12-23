<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxProductRegistrationsResourceCountryOptionsCanadaType: string
{
    case ProvinceStandard = 'province_standard';
    case Simplified = 'simplified';
    case Standard = 'standard';
}
