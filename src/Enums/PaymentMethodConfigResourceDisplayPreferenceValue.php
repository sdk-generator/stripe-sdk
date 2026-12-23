<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentMethodConfigResourceDisplayPreferenceValue: string
{
    case Off = 'off';
    case On = 'on';
}
