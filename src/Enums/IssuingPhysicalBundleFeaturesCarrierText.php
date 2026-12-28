<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingPhysicalBundleFeaturesCarrierText: string
{
    case Optional = 'optional';
    case Required = 'required';
    case Unsupported = 'unsupported';
}
