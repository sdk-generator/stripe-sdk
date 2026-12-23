<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings;

enum IssuerType: string
{
    case Account = 'account';
    case SelfModel = 'self';
}
