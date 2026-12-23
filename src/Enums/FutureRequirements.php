<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum FutureRequirements: string
{
    case IncludeModel = 'include';
    case Omit = 'omit';
}
