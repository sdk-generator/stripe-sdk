<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\BySubscriptionExposedId\Post;

enum PaymentSettingsSaveDefaultPaymentMethod: string
{
    case Off = 'off';
    case OnSubscription = 'on_subscription';
}
