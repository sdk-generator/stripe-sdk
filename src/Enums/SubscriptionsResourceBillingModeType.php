<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionsResourceBillingModeType: string
{
    case Classic = 'classic';
    case Flexible = 'flexible';
}
