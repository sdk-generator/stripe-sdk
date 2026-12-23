<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentMethodConfigurations\Post\CustomerBalance;

enum DisplayPreferencePreference: string
{
    case None = 'none';
    case Off = 'off';
    case On = 'on';
}
