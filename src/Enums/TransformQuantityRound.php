<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum TransformQuantityRound: string
{
    case Down = 'down';
    case Up = 'up';
}
