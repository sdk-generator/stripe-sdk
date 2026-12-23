<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SaveDefaultPaymentMethod: string
{
    case Off = 'off';
    case OnSubscription = 'on_subscription';
}
