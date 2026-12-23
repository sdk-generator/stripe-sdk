<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule;

enum PostEndBehavior: string
{
    case Cancel = 'cancel';
    case None = 'none';
    case Release = 'release';
    case Renew = 'renew';
}
