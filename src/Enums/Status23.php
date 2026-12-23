<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status23: string
{
    case Active = 'active';
    case Canceled = 'canceled';
    case Inactive = 'inactive';
}
