<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Issuing\Tokens\ByToken;

enum PostStatus: string
{
    case Active = 'active';
    case Deleted = 'deleted';
    case Suspended = 'suspended';
}
