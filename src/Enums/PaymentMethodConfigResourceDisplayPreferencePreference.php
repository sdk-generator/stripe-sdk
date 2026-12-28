<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodConfigResourceDisplayPreferencePreference: string
{
    case None = 'none';
    case Off = 'off';
    case On = 'on';
}
