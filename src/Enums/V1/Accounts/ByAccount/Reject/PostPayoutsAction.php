<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Accounts\ByAccount\Reject;

enum PostPayoutsAction: string
{
    case None = 'none';
    case Pause = 'pause';
}
