<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Status17: string
{
    case Pending = 'pending';
    case Posted = 'posted';
    case VoidModel = 'void';
}
