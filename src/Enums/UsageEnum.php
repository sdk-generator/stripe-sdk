<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - V1.Sources.Post.Usage
 */
enum UsageEnum: string
{
    case Reusable = 'reusable';
    case SingleUse = 'single_use';
}
