<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\CustomerSessions\Post\Components\MobilePaymentElement;

enum FeaturesPaymentMethodRemove: string
{
    case Disabled = 'disabled';
    case Enabled = 'enabled';
}
