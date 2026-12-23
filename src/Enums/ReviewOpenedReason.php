<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ReviewOpenedReason: string
{
    case Manual = 'manual';
    case Rule = 'rule';
}
