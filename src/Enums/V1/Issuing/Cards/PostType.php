<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Cards;

enum PostType: string
{
    case Physical = 'physical';
    case Virtual = 'virtual';
}
