<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Prices;

enum PostTiersMode: string
{
    case Graduated = 'graduated';
    case Volume = 'volume';
}
