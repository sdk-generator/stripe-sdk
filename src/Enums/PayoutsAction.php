<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PayoutsAction: string
{
    case None = 'none';
    case Pause = 'pause';
}
