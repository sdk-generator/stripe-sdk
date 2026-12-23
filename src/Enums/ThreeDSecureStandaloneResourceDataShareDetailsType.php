<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ThreeDSecureStandaloneResourceDataShareDetailsType: string
{
    case DsSpecific = 'ds_specific';
    case EmvStandard = 'emv_standard';
}
