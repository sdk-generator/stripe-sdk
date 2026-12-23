<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Billing\Alerts\Get;

enum QueryAlertType: string
{
    case UsageThreshold = 'usage_threshold';
}
