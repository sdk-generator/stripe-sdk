<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentMethodConfigurations\ByConfiguration\Post\Swish;

enum DisplayPreferencePreference: string
{
    case None = 'none';
    case Off = 'off';
    case On = 'on';
}
