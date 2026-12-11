<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Resolution;

/**
 * Used by:
 * - V1.Treasury.DebitReversals.Get.Query.Resolution
 */
enum DebitReversalsEnum: string
{
    case Lost = 'lost';
    case Won = 'won';
}
