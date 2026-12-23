<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type110: string
{
    case ItemCurrentPeriodStart = 'item_current_period_start';
    case None = 'none';
    case Now = 'now';
}
