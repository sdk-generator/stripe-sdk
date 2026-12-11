<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The reason the review was opened. One of `rule` or `manual`.
 *
 * Used by:
 * - review.Opened_reason
 */
enum OpenedReasonEnum: string
{
    case Manual = 'manual';
    case Rule = 'rule';
}
