<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post;

enum PaymentSettingsSaveDefaultPaymentMethod: string
{
    case Off = 'off';
    case OnSubscription = 'on_subscription';
}
