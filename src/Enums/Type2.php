<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type2: string
{
    case Accessible = 'accessible';
    case InDevelopment = 'in_development';
    case Restricted = 'restricted';
}
