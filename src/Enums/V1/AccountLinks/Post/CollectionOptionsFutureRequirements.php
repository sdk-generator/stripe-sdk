<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\AccountLinks\Post;

enum CollectionOptionsFutureRequirements: string
{
    case IncludeModel = 'include';
    case Omit = 'omit';
}
