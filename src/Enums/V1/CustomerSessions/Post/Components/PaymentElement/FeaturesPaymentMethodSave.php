<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\CustomerSessions\Post\Components\PaymentElement;

enum FeaturesPaymentMethodSave: string
{
    case Disabled = 'disabled';
    case Enabled = 'enabled';
}
