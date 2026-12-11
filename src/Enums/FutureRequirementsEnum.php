<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - V1.AccountLinks.Post.Collection_options.Future_requirements
 */
enum FutureRequirementsEnum: string
{
    case Include_ = 'include';
    case Omit = 'omit';
}
