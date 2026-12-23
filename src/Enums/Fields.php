<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Fields: string
{
    case CurrentlyDue = 'currently_due';
    case EventuallyDue = 'eventually_due';
}
