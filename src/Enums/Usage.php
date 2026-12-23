<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Usage: string
{
    case Reusable = 'reusable';
    case SingleUse = 'single_use';
}
