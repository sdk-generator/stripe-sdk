<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Cardholders\ByCardholder;

enum PostStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
}
