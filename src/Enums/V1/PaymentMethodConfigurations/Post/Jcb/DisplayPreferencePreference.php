<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentMethodConfigurations\Post\Jcb;

enum DisplayPreferencePreference: string
{
    case None = 'none';
    case Off = 'off';
    case On = 'on';
}
