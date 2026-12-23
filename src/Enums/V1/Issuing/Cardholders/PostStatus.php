<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Cardholders;

enum PostStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}
