<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Sources;

enum PostUsage: string
{
    case Reusable = 'reusable';
    case SingleUse = 'single_use';
}
