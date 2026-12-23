<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status32: string
{
    case Available = 'available';
    case Unavailable = 'unavailable';
}
