<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Cards;

enum PostReplacementReason: string
{
    case Damaged = 'damaged';
    case Expired = 'expired';
    case Lost = 'lost';
    case Stolen = 'stolen';
}
