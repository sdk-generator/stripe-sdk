<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Usage2: string
{
    case Reusable = 'reusable';
    case SingleUse = 'single_use';
}
