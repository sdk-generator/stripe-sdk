<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TaxCodeRequirementsPerformanceLocation: string
{
    case Optional = 'optional';
    case Required = 'required';
}
