<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum IssuingPhysicalBundleFeaturesCardLogo: string
{
    case Optional = 'optional';
    case Required = 'required';
    case Unsupported = 'unsupported';
}
