<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SubscriptionsResourcePaymentSettingsSaveDefaultPaymentMethod: string
{
    case Off = 'off';
    case OnSubscription = 'on_subscription';
}
