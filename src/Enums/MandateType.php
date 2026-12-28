<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum MandateType: string
{
    case MultiUse = 'multi_use';
    case SingleUse = 'single_use';
}
