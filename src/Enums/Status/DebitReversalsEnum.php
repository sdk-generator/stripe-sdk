<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Status;

/**
 * Used by:
 * - V1.Treasury.DebitReversals.Get.Query.Status
 */
enum DebitReversalsEnum: string
{
    case Canceled = 'canceled';
    case Completed = 'completed';
    case Processing = 'processing';
}
