<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ReplacementReason2: string
{
    case Damaged = 'damaged';
    case Expired = 'expired';
    case Lost = 'lost';
    case Stolen = 'stolen';
}
