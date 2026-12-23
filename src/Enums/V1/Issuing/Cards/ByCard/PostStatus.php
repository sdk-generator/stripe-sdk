<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Cards\ByCard;

enum PostStatus: string
{
    case Active = 'active';
    case Canceled = 'canceled';
    case Inactive = 'inactive';
}
