<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Prices\Post;

enum TransformQuantityRound: string
{
    case Down = 'down';
    case Up = 'up';
}
