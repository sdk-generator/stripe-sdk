<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\Post;

enum PaymentSettingsSaveDefaultPaymentMethod: string
{
    case Off = 'off';
    case OnSubscription = 'on_subscription';
}
