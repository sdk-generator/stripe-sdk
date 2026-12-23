<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Address: string
{
    case Auto = 'auto';
    case NeverModel = 'never';
}
